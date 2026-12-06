<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\TourBookingRequest;
use App\Models\TourOption;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class TourAvailabilitySelectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Queue::fake();
        config(['mail.default' => 'array', 'newman.booking_notification_email' => 'admin@example.invalid']);
        $this->withCookie(config('session.cookie'), Str::random(40));
    }

    public function test_detail_uses_the_default_option_and_only_the_latest_review_can_be_submitted(): void
    {
        [$tour, $option] = $this->createTour();
        $base = '/id/tours/'.$tour->slug;
        $this->get($base)->assertOk()->assertSee('data-tour-booking-panel', false)
            ->assertSee('tour-availability-fields', false)
            ->assertSee('@click="participantsOpen = !participantsOpen"', false)
            ->assertDontSee('id="available-tour-options"', false)->assertDontSee('name="tour_option_id"', false);
        $firstDate = now()->addWeek()->toDateString();
        $secondDate = now()->addDays(8)->toDateString();
        $first = $this->postJson($base.'/review', [
            ...$this->trip($firstDate), 'tour_option_id' => 999, 'starting_time' => '03:00',
        ])->assertOk()->assertJsonPath('selection.starting_time', null);
        $second = $this->postJson($base.'/review', $this->trip($secondDate))->assertOk()
            ->assertJsonPath('url', $base.'?booking=details#tour-booking-panel-'.$tour->id);

        $details = $this->get($second->json('url'))->assertOk();
        $details->assertSee($second->json('submission_token'));
        $details->assertSee('name="country"', false);
        $this->from($base.'?booking=details')->post($base.'/booking-request', $this->contact($first->json('submission_token')))
            ->assertSessionHasErrors('booking');
        $this->assertDatabaseCount('tour_booking_requests', 0);

        $payload = $this->contact($second->json('submission_token'));
        $this->post($base.'/booking-request', [...$payload, 'pickup_address' => ''])
            ->assertRedirect($second->json('url'))->assertSessionHasErrors('pickup_address');
        $this->get($second->json('url'))->assertOk()->assertSee($payload['full_name']);

        $receipt = $this->post($base.'/booking-request', $payload)->assertSessionDoesntHaveErrors()->assertRedirect();
        $this->post($base.'/booking-request', $payload)->assertRedirect($receipt->headers->get('Location'));
        $booking = TourBookingRequest::sole();
        $this->assertSame($option->id, $booking->tour_option_id);
        $this->assertSame($secondDate, $booking->travel_date->toDateString());
        $this->assertNull($booking->starting_time);
        $this->assertSame('Australia', $booking->selection_snapshot['guest_country']);
        $this->assertSame(TourBookingRequest::STATUS_PENDING, $booking->status);
        $this->get($receipt->headers->get('Location'))->assertOk()->assertSeeText($booking->booking_reference);
    }

    public function test_booking_request_can_be_sent_when_the_date_has_no_available_departure(): void
    {
        $this->travelTo(now()->setDate(2026, 10, 18)->setTime(17, 0));
        [$tour, $option] = $this->createTour();
        $option->schedules()->delete();
        $base = '/tours/'.$tour->slug;
        $this->postJson($base.'/availability', [
            'travel_date' => '2026-10-21', 'language' => 'English', 'participants' => ['adult' => 2],
        ])->assertOk()->assertJsonPath('available', false);
        $response = $this->post($base.'/review', $this->trip('2026-10-21'))->assertStatus(303);
        $this->get($response->headers->get('Location'))->assertOk()->assertSeeText('Newman will confirm your trip after receiving your request.');
        $submission = session('tour_review_selection.submission_token');
        $this->assertNull(session('tour_review_selection.selection.starting_time'));

        $receipt = $this->post($base.'/booking-request', $this->contact($submission))
            ->assertSessionDoesntHaveErrors()->assertRedirect()->headers->get('Location');
        $booking = TourBookingRequest::sole();
        $this->assertNull($booking->starting_time);
        $this->assertTrue($booking->hasFlexiblePickup());
        $this->get($receipt)->assertOk()->assertSeeText('Newman will confirm the pickup time');
        $this->withSession(['admin_logged_in' => true])->patch(route('admin.tour-booking-requests.status.update', $booking), [
            'status' => 'confirmed', 'pickup_time' => '08:30',
        ])->assertSessionDoesntHaveErrors()->assertRedirect();
        $this->assertSame('08:30', $booking->refresh()->pickupTimeLabel());
        $this->assertSame('confirmed', $booking->status);
    }

    #[DataProvider('bookingDates')]
    public function test_selected_date_is_preserved_through_review_booking_and_admin(string $prefix, string $date): void
    {
        $this->travelTo(now()->setDate(2026, 10, 18)->setTime(10, 0));
        [$tour, $option] = $this->createTour();
        $base = $prefix.'/tours/'.$tour->slug;
        $selection = ['travel_date' => $date, 'language' => 'English', 'participants' => ['adult' => 2, 'child' => 1, 'infant' => 1]];
        $this->postJson($base.'/availability', $selection)->assertOk()->assertJsonPath('selection.travel_date', $date);
        $review = $this->post($base.'/review', [
            'tour_option_id' => $option->id, 'travel_date' => $date, 'starting_time' => '09:00',
            'language' => 'English', 'adults' => 2, 'children' => 1, 'infants' => 1,
        ])->assertSessionDoesntHaveErrors()->assertRedirect();
        $this->assertSame($date, session('tour_review_selection.selection.travel_date'));
        $this->get($review->headers->get('Location'))->assertOk();
        $submitted = $this->post($base.'/booking-request', [
            'submission_token' => (string) Str::uuid(), 'full_name' => 'Isolated Date Guest',
            'whatsapp' => '+628123450000', 'email' => 'guest@example.invalid',
            'pickup_address' => 'Synthetic Hotel Ubud', 'special_requests' => 'Isolated date verification', 'agreement' => '1',
        ])->assertSessionDoesntHaveErrors()->assertRedirect();

        $booking = TourBookingRequest::sole();
        $this->assertSame($date, $booking->travel_date->format('Y-m-d'));
        $this->assertSame($date, $booking->selection_snapshot['travel_date']);
        $this->assertSame([2, 1, 1, 4], [$booking->adult_count, $booking->child_count, $booking->infant_count, $booking->total_participants]);
        $this->assertSame(1050000, $booking->estimated_total);
        $this->get($submitted->headers->get('Location'))->assertOk()->assertSeeText($booking->booking_reference)
            ->assertSeeText($booking->travel_date->locale($prefix === '/id' ? 'id' : 'en')->translatedFormat('d F Y'));
        $this->withSession(['admin_logged_in' => true])->get(route('admin.tour-booking-requests.show', $booking))
            ->assertOk()->assertSeeText($booking->booking_reference)->assertSeeText($booking->guest_name)
            ->assertSeeText($booking->guest_email)->assertSeeText($booking->pickup_address)
            ->assertSeeText($booking->travel_date->format('d M Y'))->assertSeeText('1.050.000');
        Notification::assertNothingSent();
    }

    public static function bookingDates(): array
    {
        return [
            'English October' => ['', '2026-10-22'],
            'Indonesian October' => ['/id', '2026-10-22'],
            'English year boundary' => ['', '2027-01-01'],
            'Indonesian year boundary' => ['/id', '2027-01-01'],
        ];
    }

    private function trip(string $date): array
    {
        return [
            'inline_booking' => 1, 'travel_date' => $date, 'language' => 'English',
            'adults' => 2, 'children' => 0, 'infants' => 0,
        ];
    }

    private function contact(string $token): array
    {
        return [
            'inline_booking' => 1, 'submission_token' => $token, 'full_name' => 'Isolated Date Guest',
            'whatsapp' => '+628123450000', 'email' => 'guest@example.invalid',
            'pickup_address' => 'Synthetic Hotel Ubud', 'country' => 'Australia',
        ];
    }

    private function createTour(): array
    {
        $tour = TourPackage::withoutEvents(fn () => TourPackage::create([
            'title' => 'Isolated Date Tour', 'slug' => 'isolated-date-tour', 'status' => 'active',
            'category' => 'Private Tour', 'area' => 'Ubud', 'duration' => '8 hours', 'main_image' => 'images/gall1.jpg',
            'description' => 'Synthetic test only.', 'intro' => 'Synthetic itinerary.', 'story' => 'Isolated date verification.',
        ]));
        $option = TourOption::withoutEvents(fn () => $tour->options()->create([
            'title' => 'Private Option', 'slug' => 'private', 'status' => 'active', 'is_default' => true,
            'languages' => ['English'], 'min_guests' => 1, 'max_guests' => 10,
        ]));
        foreach (['adult' => 400000, 'child' => 250000, 'infant' => 0] as $type => $price) {
            $option->prices()->create(['participant_type' => $type, 'label' => ucfirst($type), 'base_price' => $price,
                'currency' => 'IDR', 'is_allowed' => true, 'is_free' => $type === 'infant']);
        }
        foreach (range(0, 6) as $day) {
            $option->schedules()->create(['day_of_week' => $day, 'start_time' => '09:00:00', 'capacity' => 10,
                'booking_cutoff_hours' => 0, 'is_active' => true]);
        }

        return [$tour, $option];
    }
}

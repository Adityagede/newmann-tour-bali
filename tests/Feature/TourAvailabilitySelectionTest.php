<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\TourBookingRequest;
use App\Models\TourOption;
use App\Models\TourPackage;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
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

    public function test_rendered_availability_ignores_responses_for_changed_dates(): void
    {
        [$tour] = $this->createTour();
        $html = $this->get('/tours/'.$tour->slug)->assertOk()->getContent();
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML($html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new DOMXPath($document);
        $panel = $xpath->query('//*[@data-tour-booking-panel]')->item(0);
        $options = $xpath->query('//*[@id="available-tour-options"]')->item(0);
        $this->assertNotNull($panel);
        $this->assertNotNull($options);

        $process = new Process(['node', base_path('tests/Support/tour-availability-selection.mjs')], base_path(), timeout: 15);
        $process->setInput(json_encode([
            'panel' => $panel->getAttribute('x-data'),
            'options' => $options->getAttribute('x-data'),
        ], JSON_THROW_ON_ERROR));
        $process->run();
        $this->assertTrue($process->isSuccessful(), $process->getErrorOutput().$process->getOutput());
        $this->assertSame(11, json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR)['scenarios']);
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

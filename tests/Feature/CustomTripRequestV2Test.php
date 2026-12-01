<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendBookingNotification;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

final class CustomTripRequestV2Test extends TestCase
{
    use RefreshDatabase;

    public function test_book_your_trip_lists_the_current_published_packages(): void
    {
        [$published, $draft] = TourPackage::withoutEvents(fn () => [
            TourPackage::create(['title' => 'Bali Highlight Instagram', 'slug' => 'bali-highlight-instagram', 'status' => 'active']),
            TourPackage::create(['title' => 'Ubud Culture & Rice Terrace', 'slug' => 'ubud-culture-rice-terrace', 'status' => 'draft']),
        ]);

        $this->get('/custom-trip')
            ->assertOk()
            ->assertSee('Plan the route first. Confirm the details with Newman.')
            ->assertSee('Request Progress')
            ->assertSee('Prefer a published tour?')
            ->assertSeeInOrder(['name="pickup_area"', 'Select Package', 'value="custom"', $published->title, 'name="message"'], false)
            ->assertDontSee($draft->title);

        TourPackage::withoutEvents(function () use ($published, $draft): void {
            $published->update(['status' => 'draft']);
            $draft->update(['status' => 'active']);
        });

        $this->get('/id/custom-trip')
            ->assertOk()
            ->assertSee('Pilih Paket')
            ->assertSee('Perjalanan Kustom')
            ->assertSee($draft->title)
            ->assertDontSee($published->title);
    }

    public function test_published_package_uses_the_same_request_form_without_trip_preferences(): void
    {
        Queue::fake();
        $package = TourPackage::withoutEvents(fn () => TourPackage::create([
            'title' => 'Bali Highlight Instagram',
            'slug' => 'bali-highlight-instagram',
            'status' => 'active',
        ]));

        $payload = [
            'package_choice' => (string) $package->id,
            'people_count' => 4,
            'pickup_area' => 'Ubud hotel',
            'selected_vehicle' => 'Toyota Avanza',
            'name' => 'Test Guest',
            'whatsapp' => '+628123456789',
        ];

        $response = $this->post('/custom-trip', $payload)->assertRedirect()->assertSessionDoesntHaveErrors();
        $this->assertDatabaseHas('bookings', [
            'selected_tour' => $package->title,
            'people_count' => 4,
            'pickup_area' => 'Ubud hotel',
            'message' => null,
        ]);
        $this->get($response->headers->get('Location'))->assertOk()->assertSee($package->title);

        TourPackage::withoutEvents(fn () => $package->update(['status' => 'draft']));

        $this->from('/custom-trip')->post('/custom-trip', array_replace($payload, ['people_count' => 5]))
            ->assertRedirect('/custom-trip')
            ->assertSessionHasErrors('package_choice');
    }

    public function test_custom_trip_page_explains_the_request_flow(): void
    {
        $response = $this->get(route('custom-trip.create'));

        $response
            ->assertOk()
            ->assertSee('Plan the route first. Confirm the details with Newman.')
            ->assertSee('Vehicle preference')
            ->assertSee('No website payment');
    }

    public function test_custom_trip_request_is_saved_without_package_booking_data(): void
    {
        Notification::fake();
        Queue::fake();

        config()->set(
            'newman.booking_notification_email',
            'admin@example.com'
        );

        $response = $this->post(route('custom-trip.store'), [
            'trip_date' => now()->addWeek()->toDateString(),
            'people_count' => 7,
            'pickup_area' => 'Ubud hotel',
            'message' => 'Ubud rice terrace, temple, waterfall, and a relaxed lunch stop.',
            'selected_vehicle' => 'Toyota Hiace',
            'custom_vehicle' => null,
            'name' => 'Test Guest',
            'whatsapp' => '+628123456789',
            'email' => 'guest@example.com',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'tour_package_id' => null,
            'name' => 'Test Guest',
            'people_count' => 7,
            'selected_vehicle' => 'Toyota Hiace',
            'status' => 'pending',
        ]);

        Queue::assertPushed(SendBookingNotification::class, fn ($job) => $job->flow === 'custom');
        Notification::assertNothingSent();
    }

    public function test_people_count_and_trip_plan_are_required(): void
    {
        $response = $this->from(route('custom-trip.create'))
            ->post(route('custom-trip.store'), [
                'package_choice' => 'custom',
                'selected_vehicle' => 'Not sure, please recommend',
                'name' => 'Test Guest',
                'whatsapp' => '+628123456789',
            ]);

        $response
            ->assertRedirect(route('custom-trip.create'))
            ->assertSessionHasErrors([
                'people_count',
                'message',
            ]);
    }
}

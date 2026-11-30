<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\TourOption;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class HomepagePromotionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_default_promotion_uses_the_active_instagram_price_and_localized_booking_link(): void
    {
        [$tour, $option] = $this->makeTour('bali-instagram-highlights', 'Bali Instagram Highlights');
        $this->discount($option);

        $this->get('/')
            ->assertOk()
            ->assertSee('<dialog data-homepage-promotion', false)
            ->assertSeeText('Save IDR 75.000');

        $this->get('/id')
            ->assertOk()
            ->assertSeeText('Hemat IDR 75.000')
            ->assertSeeText('IDR 675.000')
            ->assertSeeText('Cek tanggal promo')
            ->assertSee('aria-label="Tutup promo"', false)
            ->assertSee('/id/tours/bali-instagram-highlights#tour-booking-panel-'.$tour->id);

        $this->get('/id/tours')->assertOk()->assertDontSee('data-homepage-promotion', false);
    }

    public function test_admin_can_manage_the_popup_and_live_prices_follow_discount_edits(): void
    {
        [$tour, $option] = $this->makeTour('ubud-special', 'Ubud Special');
        $this->discount($option);

        $this->withSession(['admin_logged_in' => true])
            ->get('/admin/homepage-promotion')
            ->assertOk()
            ->assertSeeText('Homepage Promotion')
            ->assertSeeText('Ubud Special');

        $this->patch('/admin/homepage-promotion', ['enabled' => '1', 'tour_package_id' => $tour->id])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/homepage-promotion');

        $this->get('/admin/homepage-promotion')->assertOk()
            ->assertSeeText('Saved pop-up preview')
            ->assertSeeText('Save IDR 75.000')
            ->assertDontSee('<dialog data-homepage-promotion', false);

        $this->get('/')->assertOk()->assertSee('/tours/ubud-special#tour-booking-panel-'.$tour->id);

        $option->discounts()->update(['discount_value' => 20]);
        $this->get('/')->assertOk()->assertSeeText('Save IDR 150.000')->assertSeeText('IDR 600.000');

        $option->discounts()->update(['ends_at' => now()->subMinute()]);
        $this->get('/')->assertOk()->assertDontSee('data-homepage-promotion', false);

        $option->discounts()->update(['ends_at' => null]);
        $this->patch('/admin/homepage-promotion', ['enabled' => '0', 'tour_package_id' => $tour->id])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/homepage-promotion');

        $this->get('/')->assertOk()->assertDontSee('data-homepage-promotion', false);
    }

    public function test_admin_authentication_and_package_validation_are_required_and_child_only_offers_are_hidden(): void
    {
        [$tour, $option] = $this->makeTour('bali-instagram-highlights', 'Bali Instagram Highlights');
        $this->discount($option, ['child']);

        $this->get('/')->assertOk()->assertDontSee('data-homepage-promotion', false);
        $this->get('/admin/homepage-promotion')->assertRedirect('/admin/login');
        $this->patch('/admin/homepage-promotion', ['enabled' => '1', 'tour_package_id' => $tour->id])
            ->assertRedirect('/admin/login');

        $tour->update(['status' => 'draft']);
        $this->withSession(['admin_logged_in' => true])
            ->from('/admin/homepage-promotion')
            ->patch('/admin/homepage-promotion', ['enabled' => '1', 'tour_package_id' => $tour->id])
            ->assertSessionHasErrors('tour_package_id');

        Storage::disk('local')->assertMissing('homepage-promotion.json');
    }

    private function makeTour(string $slug, string $title): array
    {
        $tour = TourPackage::withoutEvents(fn () => TourPackage::create([
            'title' => $title, 'slug' => $slug, 'status' => 'active', 'category' => 'Private Tour',
            'area' => 'Bali', 'duration' => '8 hours', 'main_image' => 'images/gall1.jpg',
        ]));
        $option = TourOption::withoutEvents(fn () => $tour->options()->create([
            'title' => 'Private Tour', 'slug' => 'private', 'status' => 'active', 'is_default' => true,
            'min_guests' => 1, 'max_guests' => 10,
        ]));
        $option->prices()->create([
            'participant_type' => 'adult', 'label' => 'Adult', 'base_price' => 750000,
            'currency' => 'IDR', 'is_allowed' => true,
        ]);

        return [$tour, $option];
    }

    private function discount(TourOption $option, ?array $participantTypes = null): void
    {
        $option->discounts()->create([
            'label' => 'Test offer', 'discount_type' => 'percentage', 'discount_value' => 10,
            'participant_types' => $participantTypes, 'is_active' => true, 'priority' => 10,
        ]);
    }
}

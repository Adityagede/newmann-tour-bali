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

    public function test_homepage_selects_the_largest_live_adult_discount_and_localizes_the_link(): void
    {
        [$tour, $option] = $this->makeTour('bali-instagram-highlights', 'Bali Instagram Highlights');
        $this->discount($option, 20);
        [$ubud, $ubudOption] = $this->makeTour('ubud-special', 'Ubud Special');
        $this->discount($ubudOption);
        [, $childOption] = $this->makeTour('child-special', 'Child Special');
        $this->discount($childOption, 50, ['child']);
        [, $futureOption] = $this->makeTour('future-special', 'Future Special');
        $this->discount($futureOption, 60);
        $futureOption->discounts()->update(['starts_at' => now()->addDay()]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-homepage-promotion hidden', false)
            ->assertSeeText('20% off');

        $this->get('/id')
            ->assertOk()
            ->assertSeeText('Diskon 20%')
            ->assertSeeText('Cek tanggal promo')
            ->assertSee('aria-label="Tutup promo"', false)
            ->assertSee('/id/tours/bali-instagram-highlights#tour-booking-panel-'.$tour->id);

        $this->get('/id/tours')->assertOk()->assertDontSee('data-homepage-promotion', false);

        $option->discounts()->update(['ends_at' => now()->subMinute()]);
        $this->get('/')->assertOk()->assertSee('/tours/ubud-special#tour-booking-panel-'.$ubud->id);
    }

    public function test_admin_can_manage_display_and_live_prices_follow_discount_edits(): void
    {
        [$tour, $option] = $this->makeTour('ubud-special', 'Ubud Special');
        $this->discount($option);

        $this->withSession(['admin_logged_in' => true])
            ->get('/admin/homepage-promotion')
            ->assertOk()
            ->assertSeeText('Homepage Promotion')
            ->assertSeeText('Ubud Special');

        $this->patch('/admin/homepage-promotion', ['enabled' => '1'])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/homepage-promotion');

        $this->get('/admin/homepage-promotion')->assertOk()
            ->assertSeeText('Current offer preview')
            ->assertSeeText('10% off')
            ->assertDontSee('data-homepage-promotion', false);

        $this->get('/')->assertOk()->assertSee('/tours/ubud-special#tour-booking-panel-'.$tour->id);

        $option->discounts()->update(['discount_value' => 20]);
        $this->get('/')->assertOk()->assertSeeText('20% off');

        $option->discounts()->update(['ends_at' => now()->subMinute()]);
        $this->get('/')->assertOk()->assertDontSee('data-homepage-promotion', false);

        $option->discounts()->update(['ends_at' => null]);
        $this->patch('/admin/homepage-promotion', ['enabled' => '0'])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/homepage-promotion');

        $this->get('/')->assertOk()->assertDontSee('data-homepage-promotion', false);
    }

    public function test_fixed_and_percentage_discounts_are_compared_using_adult_savings_rate(): void
    {
        [$tour, $option] = $this->makeTour('ubud-special', 'Ubud Special');
        $this->discount($option, 20);
        [$fixedTour, $fixedOption] = $this->makeTour('fixed-special', 'Fixed Special');
        $this->discount($fixedOption);
        $fixedOption->prices()->update(['base_price' => 1000000]);
        $fixedOption->discounts()->update(['discount_type' => 'fixed', 'discount_value' => 180000]);

        $this->get('/')->assertOk()->assertSee('/tours/ubud-special#tour-booking-panel-'.$tour->id);

        $fixedOption->discounts()->update(['discount_value' => 200000]);
        $this->get('/')->assertOk()->assertSee('/tours/fixed-special#tour-booking-panel-'.$fixedTour->id);
    }

    public function test_admin_authentication_and_toggle_validation_are_required(): void
    {
        [$tour, $option] = $this->makeTour('bali-instagram-highlights', 'Bali Instagram Highlights');
        $this->discount($option);
        $tour->update(['status' => 'draft']);

        $this->get('/')->assertOk()->assertDontSee('data-homepage-promotion', false);
        $this->get('/admin/homepage-promotion')->assertRedirect('/admin/login');
        $this->patch('/admin/homepage-promotion', ['enabled' => '1'])
            ->assertRedirect('/admin/login');

        $this->withSession(['admin_logged_in' => true])
            ->from('/admin/homepage-promotion')
            ->patch('/admin/homepage-promotion', ['enabled' => 'invalid'])
            ->assertSessionHasErrors('enabled');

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

    private function discount(TourOption $option, int $percent = 10, ?array $participantTypes = null): void
    {
        $option->discounts()->create([
            'label' => 'Test offer', 'discount_type' => 'percentage', 'discount_value' => $percent,
            'participant_types' => $participantTypes, 'is_active' => true, 'priority' => 10,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\TourPackage;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DestinationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_filters_places_by_region(): void
    {
        $regions = [
            'south-bali' => ['uluwatu'],
            'central-bali' => ['ubud', 'kintamani'],
            'north-bali' => ['lovina'],
            'east-bali' => ['karangasem'],
            'island' => ['nusa-penida'],
        ];

        foreach ($regions as $region => $places) {
            $response = $this->get('/destinations?region='.$region)->assertOk();

            $this->assertSame($region, $response->viewData('activeRegion'));
            $this->assertSame($places, array_keys($response->viewData('places')));
        }

        $this->get('/destinations?region=unknown')
            ->assertOk()
            ->assertViewHas('activeRegion', 'all')
            ->assertViewHas('places', config('destinations.places'));
    }

    public function test_catalog_uses_scenic_photos_for_each_destination_card(): void
    {
        $catalog = $this->get('/destinations')->assertOk();
        $catalog->assertSeeInOrder(['</main>', 'Photo credits', 'Shrigusti', 'I Ketut Arnaya', 'S A B R I N A B A L I'], false);

        $this->get('/destinations?region=island')->assertOk()
            ->assertSee('I Ketut Arnaya')
            ->assertDontSee('S A B R I N A B A L I');

        $document = new DOMDocument;
        $document->loadHTML($catalog->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);

        foreach ([
            'ubud' => 'images/destinations/tegallalang.jpg',
            'uluwatu' => 'images/destinations/uluwatu-sunset.jpg',
            'kintamani' => 'images/destinations/mount-batur.jpg',
            'nusa-penida' => 'images/destinations/kelingking.jpg',
            'lovina' => 'images/destination-lovina.jpg',
            'karangasem' => 'images/destinations/tirta-gangga.jpg',
        ] as $slug => $image) {
            $this->assertFileExists(public_path($image));
            $this->assertSame(asset($image), $xpath->evaluate('string(//a[@href="'.route('destinations.detail', $slug).'"]/img/@src)'));
        }
    }

    public function test_detail_disclosure_lists_up_to_two_active_matching_tours_in_the_current_language(): void
    {
        TourPackage::withoutEvents(function (): void {
            foreach ([
                ['Older Ubud Tour', 'older-ubud-tour', 'Ubud', 'active'],
                ['Second Ubud Tour', 'second-ubud-tour', 'Ubud', 'active'],
                ['Published Ubud Tour', 'published-ubud-tour', ' Ubud Area ', 'active'],
                ['Unpublished Ubud Tour', 'unpublished-ubud-tour', 'Ubud', 'draft'],
                ['Published Lovina Tour', 'published-lovina-tour', 'Lovina', 'active'],
            ] as [$title, $slug, $area, $status]) {
                TourPackage::create(compact('title', 'slug', 'area', 'status'));
            }
        });

        $this->get('/id/destinations/ubud')
            ->assertOk()
            ->assertSeeInOrder(['id="plan-destination"', '<details', 'Lihat tur di Ubud', 'Published Ubud Tour', 'Second Ubud Tour'], false)
            ->assertSee('/id/tours/published-ubud-tour', false)
            ->assertSee('/id/custom-trip?destination=ubud#trip-form', false)
            ->assertDontSee('id="related-tours"', false)
            ->assertDontSee('Older Ubud Tour')
            ->assertDontSee('Unpublished Ubud Tour')
            ->assertDontSee('Published Lovina Tour');

        $this->get('/destinations/nusa-penida')
            ->assertOk()
            ->assertSee('/custom-trip?destination=nusa-penida#trip-form', false)
            ->assertDontSee('View tours in Nusa Penida');

        $this->get('/destinations/unknown')->assertNotFound();
    }

    public function test_destination_details_show_localized_attractions_with_local_photos(): void
    {
        $this->get('/destinations/ubud')
            ->assertOk()
            ->assertSeeInOrder([
                'Top attractions in Ubud',
                'Sacred Monkey Forest Sanctuary',
                'Tegallalang Rice Terraces',
                'Campuhan Ridge Walk',
                'Plan a day in Ubud',
            ])
            ->assertDontSee('Philip Nalangan')
            ->assertDontSee('Photo credits');

        $this->get('/id/destinations/ubud')
            ->assertOk()
            ->assertSee('Tempat menarik di Ubud')
            ->assertSee('Sawah Terasering Tegallalang')
            ->assertDontSee('Foto oleh')
            ->assertDontSee('Kredit foto');

        $this->get('/destinations/nusa-penida')->assertOk()
            ->assertSee('images/destinations/broken-beach.jpg', false)
            ->assertDontSee('I Ketut Arnaya')
            ->assertDontSee('images/img-review.jpeg', false);

        $this->get('/destinations/kintamani')->assertOk()
            ->assertSee('images/destinations/kintamani-cafe-view.jpg', false)
            ->assertDontSee('images/gall21.jpeg', false);

        $this->get('/destinations/karangasem')->assertOk()
            ->assertSee('images/destinations/lempuyang.jpg', false)
            ->assertDontSee('S A B R I N A B A L I')
            ->assertDontSee('images/hero-bg.webp', false);

        foreach (config('destinations.places') as $slug => $place) {
            $response = $this->get('/destinations/'.$slug)->assertOk();
            $hero = isset($place['hero']['attraction']) ? $place['attractions'][$place['hero']['attraction']] : $place['hero'];

            $this->assertFileExists(public_path($hero['image']));
            $response->assertSee($hero['image'], false);
            foreach ($place['attractions'] as $attraction) {
                $this->assertFileExists(public_path($attraction['image']));
                $response->assertSee($attraction['image'], false);
            }
        }
    }

    public function test_custom_trip_prefills_the_note_and_preserves_edits(): void
    {
        $this->get('/id/custom-trip?destination=ubud')
            ->assertOk()
            ->assertSee('Saya ingin mengunjungi Ubud.');

        $this->withSession(['_old_input' => ['message' => 'Ubud and a late lunch']])
            ->get('/custom-trip?destination=ubud')
            ->assertOk()
            ->assertSee('Ubud and a late lunch')
            ->assertDontSee('I’d like to visit Ubud.');

        $this->get('/custom-trip?destination[]=ubud')
            ->assertOk()
            ->assertViewHas('initialMessage', '');
    }
}

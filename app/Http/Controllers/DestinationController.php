<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

final class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        $regions = config('destinations.regions');
        $requestedRegion = $request->query('region');
        $activeRegion = in_array($requestedRegion, $regions, true) ? $requestedRegion : 'all';
        $places = config('destinations.places');

        if ($activeRegion !== 'all') {
            $places = array_filter($places, fn (array $place): bool => $place['region'] === $activeRegion);
        }

        $cardPhotos = array_map(fn (array $place): array => $this->heroPhoto($place) + ['label' => $place['name']], $places);
        $photoCredits = collect($places)->flatMap(function (array $place, string $slug) {
            $photos = collect($place['attractions'])
                ->map(fn (array $photo, string $key): array => $photo + ['label' => __("destinations.places.$slug.attractions.$key.title")]);

            if (! isset($place['hero']['attraction'])) {
                $photos->prepend($place['hero'] + ['label' => $place['name']]);
            }

            return $photos->filter(fn (array $photo): bool => isset($photo['credit']))->values();
        });

        return view('pages.destinations', compact('regions', 'activeRegion', 'places', 'cardPhotos', 'photoCredits'));
    }

    public function show(string $slug): View
    {
        $place = config('destinations.places')[$slug] ?? null;
        abort_if($place === null, 404);

        $tours = TourPackage::query()
            ->where('status', 'active')
            ->where(fn ($query) => $query
                ->whereIn('slug', $place['tour_slugs'])
                ->orWhereIn(DB::raw('LOWER(TRIM(area))'), $place['areas']))
            ->latest()
            ->orderByDesc('id')
            ->limit(2)
            ->get(['title', 'slug', 'main_image']);

        $hero = $this->heroPhoto($place);

        return view('pages.destination-detail', compact('slug', 'place', 'tours', 'hero'));
    }

    private function heroPhoto(array $place): array
    {
        $attraction = $place['hero']['attraction'] ?? null;

        return $attraction === null ? $place['hero'] : $place['attractions'][$attraction];
    }
}

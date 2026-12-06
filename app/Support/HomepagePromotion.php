<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

final class HomepagePromotion
{
    public function enabled(): bool
    {
        $path = $this->path();

        if (! File::exists($path)) {
            return true;
        }

        $stored = json_decode(File::get($path), true);
        return ($stored['enabled'] ?? false) === true;
    }

    public function save(bool $enabled): void
    {
        $path = $this->path();
        File::ensureDirectoryExists(dirname($path));
        File::replace($path, json_encode(['enabled' => $enabled], JSON_THROW_ON_ERROR), 0600);
    }

    public function offer(): ?array
    {
        $tours = TourPackage::query()
            ->where('status', 'active')
            ->whereHas('activeOptions.discounts', fn (Builder $query) => $query->currentlyValid())
            ->with(['activeOptions.prices', 'activeOptions.discounts'])
            ->orderBy('id')
            ->get(['id', 'slug', 'title', 'adult_price', 'child_price']);

        $offer = null;
        $bestRank = null;

        foreach ($tours as $tour) {
            $promotion = TourCardPromotion::make($tour);
            if (! $promotion['active']) {
                continue;
            }

            $rate = 100 * $promotion['saving_adult'] / $promotion['base_adult_price'];
            $rank = [$rate, $promotion['saving_adult']];
            if ($bestRank !== null && $rank <= $bestRank) {
                continue;
            }

            $bestRank = $rank;
            $offer = [
                'id' => $tour->id,
                'slug' => $tour->slug,
                'title' => $tour->title,
                'percent' => $promotion['discount_type'] === 'percentage'
                    ? $promotion['discount_value']
                    : (int) floor($rate),
                'saving' => $promotion['saving_adult_text'],
                'saving_amount' => $promotion['saving_adult'],
            ];
        }

        return $offer;
    }

    private function path(): string
    {
        return Storage::disk('local')->path('homepage-promotion.json');
    }
}

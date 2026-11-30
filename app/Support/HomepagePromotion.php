<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\TourPackage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

final class HomepagePromotion
{
    public function settings(): array
    {
        $path = $this->path();

        if (! File::exists($path)) {
            return [
                'enabled' => true,
                'tour_package_id' => TourPackage::query()
                    ->where('slug', 'bali-instagram-highlights')
                    ->value('id'),
            ];
        }

        $stored = json_decode(File::get($path), true);
        $tourPackageId = $stored['tour_package_id'] ?? null;

        return [
            'enabled' => ($stored['enabled'] ?? false) === true,
            'tour_package_id' => is_int($tourPackageId) ? $tourPackageId : null,
        ];
    }

    public function save(bool $enabled, ?int $tourPackageId): void
    {
        $path = $this->path();
        File::ensureDirectoryExists(dirname($path));
        File::replace($path, json_encode([
            'enabled' => $enabled,
            'tour_package_id' => $tourPackageId,
        ], JSON_THROW_ON_ERROR), 0600);
    }

    public function banner(array $settings): ?array
    {
        if (! $settings['enabled'] || ! $settings['tour_package_id']) {
            return null;
        }

        $tour = TourPackage::query()
            ->where('status', 'active')
            ->with('defaultActiveOption.prices')
            ->find($settings['tour_package_id']);

        if ($tour === null) {
            return null;
        }

        $card = TourViewData::make($tour);

        return $card['promotion']['active'] ? $card : null;
    }

    private function path(): string
    {
        return Storage::disk('local')->path('homepage-promotion.json');
    }
}

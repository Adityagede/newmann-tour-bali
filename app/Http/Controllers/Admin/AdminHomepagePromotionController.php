<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Support\HomepagePromotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class AdminHomepagePromotionController extends Controller
{
    public function edit(HomepagePromotion $promotion): View
    {
        $settings = $promotion->settings();

        return view('admin.homepage-promotion.edit', [
            'settings' => $settings,
            'banner' => $promotion->banner($settings),
            'tourPackages' => TourPackage::query()->where('status', 'active')->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function update(Request $request, HomepagePromotion $promotion): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
            'tour_package_id' => [
                Rule::requiredIf($request->boolean('enabled')),
                'nullable',
                'integer',
                Rule::exists('tour_packages', 'id')->where('status', 'active'),
            ],
        ], [], ['tour_package_id' => 'published tour package']);

        $tourPackageId = $validated['tour_package_id'] ?? null;
        $promotion->save((bool) $validated['enabled'], $tourPackageId === null ? null : (int) $tourPackageId);

        return to_route('admin.homepage-promotion.edit')->with('success', 'Homepage promotion updated.');
    }
}

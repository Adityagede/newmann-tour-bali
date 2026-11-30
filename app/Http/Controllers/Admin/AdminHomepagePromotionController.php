<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\HomepagePromotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class AdminHomepagePromotionController extends Controller
{
    public function edit(HomepagePromotion $promotion): View
    {
        $enabled = $promotion->enabled();

        return view('admin.homepage-promotion.edit', [
            'enabled' => $enabled,
            'offer' => $enabled ? $promotion->offer() : null,
        ]);
    }

    public function update(Request $request, HomepagePromotion $promotion): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $promotion->save((bool) $validated['enabled']);

        return to_route('admin.homepage-promotion.edit')->with('success', 'Homepage promotion updated.');
    }
}

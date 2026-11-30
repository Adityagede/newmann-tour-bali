<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class BookingAnalytics
{
    public static function rememberLead(Request $request, string $reference, string $flow, ?string $tourSlug = null): void
    {
        $request->session()->put('analytics_leads.'.Str::random(32), [
            'reference' => $reference,
            'flow' => $flow,
            'tour_slug' => $tourSlug,
        ]);
    }

    public static function receiptToken(Request $request, string $reference): ?string
    {
        foreach ($request->session()->get('analytics_leads', []) as $token => $lead) {
            if ($lead['reference'] === $reference) {
                return $token;
            }
        }

        return null;
    }
}

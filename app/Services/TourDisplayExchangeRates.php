<?php

declare(strict_types=1);

namespace App\Services;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class TourDisplayExchangeRates
{
    private const FEED = 'https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml';

    private const SNAPSHOT = 'tour-display-exchange-rates:ecb';

    public function latest(): ?array
    {
        $snapshot = Cache::get(self::SNAPSHOT);
        $refreshKey = self::SNAPSHOT.':refresh';

        // Claim the refresh before calling the ECB. Other requests can use the saved rates.
        if (Cache::add($refreshKey, true, now()->addMinutes(5))) {
            $updated = $this->fetch();

            if ($updated !== null && $updated['as_of'] >= ($snapshot['as_of'] ?? '')) {
                $ttl = $updated['expires_at'] - now()->timestamp;
                Cache::put(self::SNAPSHOT, $updated, $ttl);
                Cache::put($refreshKey, true, min($ttl, 6 * 3600));

                return $updated;
            }
        }

        return $snapshot;
    }

    private function fetch(): ?array
    {
        $client = Http::connectTimeout(2)->timeout(4);

        // PHP's Windows cURL build may not have a CA bundle configured.
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
            $client->withOptions(['curl' => [CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA]]);
        }

        try {
            $response = $client->get(self::FEED);
        } catch (ConnectionException $exception) {
            Log::warning('Could not connect to the ECB exchange-rate feed.', ['error' => $exception->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('The ECB exchange-rate feed returned an error.', ['status' => $response->status()]);

            return null;
        }

        $xml = simplexml_load_string($response->body(), options: LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $day = $xml === false ? null : ($xml->xpath('//*[local-name()="Cube"][@time]')[0] ?? null);
        $asOf = (string) ($day['time'] ?? '');
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $asOf, new DateTimeZone('UTC'));
        $today = now('UTC')->startOfDay();

        // A recent working-day quote remains usable through weekends and holidays.
        if ($date === false || $date->format('Y-m-d') !== $asOf || $date > $today || $date <= $today->copy()->subDays(7)) {
            return null;
        }

        $euroRates = [];
        foreach ($day->children('http://www.ecb.int/vocabulary/2002-08-01/eurofxref') as $entry) {
            $attributes = $entry->attributes();
            $rate = (string) $attributes['rate'];
            if (is_numeric($rate) && is_finite((float) $rate) && $rate > 0) {
                $euroRates[(string) $attributes['currency']] = (float) $rate;
            }
        }

        $rates = [];
        foreach (array_keys(config('tour.display_currencies')) as $code) {
            if (! isset($euroRates[$code], $euroRates['IDR'])) {
                return null;
            }

            $rate = $euroRates[$code] / $euroRates['IDR'];
            if (! is_finite($rate) || $rate <= 0) {
                return null;
            }

            $rates[$code] = $rate;
        }

        return [
            'as_of' => $asOf,
            'expires_at' => $date->modify('+7 days')->getTimestamp(),
            'rates' => $rates,
        ];
    }
}

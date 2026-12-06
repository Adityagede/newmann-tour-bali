<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class TourDisplayExchangeRatesTest extends TestCase
{
    private const FEED = 'https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml';

    public function test_it_caches_cross_rates_and_uses_a_recent_snapshot_during_an_outage(): void
    {
        $this->travelTo(now('UTC')->setDate(2026, 12, 5)->setTime(12, 0));
        Http::preventStrayRequests();
        Http::fake([self::FEED => Http::sequence()
            ->push($this->feed('2026-12-04'))
            ->push('', 503)
            ->push($this->feed('2026-12-04'))]);

        $this->getJson(route('tour.display-rates'))->assertOk()->assertJsonPath('as_of', '2026-12-04')
            ->assertJsonPath('rates', ['IDR' => 1, 'USD' => 0.000055, 'AUD' => 0.00008]);
        $this->getJson('/id/tour-display-rates')->assertOk()
            ->assertJsonPath('rates', ['IDR' => 1, 'USD' => 0.000055, 'AUD' => 0.00008]);
        Http::assertSentCount(1);

        $this->travel(6)->hours();
        $this->getJson('/tour-display-rates')->assertOk()->assertJsonPath('as_of', '2026-12-04');
        $this->getJson('/tour-display-rates')->assertOk();
        Http::assertSentCount(2);

        $this->travel(7)->days();
        $this->getJson('/tour-display-rates')->assertServiceUnavailable()->assertJson(['rates' => null]);
        Http::assertSentCount(3);
    }

    public function test_an_incomplete_feed_cannot_publish_partial_rates(): void
    {
        $today = now('UTC')->toDateString();
        $incomplete = str_replace('<Cube currency="AUD" rate="1.6"/>', '', $this->feed($today));
        Http::preventStrayRequests();
        Http::fake([self::FEED => Http::response($incomplete)]);

        $this->getJson(route('tour.display-rates'))->assertServiceUnavailable()->assertJson(['rates' => null]);
        $this->getJson(route('tour.display-rates'))->assertServiceUnavailable();
        Http::assertSentCount(1);
    }

    private function feed(string $date): string
    {
        return <<<XML
            <?xml version="1.0" encoding="UTF-8"?>
            <gesmes:Envelope xmlns:gesmes="http://www.gesmes.org/xml/2002-08-01"
                xmlns="http://www.ecb.int/vocabulary/2002-08-01/eurofxref">
                <Cube>
                    <Cube time="$date">
                        <Cube currency="USD" rate="1.1"/>
                        <Cube currency="AUD" rate="1.6"/>
                        <Cube currency="IDR" rate="20000"/>
                    </Cube>
                </Cube>
            </gesmes:Envelope>
            XML;
    }
}

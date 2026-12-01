<?php

declare(strict_types=1);

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class HomepageTransportTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('localizedHomepages')]
    public function test_transport_links_open_localized_whatsapp_messages_and_offer_custom_trip_separately(
        string $homepage,
        string $customTripPath,
        string $recommendation,
        string $passengerField,
    ): void {
        $response = $this->get($homepage)->assertOk();

        $document = new DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $links = $xpath->query('//section[@id="vehicles"]//a');

        $this->assertCount(3, $links);

        foreach (['Toyota Avanza / Innova', 'Toyota Hiace', $recommendation] as $index => $expectedMessage) {
            $href = $links->item($index)->getAttribute('href');
            $url = parse_url($href);

            $this->assertSame('https', $url['scheme']);
            $this->assertSame('wa.me', $url['host']);
            $this->assertSame('/6287887243495', $url['path']);

            parse_str($url['query'], $query);
            $this->assertStringContainsString($expectedMessage, $query['text']);
            $this->assertStringContainsString($passengerField, $query['text']);
        }

        $this->assertSame(
            $links->item(2)->getAttribute('href'),
            $xpath->evaluate('string(//a[@href="#vehicles"]/following-sibling::a/@href)'),
        );
        $this->assertSame(1, $xpath->query('//section[@id="tours"]//a[@href="'.url($customTripPath).'"]')->length);
    }

    public static function localizedHomepages(): array
    {
        return [
            'English' => ['/', '/custom-trip', 'recommend private transport', 'Number of passengers:'],
            'Indonesian' => ['/id', '/id/custom-trip', 'rekomendasikan kendaraan privat', 'Jumlah penumpang:'],
        ];
    }
}

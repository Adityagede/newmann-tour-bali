<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Not only a guide')
            ->assertSeeText('October 2024')
            ->assertSeeText('Tripadvisor review')
            ->assertDontSeeText('Replace this with your real Tripadvisor')
            ->assertSeeText('Guest moments will be added soon.');

        $this->get('/id')
            ->assertOk()
            ->assertSeeText('Lebih dari sekadar pemandu')
            ->assertSeeText('Oktober 2024')
            ->assertSeeText('Ulasan Tripadvisor')
            ->assertSeeText('Momen tamu akan segera ditambahkan.')
            ->assertDontSeeText('Not only a guide');
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_consultation_without_login(): void
    {
        $response = $this->get('/konsultasi');

        $response->assertRedirect('/login');
        $response->assertSessionHas('warning', 'Silakan login terlebih dahulu untuk mengakses fitur konsultasi.');
    }
}



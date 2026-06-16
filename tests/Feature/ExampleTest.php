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

    public function test_contact_page_returns_successful_response(): void
    {
        $this->get('/contact')->assertStatus(200);
    }

    public function test_profile_page_returns_successful_response(): void
    {
        $this->get('/profile')->assertStatus(200);
    }

    public function test_activities_page_returns_successful_response(): void
    {
        $this->get('/activities')->assertStatus(200);
    }

    public function test_activity_detail_returns_successful_response(): void
    {
        $this->get('/activities/routine/tafsir-pagi')->assertStatus(200);
    }
}

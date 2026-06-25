<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;
    public function test_contact_form_stores_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Form Test',
            'email' => 'formtest@example.com',
            'message' => 'Pesan dari test otomatis',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('contact_sent', true);
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'formtest@example.com',
            'name' => 'Form Test',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\DonationPageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DonationFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DonationPageContent::instance();
        Storage::fake('public');
    }

    public function test_website_donation_requires_receipt(): void
    {
        $response = $this->post(route('donation.store'), [
            'full_name' => 'Jamaah Test',
            'category' => Donation::CATEGORY_INFAQ,
            'amount' => '100.000',
            'payment_method' => 'bsi',
        ]);

        $response->assertSessionHasErrors('receipt');
        $response->assertSessionMissing('status');
        $this->assertDatabaseCount('donations', 0);
    }

    public function test_website_donation_allows_missing_phone(): void
    {
        $response = $this->post(route('donation.store'), [
            'full_name' => 'Jamaah Test',
            'category' => Donation::CATEGORY_INFAQ,
            'amount' => '100.000',
            'payment_method' => 'bsi',
            'receipt' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('donations', [
            'full_name' => 'Jamaah Test',
            'phone' => null,
            'source' => Donation::SOURCE_WEBSITE,
        ]);
    }
}

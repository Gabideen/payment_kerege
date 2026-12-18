<?php

namespace Tests\Feature;

use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingPrefillTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_saves_contact_info_to_products_and_autofills_payment_form(): void
    {
        $country = Country::create(['name' => 'Mongolia']);
        Country::create(['name' => 'Niger']);
        Country::create(['name' => 'Nigeria']);

        $response = $this->postJson('/booking', [
            'title' => 'Orkhon Valley Exploration',
            'tour_code' => 'LGK1',
            'tour_type' => 'Joining Tour',
            'duration' => '8 Days / 7 Nights',
            'travel_date' => 'May 20, 2027 – May 27, 2027',
            'selected_pax' => 4,
            'tour_price' => 720,
            'total_price' => 2880,
            'deposit_amount' => 864,
            'amount' => 864,
            'full_name' => 'Nurtai Baatar',
            'email' => 'nurtai@example.com',
            'phone' => '+976 88875500',
            'nationality' => 'Mongolia',
            'message' => 'Vegetarian meals please',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $productId = $response->json('product_id');
        $paymentUrl = $response->json('payment_url');
        $this->assertSame(route('payment.form', $productId), $paymentUrl);

        $this->assertDatabaseHas('products', [
            'id' => $productId,
            'first_name' => 'Nurtai',
            'last_name' => 'Baatar',
            'email' => 'nurtai@example.com',
            'phone' => '+976 88875500',
            'country_id' => $country->id,
            'order_note' => 'Vegetarian meals please',
        ]);

        // Simulate the customer's browser opening payment_url in a fresh session (no cookies from API POST).
        $this->flushSession();

        $formResponse = $this->get($paymentUrl);
        $formResponse->assertOk();
        $formResponse->assertSee('A deposit of 30% of the total tour price is required to confirm your booking.');
        $formResponse->assertDontSee('The remaining balance can be paid later as per our terms.');
        $formResponse->assertSee('value="Nurtai"', false);
        $formResponse->assertSee('value="Baatar"', false);
        $formResponse->assertSee('value="nurtai@example.com"', false);
        $formResponse->assertSee('value="+976 88875500"', false);
        $formResponse->assertSee('Vegetarian meals please');
        $formResponse->assertSee('value="' . $country->id . '" selected', false);
    }
}

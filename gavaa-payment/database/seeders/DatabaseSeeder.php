<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\EmailTemplate;
use App\Models\Page;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user already created by filament:install

        // Seed countries
        $countries = [
            'Afghanistan', 'Albania', 'Algeria', 'Andorra', 'Angola', 'Argentina', 'Armenia',
            'Australia', 'Austria', 'Azerbaijan', 'Bahamas', 'Bahrain', 'Bangladesh', 'Belarus',
            'Belgium', 'Belize', 'Benin', 'Bhutan', 'Bolivia', 'Bosnia and Herzegovina',
            'Botswana', 'Brazil', 'Brunei', 'Bulgaria', 'Burkina Faso', 'Burundi',
            'Cambodia', 'Cameroon', 'Canada', 'Chad', 'Chile', 'China', 'Colombia',
            'Costa Rica', 'Croatia', 'Cuba', 'Cyprus', 'Czechia', 'Denmark',
            'Democratic Republic of the Congo', 'Djibouti', 'Dominican Republic', 'Ecuador',
            'Egypt', 'El Salvador', 'Estonia', 'Ethiopia', 'Fiji', 'Finland', 'France',
            'Georgia', 'Germany', 'Ghana', 'Greece', 'Guatemala', 'Guinea', 'Haiti',
            'Honduras', 'Hungary', 'Iceland', 'India', 'Indonesia', 'Iran', 'Iraq',
            'Ireland', 'Israel', 'Italy', 'Jamaica', 'Japan', 'Jordan', 'Kazakhstan',
            'Kenya', 'Kuwait', 'Kyrgyzstan', 'Laos', 'Latvia', 'Lebanon', 'Libya',
            'Liechtenstein', 'Lithuania', 'Luxembourg', 'Madagascar', 'Malaysia', 'Maldives',
            'Mali', 'Malta', 'Mexico', 'Moldova', 'Monaco', 'Mongolia', 'Montenegro',
            'Morocco', 'Mozambique', 'Myanmar', 'Namibia', 'Nepal', 'Netherlands',
            'New Zealand', 'Nicaragua', 'Niger', 'Nigeria', 'North Korea', 'Norway',
            'Oman', 'Pakistan', 'Panama', 'Paraguay', 'Peru', 'Philippines', 'Poland',
            'Portugal', 'Qatar', 'Romania', 'Russia', 'Rwanda', 'Saudi Arabia', 'Senegal',
            'Serbia', 'Singapore', 'Slovakia', 'Slovenia', 'Somalia', 'South Africa',
            'South Korea', 'Spain', 'Sri Lanka', 'Sudan', 'Sweden', 'Switzerland',
            'Syria', 'Tajikistan', 'Tanzania', 'Thailand', 'Tunisia', 'Turkey',
            'Turkmenistan', 'Uganda', 'Ukraine', 'United Arab Emirates', 'United Kingdom',
            'United States of America', 'Uruguay', 'Uzbekistan', 'Venezuela', 'Vietnam',
            'Yemen', 'Zambia', 'Zimbabwe',
        ];

        foreach ($countries as $country) {
            Country::create(['name' => $country]);
        }

        // Seed pages
        Page::create([
            'title' => 'TERMS & CONDITIONS',
            'slug' => 'terms-and-conditions',
            'content' => '<h2><strong>TERMS &amp; CONDITIONS</strong></h2><p>To confirm your tour, you need to fill out our tour application form and deposit 600 USD per person. We accept online booking with Visa cards or bank transfer. After successfully deposit transaction we will send you a confirmation email. We ask you to make your payment 3 weeks prior to the tour start date. For short tours such as the city tour, booking is not required.</p><h2><strong>Terms:</strong></h2><p>There are a certain set of rules that must be followed. The guide is experienced and concerned about your safety as well as their own and will do their best to ensure no incidents. Please respect the guides and follow the guidelines they set for the tour. This is for everyone\'s safety.</p><h2><strong>Cancellations Policy:</strong></h2><p>Cancellation more than a month before departure will result in payment of 300 USD reimbursements. Cancellation less than a month before departure will result in payment of 600 USD reimbursements. And the rest of the payment will be refunded.</p><h2><strong>Responsibilities:</strong></h2><p>The primary concern during our tours is your and our safety. We must provide tours as they are booked. We will stick to a time and start date that won\'t changed. We will provide you with an experienced local team who knows the locations and logistics.</p>',
        ]);

        Page::create([
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'content' => '<h2>Privacy Policy</h2><p>Your privacy is important to us. This privacy policy explains how we collect, use, and protect your personal information when you use our payment services.</p><p>We collect personal information such as your name, email, phone number, and billing address when you make a payment. This information is used solely for processing your payment and communicating with you about your booking.</p><p>We do not share your personal information with third parties except as required to process your payment through our secure payment gateway.</p>',
        ]);

        // Seed products
        Product::create([
            'title' => 'Mongolia tour',
            'description' => 'Gobi Desert, Naadam festival and Altai mountains 22 days tour.',
            'amount' => 3475,
        ]);

        Product::create([
            'title' => 'Altai Tavan Bogd national park 8 days tour',
            'description' => 'First Payment 300USD - Paid. Second Payment 1310USD. Remaining Balance 1310USD',
            'amount' => 1310,
        ]);

        Product::create([
            'title' => 'North and South Mongolia',
            'description' => 'North and South Mongolian discover tour 9 days',
            'amount' => 6925,
        ]);

        Product::create([
            'title' => 'Mongolia Cultural & Eagle Festival Tour 11 Days',
            'description' => 'Total Package Price: 2,950USD/PAX. Down Payment (30%): 1,770 USD',
            'amount' => 1770,
        ]);

        Product::create([
            'title' => 'Golden Eagle Festival & Altai Lakes Adventure 12 Days',
            'description' => 'Down payment: 1120USD. Balance: 2615USD',
            'amount' => 2615,
        ]);

        Product::create([
            'title' => 'Northern Mongolia & Reindeer Herders Autumn 10-Day Tour',
            'description' => 'Tour Total Price: 5,960 USD. Down Payment (20%): 1,192 USD',
            'amount' => 1192,
        ]);

        Product::create([
            'title' => 'Kazakhstan Landscapes & Wildlife Photography Tour 12 Days',
            'description' => 'Tour price per person: 2590USD. Down payment: 2590USD',
            'amount' => 5180,
        ]);

        Product::create([
            'title' => '9-Day Mongolia & Eagle Hunter Cultural Adventure',
            'description' => 'Remaining balance USD2128',
            'amount' => 2128,
        ]);

        Product::create([
            'title' => 'Naadam Festival & Central Mongolia Cultural Journey 12-day tour',
            'description' => 'Tour Price per person: 3300USD/pax. Down Payment: 3000USD',
            'amount' => 3000,
        ]);

        Product::create([
            'title' => 'Classic Mongolia Circuit 16 Days Joining Tour',
            'description' => 'Total Tour Cost Adult (per person): USD 2500. Deposit Amount (30%): USD 2100',
            'amount' => 2100,
        ]);

        Product::create([
            'title' => 'Grand Altai Trekking Expedition 11 Days Tour',
            'description' => 'Total Tour Cost (per person) USD 3670. Deposit Amount (30%) USD 1100',
            'amount' => 1100,
        ]);

        Product::create([
            'title' => 'Karakorum & Tsenkher Hot Springs 6 Days Tour',
            'description' => 'Tour Price /per person/: 1780USD. Down Payment: 1600USD',
            'amount' => 1600,
        ]);

        Product::create([
            'title' => '17-Day Mongolia Grand Adventure & Naadam Festival Tour',
            'description' => 'Tour Total package: 6300USD. Down payment: 1900USD',
            'amount' => 1900,
        ]);

        Product::create([
            'title' => 'Mongolia Horseback Riding & Wilderness Adventure 5 Days',
            'description' => 'Terelj National Park, Nomadic Culture, Horseback Riding, Hustai National Park',
            'amount' => 1900,
        ]);

        Product::create([
            'title' => 'Naadam Festival Tour 2 Days',
            'description' => '2 days Naadam Festival experience',
            'amount' => 816,
        ]);

        Product::create([
            'title' => 'Grand Altai Trekking Expedition 11 Days',
            'description' => 'Western Mongolia – Altai Tavan Bogd National Park. Trekking Days: 8 days',
            'amount' => 2660,
        ]);

        Product::create([
            'title' => 'Kazakhstan & Kyrgyzstan Explorer 12 Days',
            'description' => 'Tour package price: 2400USD/pax. Down payment 30%: 2880USD',
            'amount' => 2880,
        ]);

        Product::create([
            'title' => 'Khuiten Peak Climbing Expedition',
            'description' => 'Tour package price: 3840USD. Down payment: 1150USD',
            'amount' => 1150,
        ]);

        Product::create([
            'title' => 'Mongolia Photography Tour 15 Days',
            'description' => 'Total Tour Cost: USD 5840. Deposit Amount (30%): USD 1752',
            'amount' => 1750,
        ]);

        // Seed email template
        EmailTemplate::create([
            'template_for' => 'PAYMENT_DONE',
            'title' => 'Payment Completed',
            'content' => 'Hello, :first_name :last_name. Payment Completed!',
        ]);
    }
}
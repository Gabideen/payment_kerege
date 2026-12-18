<?php

namespace App\Http\Controllers;

use App\Mail\PaymentSuccessMail;
use App\Models\Country;
use App\Models\Payment;
use App\Models\PaymentRequest;
use App\Models\Product;
use App\Services\GolomtBankService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    protected GolomtBankService $golomtBank;

    public function __construct(GolomtBankService $golomtBank)
    {
        $this->golomtBank = $golomtBank;
    }

    public function receiveBooking(Request $request)
    {
        // Extract tour price per person (single selected value from list)
        $rawPrice = $request->input('tour_price')
            ?? $request->input('price_per_person')
            ?? $request->input('price')
            ?? $request->input('rate');
        $pricePerPerson = $rawPrice !== null
            ? (float) preg_replace('/[^0-9.]/', '', (string) $rawPrice)
            : null;

        // Selected tour type (single value)
        $tourType = $request->input('tour_type')
            ?? $request->input('type')
            ?? 'Joining Tour';

        // Selected travelers / pax
        $rawPax = $request->input('selected_pax')
            ?? $request->input('pax')
            ?? $request->input('travelers')
            ?? $request->input('number_of_travelers')
            ?? 1;
        $selectedPax = (int) preg_replace('/[^0-9]/', '', (string) $rawPax) ?: 1;

        // Total price
        $rawTotal = $request->input('total_price') ?? $request->input('total_amount');
        if ($rawTotal !== null) {
            $totalPrice = (float) preg_replace('/[^0-9.]/', '', (string) $rawTotal);
        } elseif ($pricePerPerson !== null) {
            $totalPrice = round($pricePerPerson * $selectedPax, 2);
        } else {
            $totalPrice = null;
        }

        // Deposit
        $rawDeposit = $request->input('deposit_amount')
            ?? $request->input('deposit')
            ?? $request->input('reserve_deposit');
        $depositAmount = $rawDeposit !== null
            ? (float) preg_replace('/[^0-9.]/', '', (string) $rawDeposit)
            : null;

        // Charge amount
        $rawAmount = $request->input('amount');
        if ($rawAmount !== null) {
            $amount = (float) preg_replace('/[^0-9.]/', '', (string) $rawAmount);
        } elseif ($depositAmount !== null && $depositAmount > 0) {
            $amount = $depositAmount;
        } elseif ($totalPrice !== null) {
            $amount = $totalPrice;
        } elseif ($pricePerPerson !== null) {
            $amount = $pricePerPerson;
        } else {
            $amount = 0;
        }

        // Highlights parsing
        $highlights = $request->input('highlights');
        if (is_string($highlights)) {
            $decoded = json_decode($highlights, true);
            if (is_array($decoded)) {
                $highlights = $decoded;
            } else {
                $highlights = array_values(array_filter(array_map('trim', preg_split('/[\r\n]+/', $highlights))));
            }
        }

        // Route parsing
        $route = $request->input('route');
        if (is_string($route)) {
            $decoded = json_decode($route, true);
            if (is_array($decoded)) {
                $route = $decoded;
            } else {
                $route = array_values(array_filter(array_map('trim', preg_split('/(->|→|,)/', $route))));
            }
        }

        // Pricing tiers parsing
        $pricingTiers = $request->input('pricing_tiers');
        if (is_string($pricingTiers)) {
            $decoded = json_decode($pricingTiers, true);
            if (is_array($decoded)) {
                $pricingTiers = $decoded;
            }
        }

        // Travel dates parsing
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        if (!$startDate && $request->filled('travel_date')) {
            $dates = preg_split('/(–|-|to)/u', (string) $request->input('travel_date'));
            if (count($dates) >= 2) {
                try {
                    $startDate = \Carbon\Carbon::parse(trim($dates[0]))->toDateString();
                    $endDate = \Carbon\Carbon::parse(trim($dates[1]))->toDateString();
                } catch (\Exception $e) {
                    // Ignore parse errors
                }
            }
        }

        // Customer Contact Information
        $firstName = $request->input('first_name');
        $lastName = $request->input('last_name');
        if (!$firstName && $request->filled('full_name')) {
            $parts = preg_split('/\s+/', trim((string) $request->input('full_name')), 2);
            $firstName = $parts[0] ?? '';
            $lastName = $parts[1] ?? '';
        }

        $countryId = $request->input('country_id');
        if (!$countryId && $request->filled('nationality')) {
            $nationality = trim((string) $request->input('nationality'));
            $country = Country::whereNull('parent_id')->where('name', $nationality)->first()
                ?? Country::whereNull('parent_id')->where('name', 'LIKE', '%' . $nationality . '%')->first();
            if ($country) {
                $countryId = $country->id;
            }
        }

        $email = $request->input('email') ?? $request->input('email_address');
        $phone = $request->input('phone') ?? $request->input('whatsapp');
        $orderNote = $request->input('order_note') ?? $request->input('message') ?? $request->input('special_request');

        $title = $request->input('title')
            ?? $request->input('tour_name')
            ?? $request->input('product_title')
            ?? 'Tour Booking';

        $product = Product::create([
            'title' => $title,
            'tour_code' => $request->input('tour_code') ?? $request->input('tour_id') ?? $request->input('code'),
            'tour_url' => $request->input('tour_url') ?? $request->input('url') ?? $request->input('website'),
            'tour_type' => $tourType,
            'duration' => $request->input('duration'),
            'days' => $request->input('days') ? (int) $request->input('days') : null,
            'nights' => $request->input('nights') ? (int) $request->input('nights') : null,
            'image' => $request->input('image') ?? $request->input('image_url'),
            'description' => $request->input('description') ?? $request->input('overview'),
            'highlights' => $highlights,
            'route' => $route,
            'selected_pax' => $selectedPax,
            'price_per_person' => $pricePerPerson,
            'total_price' => $totalPrice,
            'amount' => $amount,
            'deposit_amount' => $depositAmount,
            'pricing_tiers' => $pricingTiers,
            'price_note' => $request->input('price_note'),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => true,
            'first_name' => $firstName ?: null,
            'last_name' => $lastName ?: null,
            'email' => $email ?: null,
            'phone' => $phone ?: null,
            'country_id' => $countryId ?: null,
            'order_note' => $orderNote ?: null,
        ]);

        $paymentUrl = route('payment.form', $product->id);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Booking received successfully',
                'product_id' => $product->id,
                'payment_url' => $paymentUrl,
            ]);
        }

        return redirect()->to($paymentUrl);
    }

    public function showForm($id = null)
    {
        $countries = Country::whereNull('parent_id')->orderBy('name')->get();

        $product = $id
            ? Product::find($id)
            : Product::first();

        if (!$product) {
            return redirect()->route('payment.form')
                ->with('error', 'No tour packages available at the moment.');
        }

        return view('payment.form', compact('countries', 'product'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'amount' => 'required|numeric|min:1',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'street_address' => 'required|string|max:255',
            'town_city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'zipcode' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'order_note' => 'nullable|string',
        ]);

        $payment = Payment::create([
            'product_id' => $validated['product_id'],
            'status' => 'PENDING',
            'amount' => $validated['amount'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'company_name' => $validated['company_name'] ?? null,
            'country_id' => $validated['country_id'],
            'street_address' => $validated['street_address'],
            'town_city' => $validated['town_city'],
            'state' => $validated['state'] ?? null,
            'zipcode' => $validated['zipcode'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'order_note' => $validated['order_note'] ?? null,
            'invoice_no' => (string) Str::uuid(),
        ]);

        $transactionId = str_pad($payment->id, 6, '0', STR_PAD_LEFT);
        $result = $this->golomtBank->createInvoice([
            'amount' => $validated['amount'],
            'transaction_id' => $transactionId,
            'email' => $validated['email'],
            'gen_token' => 'Y',
            'return_type' => 'GET',
            'social_deeplink' => 'N',
        ]);

        PaymentRequest::create([
            'payment_id' => $payment->id,
            'request_body' => json_encode($result['request_body'] ?? []),
            'response_body' => json_encode($result['response_body'] ?? []),
        ]);

        if ($result['success'] && $result['invoice']) {
            $payment->update(['invoice_no' => $result['invoice']]);

            $lang = $request->input('lang', config('golomt.default_lang', 'en'));
            $lang = in_array($lang, ['mn', 'en'], true) ? $lang : 'mn';

            $method = $request->boolean('use_socialpay') ? 'socialpay' : 'payment';

            $paymentUrl = $this->golomtBank->getPaymentUrl($result['invoice'], $method, $lang);
            return redirect()->away($paymentUrl);
        }

        $payment->update(['status' => 'FAILED']);

        return redirect()->route('payment.form')
            ->with('error', 'Payment processing failed: ' . ($result['error'] ?? 'Unknown error'));
    }

    public function callback(Request $request)
    {
        Log::info('Golomt Bank Callback received', $request->all());

        $checksum = (string) $request->input('checksum', '');
        $transactionId = (string) $request->input('transactionId', '');
        $invoiceNo = (string) $request->input('invoice', '');
        $errorCode = (string) $request->input('errorCode', '');
        $amount = (string) $request->input('amount', '');
        $token = (string) $request->input('token', '');

        $payment = Payment::where('invoice_no', $invoiceNo)->first();

        if (!$payment) {
            Log::error('Callback: Payment not found', ['invoice' => $invoiceNo]);
            return response('Payment not found', 404);
        }

        if ($checksum !== '' && !$this->golomtBank->verifyCallbackChecksum(
            $checksum,
            $transactionId,
            $errorCode,
            $amount !== '' ? $amount : (string) $payment->amount,
            $token
        )) {
            Log::error('Callback: Invalid checksum', [
                'invoice' => $invoiceNo,
                'transactionId' => $transactionId,
            ]);
            return response('Invalid checksum', 400);
        }

        $statusResult = $this->golomtBank->checkPayment($transactionId);

        if ($statusResult['is_paid']) {
            $payment->update([
                'status' => 'PAID',
                'bank_response' => json_encode($statusResult['response_body'] ?? []),
            ]);

            try {
                Mail::to($payment->email)->queue(new PaymentSuccessMail($payment));
            } catch (\Exception $e) {
                Log::error('Callback: Failed to send payment email', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        } elseif ($statusResult['is_failed']) {
            $payment->update([
                'status' => 'FAILED',
                'bank_response' => json_encode($statusResult['response_body'] ?? []),
            ]);
        }

        return response('OK', 200);
    }

    public function return(Request $request)
    {
        $invoiceNo = $request->input('invoice');
        $transactionId = $request->input('transactionId');

        $payment = Payment::where('invoice_no', $invoiceNo)->first();

        if (!$payment) {
            return redirect()->route('payment.form')
                ->with('error', 'Payment not found');
        }

        if ($payment->status === 'PAID') {
            return redirect()->route('payment.success', $payment);
        }

        if ($payment->status === 'FAILED') {
            return redirect()->route('payment.failed')
                ->with('error', 'Payment was declined by the bank. Please try again.');
        }

        $statusResult = $this->golomtBank->checkPayment($transactionId);

        if ($statusResult['is_paid']) {
            $payment->update([
                'status' => 'PAID',
                'bank_response' => json_encode($statusResult['response_body'] ?? []),
            ]);

            try {
                Mail::to($payment->email)->queue(new PaymentSuccessMail($payment));
            } catch (\Exception $e) {
                Log::error('Return: Failed to send payment email', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ]);
            }

            return redirect()->route('payment.success', $payment);
        }

        if ($statusResult['is_failed']) {
            $payment->update([
                'status' => 'FAILED',
                'bank_response' => json_encode($statusResult['response_body'] ?? []),
            ]);

            return redirect()->route('payment.failed')
                ->with('error', 'Payment was declined by the bank. Please try again.');
        }

        return redirect()->route('payment.form')
            ->with('error', 'Payment was not completed. Please try again.');
    }

    public function success(Payment $payment)
    {
        return view('payment.success', compact('payment'));
    }

    public function failed()
    {
        return view('payment.failed');
    }
}

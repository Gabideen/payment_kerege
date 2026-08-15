<?php

namespace App\Http\Controllers;

use App\Mail\PaymentSuccessMail;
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

    public function showForm($id = null)
    {
        $countries = \App\Models\Country::whereNull('parent_id')->orderBy('name')->get();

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

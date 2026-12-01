<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - Kerege Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-lg mx-auto p-8">
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="mb-6 flex justify-center">
                <img src="{{ config('app.logo', asset('images/logo.png')) }}" alt="Kerege Travel" class="h-10 w-auto object-contain">
            </div>
            <div class="text-green-500 text-6xl mb-4">&#10003;</div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful!</h1>
            <p class="text-gray-600 mb-6">Thank you for your payment. Your transaction has been completed.</p>

            <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
                <h3 class="font-semibold mb-2">Payment Details</h3>
                <p class="text-sm text-gray-600">Invoice: <strong>{{ $payment->invoice_no }}</strong></p>
                <p class="text-sm text-gray-600">Amount: <strong>${{ number_format($payment->amount, 2) }}</strong></p>
                <p class="text-sm text-gray-600">Status: <span class="text-green-600 font-semibold">{{ $payment->status }}</span></p>
                <p class="text-sm text-gray-600">Name: <strong>{{ $payment->first_name }} {{ $payment->last_name }}</strong></p>
                <p class="text-sm text-gray-600">Email: <strong>{{ $payment->email }}</strong></p>
            </div>

            <a href="{{ route('payment.form') }}"
               class="inline-block bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-blue-700 transition">
                Make Another Payment
            </a>
        </div>
    </div>
</body>
</html>
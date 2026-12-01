<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - Kerege Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-lg mx-auto p-8">
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="mb-6 flex justify-center">
                <img src="{{ config('app.logo', asset('images/logo.png')) }}" alt="Kerege Travel" class="h-10 w-auto object-contain">
            </div>
            <div class="text-red-500 text-6xl mb-4">&#10007;</div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Failed</h1>
            <p class="text-gray-600 mb-6">We're sorry, but your payment could not be processed. This may be due to insufficient funds, an expired card, or a bank decline.</p>

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
                <h3 class="font-semibold mb-2">What you can do</h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li>&#8226; Check your card details and try again</li>
                    <li>&#8226; Contact your bank to approve the transaction</li>
                    <li>&#8226; Try a different payment method</li>
                    <li>&#8226; Contact us for assistance</li>
                </ul>
            </div>

            <a href="{{ route('payment.form') }}"
               class="inline-block bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-blue-700 transition">
                Try Again
            </a>
        </div>
    </div>
</body>
</html>

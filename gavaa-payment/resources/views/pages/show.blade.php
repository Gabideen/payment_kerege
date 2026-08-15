<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }} - Kerege Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $page->title }}</h1>
            <div class="prose max-w-none">
                {!! $page->content !!}
            </div>
            <div class="mt-8 border-t pt-4">
                <a href="{{ route('payment.form') }}" class="text-blue-600 hover:underline">&larr; Back to Payment</a>
            </div>
        </div>
    </div>
</body>
</html>
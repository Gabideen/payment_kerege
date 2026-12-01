<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} - Kerege Travel Payment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    {{-- Top Header Banner --}}
    <header class="bg-gradient-to-r from-teal-700 via-teal-600 to-cyan-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <a href="{{ $product->tour_url ?? '/' }}" class="flex items-center space-x-3 bg-white/95 hover:bg-white px-3.5 py-1.5 rounded-xl shadow-xs transition">
                        <img src="{{ config('app.logo', asset('images/logo.png')) }}" alt="Kerege Travel" class="h-8 md:h-9 w-auto object-contain">
                    </a>
                </div>

                <div class="flex items-center space-x-6 text-sm text-teal-50">
                    <a href="https://wa.me/97688875500" target="_blank" class="flex items-center space-x-1.5 hover:text-white transition">
                        <svg class="w-4 h-4 text-emerald-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                        </svg>
                        <span>WhatsApp: +976 88875500</span>
                    </a>
                    <a href="mailto:info@travel-to-mongolia.com" class="hidden sm:flex items-center space-x-1.5 hover:text-white transition">
                        <svg class="w-4 h-4 text-cyan-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>info@travel-to-mongolia.com</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Sub-header / Title Banner --}}
    <div class="bg-teal-800 text-white border-b border-teal-700/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <svg class="w-5 h-5 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h1 class="text-lg font-bold tracking-tight">Book Your Tour</h1>
                <span class="text-teal-300 hidden md:inline">|</span>
                <span class="text-xs md:text-sm text-teal-200 hidden md:inline">Plan your adventure in Mongolia with Kerege Travel</span>
            </div>
            @if(!empty($product->tour_url))
                <a href="{{ $product->tour_url }}" target="_blank"
                   class="inline-flex items-center text-xs font-semibold bg-teal-700 hover:bg-teal-600 text-white px-3 py-1.5 rounded-md transition space-x-1.5 shadow-sm">
                    <span>View Tour Website</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>

    {{-- Main Content Container --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Alerts --}}
        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex">
                    <svg class="h-5 w-5 text-red-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-medium text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex">
                    <svg class="h-5 w-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-medium text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- SIDEBAR: Product / Tour Details Card --}}
            <aside class="lg:col-span-5 order-2 lg:order-1 space-y-6 lg:sticky lg:top-6">
                <div class="bg-white rounded-2xl shadow-md border border-slate-200/80 overflow-hidden">

                    {{-- Tour Image Banner --}}
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        @if($product->image)
                            <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}"
                                 alt="{{ $product->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            {{-- High Quality Fallback Scenic Tour Photo --}}
                            <img src="https://images.unsplash.com/photo-1548263594-a71ea65a8598?auto=format&fit=crop&w=1200&q=80"
                                 alt="{{ $product->title }}"
                                 class="w-full h-full object-cover opacity-90">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                        {{-- Floating Badges --}}
                        <div class="absolute bottom-3 left-3 right-3 flex flex-wrap items-center gap-2">
                            @if(!empty($product->tour_code))
                                <span class="bg-black/60 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded-md border border-white/20">
                                    TOUR ID: {{ $product->tour_code }}
                                </span>
                            @endif
                            @if(!empty($product->tour_type))
                                <span class="bg-teal-600/90 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded-md flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ $product->tour_type }}</span>
                                </span>
                            @endif
                            @if(!empty($product->duration))
                                <span class="bg-cyan-600/90 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded-md flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $product->duration }}</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        {{-- Title & Description --}}
                        <div>
                            <h2 class="text-2xl font-extrabold text-slate-900 leading-tight">{{ $product->title }}</h2>
                            @if($product->description)
                                <p class="text-slate-600 text-sm mt-2 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                            @endif
                        </div>

                        {{-- Tour Highlights --}}
                        @if(!empty($product->highlights) && is_array($product->highlights))
                            <div class="border-t border-slate-100 pt-5">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-teal-700 flex items-center mb-3">
                                    <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    Tour Highlights
                                </h3>
                                <ul class="space-y-2">
                                    @foreach($product->highlights as $highlight)
                                        <li class="flex items-start text-xs sm:text-sm text-slate-700">
                                            <span class="text-teal-600 mr-2 flex-shrink-0 mt-0.5">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            </span>
                                            <span>{{ $highlight }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Route / Directions --}}
                        @if(!empty($product->route) && is_array($product->route))
                            <div class="border-t border-slate-100 pt-5">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-teal-700 flex items-center mb-3">
                                    <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                    Route / Directions
                                </h3>
                                <div class="flex flex-wrap items-center gap-1.5 text-xs text-slate-700 font-medium bg-slate-50 p-3 rounded-xl border border-slate-100">
                                    @foreach($product->route as $index => $stop)
                                        <span class="inline-flex items-center px-2 py-1 rounded bg-white shadow-xs text-slate-800 border border-slate-200/80">
                                            <svg class="w-3 h-3 text-teal-600 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $stop }}
                                        </span>
                                        @if(!$loop->last)
                                            <svg class="w-3.5 h-3.5 text-teal-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Tour Price (Per Person) & Booking Summary --}}
                        <div class="border-t border-slate-100 pt-5 space-y-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-teal-700 flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Tour Price & Summary
                            </h3>

                            <div class="bg-gradient-to-br from-teal-50 to-cyan-50 border border-teal-200/80 rounded-xl p-4 space-y-2.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-600">Tour Type:</span>
                                    <span class="font-bold text-teal-900 bg-white px-2.5 py-0.5 rounded border border-teal-200">{{ $product->tour_type ?? 'Joining Tour' }}</span>
                                </div>

                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-600">Travelers (Group Size):</span>
                                    <span class="font-extrabold text-slate-900">{{ $product->selected_pax ?? 1 }} {{ \Illuminate\Support\Str::plural('Traveler', $product->selected_pax ?? 1) }}</span>
                                </div>

                                <div class="flex items-center justify-between text-xs border-t border-teal-100 pt-2">
                                    <span class="text-slate-600">Tour Price (Per Person):</span>
                                    <span class="text-base font-extrabold text-teal-700">${{ number_format($product->price_per_person ?? $product->amount, 2) }}</span>
                                </div>

                                @if($product->total_price)
                                    <div class="flex items-center justify-between text-xs border-t border-teal-100 pt-2">
                                        <span class="text-slate-700 font-semibold">Total Price ({{ $product->selected_pax ?? 1 }} Travelers):</span>
                                        <span class="text-lg font-black text-slate-900">US$ {{ number_format($product->total_price, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            @if(!empty($product->price_note))
                                <p class="text-[11px] text-slate-500 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $product->price_note }}
                                </p>
                            @endif
                        </div>

                        {{-- Deposit Info Box --}}
                        @if(!empty($product->deposit_amount) && $product->deposit_amount > 0)
                            <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/80 rounded-xl p-4 flex items-start space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <div class="text-xs">
                                    <p class="font-bold text-amber-900 text-sm">
                                        Reserve Deposit: <span class="text-amber-800 font-extrabold">US$ {{ number_format($product->deposit_amount, 2) }}</span>
                                    </p>
                                    <p class="text-amber-800/90 mt-1">
                                        A deposit is required to confirm your booking. The remaining balance can be paid later as per our terms.
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- Travel Dates / Group Size Info --}}
                        @if($product->start_date && $product->end_date)
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center justify-between text-xs text-slate-700">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="font-semibold">Travel Dates:</span>
                                </div>
                                <span class="font-bold text-slate-900">
                                    {{ \Carbon\Carbon::parse($product->start_date)->format('M d, Y') }} – {{ \Carbon\Carbon::parse($product->end_date)->format('M d, Y') }}
                                </span>
                            </div>
                        @endif

                    </div>
                </div>

                {{-- Help & Contact Box --}}
                <div class="bg-teal-50/70 border border-teal-100 rounded-2xl p-5 text-xs text-slate-600 space-y-2.5">
                    <h4 class="font-bold text-teal-900 uppercase tracking-wider text-[11px]">Need assistance with booking?</h4>
                    <p class="leading-relaxed">Contact our travel specialists directly for custom itineraries, dates, or payment inquiries.</p>
                    <div class="pt-2 flex flex-col sm:flex-row gap-2">
                        <a href="https://wa.me/97688875500" target="_blank"
                           class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-semibold transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                            <span>WhatsApp Us</span>
                        </a>
                        <a href="mailto:info@travel-to-mongolia.com"
                           class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 bg-white border border-teal-200 text-teal-800 hover:bg-teal-50 rounded-lg font-semibold transition">
                            <span>Email Inquiry</span>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- MAIN COLUMN: Payment & Customer Details Form --}}
            <section class="lg:col-span-7 order-1 lg:order-2">
                <div class="bg-white rounded-2xl shadow-md border border-slate-200/80 p-6 sm:p-8">

                    <div class="border-b border-slate-100 pb-5 mb-6">
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Booking & Payment Details</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Please fill in your details to secure your reservation with Golomt Bank card payment.</p>
                    </div>

                    <form id="payment-form" method="POST" action="{{ route('payment.process') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- Payment Selection: Deposit vs Full Amount & Pax --}}
                        <div class="bg-teal-50/60 border border-teal-100 rounded-xl p-4 sm:p-5 space-y-4">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-teal-900 flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Choose Payment Option
                            </h3>

                            @php
                                $deposit = $product->deposit_amount ?? 0;
                                $fullAmount = $product->total_price ?? $product->amount;
                            @endphp

                            @if($product->selected_pax && $product->price_per_person)
                                <div class="bg-teal-50 border border-teal-200 rounded-xl p-3.5 flex items-center justify-between text-xs">
                                    <div class="space-y-0.5">
                                        <div class="flex items-center space-x-1.5">
                                            <span class="bg-teal-700 text-white text-[10px] font-bold px-2 py-0.5 rounded">{{ $product->tour_type }}</span>
                                            <span class="font-extrabold text-slate-900">{{ $product->selected_pax }} Travelers</span>
                                        </div>
                                        <p class="text-slate-600">Rate: <strong class="text-teal-800">${{ number_format($product->price_per_person, 2) }}</strong> per person</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] uppercase font-bold text-slate-500 block">Total Price</span>
                                        <span class="text-base font-black text-teal-700">${{ number_format($fullAmount, 2) }}</span>
                                    </div>
                                </div>
                            @endif

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @if($deposit > 0)
                                    <label class="relative flex flex-col p-4 bg-white rounded-xl border-2 cursor-pointer transition border-teal-600 shadow-xs has-checked:border-teal-600 has-checked:bg-teal-50/50" id="label-pay-deposit">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold uppercase tracking-wider text-teal-800">Reserve Deposit</span>
                                            <input type="radio" name="payment_choice" value="deposit" checked class="h-4 w-4 text-teal-600 focus:ring-teal-500">
                                        </div>
                                        <p class="text-2xl font-black text-slate-900 mt-2">${{ number_format($deposit, 2) }}</p>
                                        <p class="text-[11px] text-slate-500 mt-1">Pay deposit now, pay remaining balance later.</p>
                                    </label>
                                @endif

                                <label class="relative flex flex-col p-4 bg-white rounded-xl border-2 cursor-pointer transition {{ $deposit <= 0 ? 'border-teal-600' : 'border-slate-200 hover:border-teal-300' }}" id="label-pay-full">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold uppercase tracking-wider text-teal-800">{{ $deposit > 0 ? 'Pay Full Amount' : 'Tour Total' }}</span>
                                        <input type="radio" name="payment_choice" value="custom" {{ $deposit <= 0 ? 'checked' : '' }} class="h-4 w-4 text-teal-600 focus:ring-teal-500">
                                    </div>
                                    <p class="text-2xl font-black text-slate-900 mt-2" id="full-amount-preview">${{ number_format($fullAmount, 2) }}</p>
                                    <p class="text-[11px] text-slate-500 mt-1">Pay entire tour package.</p>
                                </label>
                            </div>

                            {{-- Input for Actual Amount Sent to Gateway --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Payment Amount (USD) *
                                </label>
                                <div class="relative rounded-lg shadow-xs">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold">
                                        $
                                    </div>
                                    <input type="number" name="amount" id="amount" step="0.01" min="1" required
                                           value="{{ old('amount', ($deposit > 0 ? $deposit : $fullAmount)) }}"
                                           class="w-full pl-8 pr-12 py-2.5 border border-slate-300 rounded-lg text-lg font-bold text-slate-900 focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                                        USD
                                    </div>
                                </div>
                                @error('amount') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- Customer Information --}}
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-teal-800 border-b border-slate-100 pb-2 mb-4 flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Contact Information
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">First Name *</label>
                                    <input type="text" name="first_name" value="{{ old('first_name', session('prefilled_booking.first_name')) }}" required
                                           placeholder="e.g. John"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    @error('first_name') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Last Name *</label>
                                    <input type="text" name="last_name" value="{{ old('last_name', session('prefilled_booking.last_name')) }}" required
                                           placeholder="e.g. Doe"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    @error('last_name') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Address *</label>
                                    <input type="email" name="email" value="{{ old('email', session('prefilled_booking.email')) }}" required
                                           placeholder="john.doe@example.com"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    @error('email') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone / WhatsApp *</label>
                                    <input type="text" name="phone" value="{{ old('phone', session('prefilled_booking.phone')) }}" required
                                           placeholder="+1 234 567 8900"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    @error('phone') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Company Name (Optional)</label>
                                    <input type="text" name="company_name" value="{{ old('company_name') }}"
                                           placeholder="Company or organization"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                </div>
                            </div>
                        </div>

                        {{-- Billing Address --}}
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-teal-800 border-b border-slate-100 pb-2 mb-4 flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Billing Address / Nationality
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Country / Nationality *</label>
                                    <select name="country_id" required
                                            class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                        <option value="">Select country</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country->id }}" {{ (old('country_id') ?? session('prefilled_booking.country_id')) == $country->id ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country_id') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Street Address *</label>
                                    <input type="text" name="street_address" value="{{ old('street_address') }}" required
                                           placeholder="House number and street name"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    @error('street_address') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Town / City *</label>
                                    <input type="text" name="town_city" value="{{ old('town_city') }}" required
                                           placeholder="City"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    @error('town_city') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">State / Province</label>
                                    <input type="text" name="state" value="{{ old('state') }}"
                                           placeholder="State or Region"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">ZIP / Postal Code *</label>
                                    <input type="text" name="zipcode" value="{{ old('zipcode') }}" required
                                           placeholder="Postal code"
                                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                                    @error('zipcode') <span class="text-red-500 text-xs mt-0.5 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Order Note / Special Requests --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Message / Special Request</label>
                            <textarea name="order_note" rows="3"
                                      placeholder="Tell us about your interests, dietary preferences, or any special requests..."
                                      class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">{{ old('order_note', session('prefilled_booking.order_note')) }}</textarea>
                        </div>

                        {{-- Terms Agreement --}}
                        <div class="border-t border-slate-100 pt-4">
                            <label class="flex items-start space-x-2.5 cursor-pointer">
                                <input type="checkbox" name="terms" required checked
                                       class="mt-1 h-4 w-4 text-teal-600 rounded border-slate-300 focus:ring-teal-500">
                                <span class="text-xs text-slate-600">
                                    I agree to the
                                    <a href="{{ route('page.show', 'terms-and-conditions') }}" target="_blank" class="text-teal-700 font-bold hover:underline">Terms and Conditions</a>
                                    and
                                    <a href="{{ route('page.show', 'privacy-policy') }}" target="_blank" class="text-teal-700 font-bold hover:underline">Privacy Policy</a>. *
                                </span>
                            </label>
                        </div>

                        {{-- Summary & Pay Action --}}
                        <div class="border-t border-slate-200/80 pt-6">
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                                <div>
                                    <span class="text-xs uppercase font-bold tracking-wider text-slate-500 block">Total Due Now:</span>
                                    <span id="total-display" class="text-3xl font-black text-teal-700">
                                        ${{ number_format($deposit > 0 ? $deposit : $product->amount, 2) }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-400">USD</span>
                                </div>

                                <button type="submit"
                                        class="inline-flex items-center justify-center space-x-2 bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-700 hover:to-cyan-700 text-white font-extrabold text-base py-3.5 px-8 rounded-xl shadow-md hover:shadow-lg transition transform active:scale-98">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <span>Pay with Golomt Bank</span>
                                </button>
                            </div>

                            <div class="flex items-center justify-center space-x-2 text-[11px] text-slate-500">
                                <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>256-bit SSL Encrypted • Powered by Golomt Bank Secure Gateway</span>
                            </div>
                        </div>

                    </form>
                </div>
            </section>

        </div>
    </main>

    <footer class="bg-slate-900 text-slate-400 text-xs py-8 mt-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
            <div class="inline-block bg-white/90 p-2 rounded-xl mb-1">
                <img src="{{ config('app.logo', asset('images/logo.png')) }}" alt="Kerege Travel" class="h-7 w-auto object-contain mx-auto">
            </div>
            <p class="text-slate-300 font-semibold">© {{ date('Y') }} Kerege Travel LLC. All rights reserved.</p>
            <p>Ulaanbaatar, Mongolia • WhatsApp: +976 88875500 • info@travel-to-mongolia.com</p>
            <div class="flex items-center justify-center space-x-4 text-slate-500 pt-1">
                <a href="{{ route('page.show', 'terms-and-conditions') }}" class="hover:text-teal-400 transition">Terms & Conditions</a>
                <span>•</span>
                <a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-teal-400 transition">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const amountInput = document.getElementById('amount');
            const totalDisplay = document.getElementById('total-display');
            const depositAmount = {{ (float) ($product->deposit_amount ?? 0) }};
            const fullAmount = {{ (float) ($product->total_price ?? $product->amount) }};
            const radioChoices = document.querySelectorAll('input[name="payment_choice"]');

            function updateTotal() {
                const val = parseFloat(amountInput.value) || 0;
                totalDisplay.textContent = '$' + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            amountInput.addEventListener('input', updateTotal);

            // Handle Deposit vs Full Amount choice
            radioChoices.forEach(radio => {
                radio.addEventListener('change', function() {
                    const labelDeposit = document.getElementById('label-pay-deposit');
                    const labelFull = document.getElementById('label-pay-full');

                    if (this.value === 'deposit' && depositAmount > 0) {
                        amountInput.value = depositAmount.toFixed(2);
                        if (labelDeposit) {
                            labelDeposit.classList.add('border-teal-600', 'bg-teal-50/50');
                            labelDeposit.classList.remove('border-slate-200');
                        }
                        if (labelFull) {
                            labelFull.classList.remove('border-teal-600', 'bg-teal-50/50');
                            labelFull.classList.add('border-slate-200');
                        }
                    } else {
                        amountInput.value = fullAmount.toFixed(2);
                        if (labelFull) {
                            labelFull.classList.add('border-teal-600', 'bg-teal-50/50');
                            labelFull.classList.remove('border-slate-200');
                        }
                        if (labelDeposit) {
                            labelDeposit.classList.remove('border-teal-600', 'bg-teal-50/50');
                            labelDeposit.classList.add('border-slate-200');
                        }
                    }
                    updateTotal();
                });
            });

            updateTotal();
        });
    </script>
</body>
</html>
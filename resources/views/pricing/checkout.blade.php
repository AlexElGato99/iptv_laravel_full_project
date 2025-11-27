@extends('layouts.app')
@section('content')
    <style>
        :root {
            --theme-color: {{ config('settings.theme_color', '#3b82f6') }};
            --theme-color-hover: {{ config('settings.theme_color_hover', '#2563eb') }};
            --theme-color-rgb: {{ config('settings.theme_color_rgb', '59, 130, 246') }};
        }
    </style>
    <div class="bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 py-16 min-h-screen">
        <div class="container mx-auto px-4 max-w-6xl">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
                    {{__('Complete Your Order')}}
                </h1>
                <p class="text-xl text-gray-400">
                    {{__('Secure payment powered by industry-leading providers')}}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2">
                    <form method="POST" action="{{ route('pricing.checkout.process', $plan->id) }}" enctype="multipart/form-data"
                          class="bg-gray-800/50 backdrop-blur-sm rounded-3xl border-2 border-gray-700 p-8">
                        @csrf
                        <input type="hidden" name="gateway" value="{{ $gateway }}">

                        <!-- Payment Method Badge -->
                        <div class="mb-8 flex items-center justify-between pb-6 border-b border-gray-700">
                            <h2 class="text-2xl font-bold text-white">{{__('Payment Details')}}</h2>
                            <div class="flex items-center space-x-3 px-5 py-3 rounded-xl shadow-lg" style="background: linear-gradient(135deg, var(--theme-color), var(--theme-color-hover));">
                                @if($gateway === 'stripe')
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.409 0-.831.683-1.305 1.901-1.305 2.227 0 4.515.858 6.09 1.631l.89-5.494C18.252.975 15.697 0 12.165 0 9.667 0 7.589.654 6.104 1.872 4.56 3.147 3.757 4.992 3.757 7.218c0 4.039 2.467 5.76 6.476 7.219 2.585.92 3.445 1.574 3.445 2.583 0 .98-.84 1.545-2.354 1.545-1.875 0-4.965-.921-6.99-2.109l-.9 5.555C5.175 22.99 8.385 24 11.714 24c2.641 0 4.843-.624 6.328-1.813 1.664-1.305 2.525-3.236 2.525-5.732 0-4.128-2.524-5.851-6.594-7.305h.003z"/>
                                    </svg>
                                    <span class="font-bold text-white text-lg">Stripe</span>
                                @elseif($gateway === 'paypal')
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106zm14.146-14.42a3.35 3.35 0 0 0-.607-.541c-.013.076-.026.175-.041.254-.93 4.778-4.005 7.201-9.138 7.201h-2.19a.563.563 0 0 0-.556.479l-1.187 7.527h-.506l-.24 1.516a.56.56 0 0 0 .554.647h3.882c.46 0 .85-.334.922-.788.06-.26.76-4.852.816-5.09a.932.932 0 0 1 .923-.788h.58c3.76 0 6.705-1.528 7.565-5.946.36-1.847.174-3.388-.777-4.471z"/>
                                    </svg>
                                    <span class="font-bold text-white text-lg">PayPal</span>
                                @elseif($gateway === 'transfer')
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M21 18v1c0 1.1-.9 2-2 2H5c-1.11 0-2-.9-2-2V5c0-1.1.89-2 2-2h14c1.1 0 2 .9 2 2v1h-9c-1.11 0-2 .9-2 2v8c0 1.1.89 2 2 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                                    </svg>
                                    <span class="font-bold text-white text-lg">Bank Transfer</span>
                                @endif
                            </div>
                        </div>

                        <!-- Customer Information -->
                        <div class="space-y-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                                    {{__('Full Name')}} <span class="text-red-400">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors"
                                       placeholder="{{__('Enter your full name')}}">
                                @error('name')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                                    {{__('Email Address')}} <span class="text-red-400">*</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors"
                                       placeholder="{{__('your@email.com')}}">
                                @error('email')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">
                                        {{__('Phone Number')}}
                                    </label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                           class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors"
                                           placeholder="{{__('Optional')}}">
                                </div>

                                <div>
                                    <label for="country" class="block text-sm font-medium text-gray-300 mb-2">
                                        {{__('Country')}}
                                    </label>
                                    <input type="text" id="country" name="country" value="{{ old('country') }}"
                                           class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors"
                                           placeholder="{{__('Optional')}}">
                                </div>
                            </div>

                            @if($gateway === 'transfer')
                                <!-- Bank Transfer Instructions -->
                                <div class="mt-8 p-6 bg-gray-900/70 border-2 border-gray-700 rounded-xl">
                                    <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" style="color: var(--theme-color);" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        {{__('Bank Transfer Instructions')}}
                                    </h3>
                                    <div class="space-y-3 text-gray-300 text-sm">
                                        <p>{{__('Please transfer the exact amount to the following bank account:')}}</p>
                                        <div class="bg-gray-800 p-4 rounded-lg space-y-2 font-mono text-xs">
                                            <div class="flex justify-between">
                                                <span class="text-gray-400">{{__('Bank Name:')}} </span>
                                                <span class="text-white font-semibold">{{ config('settings.bank_name', 'Your Bank Name') }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-400">{{__('Account Name:')}}</span>
                                                <span class="text-white font-semibold">{{ config('settings.bank_account_name', 'Your Account Name') }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-400">{{__('Account Number:')}}</span>
                                                <span class="text-white font-semibold">{{ config('settings.bank_account_number', 'XXXX-XXXX-XXXX') }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-400">{{__('IBAN:')}}</span>
                                                <span class="text-white font-semibold">{{ config('settings.bank_iban', 'IBAN NUMBER') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Upload Proof -->
                                <div class="mt-5">
                                    <label for="transfer_proof" class="block text-sm font-medium text-gray-300 mb-2">
                                        {{__('Upload Transfer Proof')}} <span class="text-red-400">*</span>
                                    </label>
                                    <input type="file" id="transfer_proof" name="transfer_proof" accept="image/*,.pdf" required
                                           class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors">
                                    <p class="mt-2 text-xs text-gray-400">{{__('Accepted formats: JPG, PNG, PDF (Max 5MB)')}}</p>
                                    @error('transfer_proof')
                                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-8">
                            <button type="submit"
                                    class="w-full py-4 px-6 rounded-xl font-bold text-lg text-white transition-all duration-500 transform hover:scale-105 shadow-2xl"
                                    style="background-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6);"
                                    onmouseover="this.style.backgroundColor='var(--theme-color-hover)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.8)';"
                                    onmouseout="this.style.backgroundColor='var(--theme-color)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6)';">
                                @if($gateway === 'transfer')
                                    <svg class="w-6 h-6 inline mr-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{__('Submit Transfer Proof')}}
                                @else
                                    <svg class="w-6 h-6 inline mr-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    {{__('Proceed to Secure Payment')}}
                                @endif
                            </button>
                        </div>

                        <!-- Security Badge -->
                        <div class="mt-6 flex items-center justify-center text-gray-400 text-sm">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                            {{__('Your payment information is secure and encrypted')}}
                        </div>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-800/50 backdrop-blur-sm rounded-3xl border-2 border-gray-700 p-8 sticky top-8">
                        <h3 class="text-2xl font-bold text-white mb-6">{{__('Order Summary')}}</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-300">
                                <span>{{__('Plan')}}</span>
                                <span class="font-semibold text-white">{{ $plan->name }}</span>
                            </div>
                            <div class="flex justify-between text-gray-300">
                                <span>{{__('Duration')}}</span>
                                <span class="font-semibold text-white">{{ $plan->duration_months }} {{ $plan->duration_months == 1 ? __('Month') : __('Months') }}</span>
                            </div>
                            @if($plan->discount_percentage)
                            <div class="flex justify-between text-emerald-400">
                                <span>{{__('Discount')}}</span>
                                <span class="font-semibold">{{ $plan->discount_percentage }}% {{__('OFF')}}</span>
                            </div>
                            @endif
                        </div>

                        <div class="border-t border-gray-700 pt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-white">{{__('Total')}}</span>
                                <span class="text-3xl font-extrabold" style="color: var(--theme-color);">{{ $plan->currency }}{{ number_format($plan->price, 2) }}</span>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="space-y-3 mb-6">
                            <p class="text-sm font-medium text-gray-400 mb-3">{{__('Included Features:')}}</p>
                            @foreach($plan->features as $feature)
                                <div class="flex items-start text-gray-300 text-sm">
                                    <svg class="w-5 h-5 text-emerald-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>{{ $feature->feature_text }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Trust Badges -->
                        <div class="border-t border-gray-700 pt-6">
                            <div class="flex items-center justify-center space-x-4 text-gray-500 text-xs">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                    </svg>
                                    {{__('Secure')}}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    {{__('Verified')}}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                    </svg>
                                    {{__('Support')}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

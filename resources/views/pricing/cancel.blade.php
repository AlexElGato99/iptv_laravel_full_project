@extends('layouts.app')
@section('content')
    <style>
        :root {
            --theme-color: {{ config('settings.theme_color', '#3b82f6') }};
            --theme-color-hover: {{ config('settings.theme_color_hover', '#2563eb') }};
            --theme-color-rgb: {{ config('settings.theme_color_rgb', '59, 130, 246') }};
        }
    </style>
    <div class="bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 py-16 min-h-screen flex items-center">
        <div class="container mx-auto px-4 max-w-2xl">
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-3xl border-2 border-gray-700 p-12 text-center">
                <!-- Cancel Icon -->
                <div class="mb-8">
                    <div class="w-24 h-24 mx-auto rounded-full bg-red-500/10 flex items-center justify-center">
                        <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                </div>

                <h1 class="text-4xl font-extrabold text-white mb-4">
                    {{__('Payment Cancelled')}}
                </h1>
                
                <p class="text-xl text-gray-300 mb-8">
                    {{__('Your payment was cancelled. No charges were made.')}}
                </p>

                <!-- Info Box -->
                <div class="bg-gray-900/50 rounded-2xl p-6 mb-8">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-left">
                            <p class="text-white font-semibold mb-2">{{__('What happened?')}}</p>
                            <p class="text-gray-400 text-sm">{{__('You cancelled the payment process. Your card was not charged, and no transaction was completed.')}}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('pricing') }}"
                       class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-bold text-lg text-white transition-all duration-500 transform hover:scale-105 shadow-2xl"
                       style="background-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6);"
                       onmouseover="this.style.backgroundColor='var(--theme-color-hover)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.8)';"
                       onmouseout="this.style.backgroundColor='var(--theme-color)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6)';">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        {{__('Try Again')}}
                    </a>
                    
                    <a href="{{ route('index') }}"
                       class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-bold text-lg bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        {{__('Go to Homepage')}}
                    </a>
                </div>

                <!-- Support Info -->
                @if(config('settings.whatsapp_number'))
                <div class="mt-8 pt-8 border-t border-gray-700">
                    <p class="text-gray-400 text-sm mb-3">{{__('Need help choosing a plan?')}}</p>
                    <a href="https://wa.me/{{ config('settings.whatsapp_number') }}" target="_blank"
                       class="inline-flex items-center text-green-400 hover:text-green-300 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/>
                        </svg>
                        {{__('Contact Support')}}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection
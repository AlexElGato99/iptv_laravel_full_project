@extends('layouts.app')
@section('content')
    <div class="bg-gray-950 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                    {{__('Choose Your Perfect Plan')}}
                </h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    {{__('Flexible pricing for every need. Cancel anytime with full money-back guarantee.')}}
                </p>
            </div>

            @if($pricingTabs->count() > 0)
                <!-- Device Tabs -->
                <div class="mb-16" x-data="{ activeTab: '{{ $pricingTabs->first()->slug }}' }">
                    <div class="flex flex-wrap justify-center gap-4 mb-12">
                        @foreach($pricingTabs as $tab)
                            <button @click="activeTab = '{{ $tab->slug }}'"
                                    :class="activeTab === '{{ $tab->slug }}' ? 'text-white shadow-2xl scale-105' : 'bg-gray-800/50 backdrop-blur-sm text-gray-300 hover:bg-gray-800 hover:text-white border-gray-700'"
                                    :style="activeTab === '{{ $tab->slug }}' ? 'background-color: var(--theme-color); border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.5);' : ''"
                                    class="group px-8 py-5 rounded-2xl font-bold text-lg transition-all duration-300 transform hover:scale-105 border-2">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L7.586 10 5.293 7.707a1 1 0 010-1.414zM11 12a1 1 0 100 2h3a1 1 0 100-2h-3z"/>
                                    </svg>
                                    <span>{{ $tab->name }}</span>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <!-- Plans for each tab -->
                    @foreach($pricingTabs as $tab)
                        <div x-show="activeTab === '{{ $tab->slug }}'"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 transform translate-y-4"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             class="max-w-7xl mx-auto">
                            
                            @if($tab->activePlans->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                                    @foreach($tab->activePlans as $plan)
                                        <div class="relative group">
                                            <!-- Glow Effect -->
                                            <div class="absolute -inset-1 bg-gradient-to-r {{ $plan->popular_badge ? 'from-gray-700 to-gray-800' : 'from-gray-700 to-gray-800' }} rounded-[2rem] blur-xl opacity-30 group-hover:opacity-75 transition-all duration-500" @if($plan->popular_badge) style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));" @endif></div>
                                            
                                            <div class="relative bg-gradient-to-br from-gray-800 via-gray-900 to-gray-800 rounded-[2rem] p-8 border-2 {{ $plan->popular_badge ? 'transform scale-105' : 'border-gray-700/50' }} hover:shadow-2xl hover:scale-105 transition-all duration-500 h-full flex flex-col backdrop-blur-sm" @if($plan->popular_badge) style="border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.2);" @endif onmouseover="this.style.borderColor='var(--theme-color)'; this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.3)';" onmouseout="this.style.borderColor='{{ $plan->popular_badge ? 'var(--theme-color)' : '' }}'; this.style.boxShadow='{{ $plan->popular_badge ? '0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.2)' : '' }}';">
                                                
                                                <!-- Popular Badge -->
                                                @if($plan->popular_badge)
                                                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 z-10">
                                                        <span class="inline-flex items-center text-white px-5 py-2 rounded-full text-sm font-bold uppercase shadow-xl ring-2 ring-white/20" style="background: linear-gradient(135deg, var(--theme-color), var(--theme-color-hover)); box-shadow: 0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.5);">
                                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                            {{ $plan->popular_badge }}
                                                        </span>
                                                    </div>
                                                @endif

                                                <!-- Plan Header -->
                                                <div class="text-center mb-8 pt-4">
                                                    <h3 class="text-2xl font-bold text-white mb-4">{{ $plan->name }}</h3>
                                                    <div class="mb-3">
                                                        <span class="text-6xl font-extrabold text-theme" style="color: var(--theme-color);">{{ $plan->currency }}{{ number_format($plan->price, 0) }}</span>
                                                        @if(fmod($plan->price, 1) != 0)
                                                            <span class="text-2xl text-theme" style="color: var(--theme-color);">.{{ str_pad(explode('.', number_format($plan->price, 2))[1], 2, '0') }}</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-gray-400 text-lg">
                                                        {{ $plan->duration_months }} {{ $plan->duration_months == 1 ? __('Month') : __('Months') }}
                                                    </p>
                                                    
                                                    @if($plan->discount_percentage)
                                                        <div class="mt-4">
                                                            <span class="inline-flex items-center bg-emerald-500/20 text-emerald-400 text-sm px-4 py-2 rounded-full font-bold border border-emerald-500/30">
                                                                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                                </svg>
                                                                {{__('Save')}} {{ $plan->discount_percentage }}%
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Features -->
                                                <ul class="space-y-4 mb-8 flex-grow">
                                                    @foreach($plan->features as $feature)
                                                        <li class="flex items-start text-gray-300">
                                                            <svg class="w-6 h-6 text-emerald-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span class="leading-relaxed font-medium">{{ $feature->feature_text }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>

                                                <!-- Buy Button -->
                                                <a href="{{ $plan->checkout_url }}" 
                                                   class="block w-full text-center py-4 px-6 rounded-2xl font-bold text-lg transition-all duration-500 transform hover:scale-110 {{ $plan->popular_badge ? 'text-white shadow-2xl' : 'bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-white shadow-xl hover:shadow-2xl' }}" @if($plan->popular_badge) style="background-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.8)';" onmouseout="this.style.backgroundColor='var(--theme-color)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6)';" @else onmouseover="this.style.backgroundColor='var(--theme-color-hover)';" onmouseout="this.style.backgroundColor='';" @endif>
                                                    <svg class="w-6 h-6 inline mr-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                    </svg>
                                                    {{__('Buy Now')}}
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-20">
                                    <div class="bg-gray-800/30 backdrop-blur-sm rounded-[2rem] border-2 border-gray-700 p-12 max-w-md mx-auto">
                                        <svg class="w-20 h-20 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                        </svg>
                                        <p class="text-gray-400 text-lg">{{__('No plans available for this device category.')}}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Trust Badges -->
                <div class="mt-20">
                    <h3 class="text-center text-2xl font-bold text-white mb-10">{{__('Why Choose Us?')}}</h3>
                    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="group bg-gray-800/30 backdrop-blur-sm rounded-2xl p-8 border-2 border-gray-700 transition-all duration-300 text-center" onmouseover="this.style.borderColor='var(--theme-color)';this.querySelector('h4').style.color='var(--theme-color)';" onmouseout="this.style.borderColor='';this.querySelector('h4').style.color='';">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform" style="background-color: rgb(var(--theme-color-rgb) / 0.1);">
                                <svg class="w-8 h-8" fill="none" stroke="var(--icon-color)" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <h4 class="text-white font-bold text-lg mb-2 transition-colors duration-300">{{__('Secure Payment')}}</h4>
                            <p class="text-gray-400 text-sm">{{__('100% secure transactions')}}</p>
                        </div>
                        <div class="group bg-gray-800/30 backdrop-blur-sm rounded-2xl p-8 border-2 border-gray-700 transition-all duration-300 text-center" onmouseover="this.style.borderColor='var(--theme-color)';this.querySelector('h4').style.color='var(--theme-color)';" onmouseout="this.style.borderColor='';this.querySelector('h4').style.color='';">                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform" style="background-color: rgb(var(--theme-color-rgb) / 0.1);">
                                <svg class="w-8 h-8" fill="none" stroke="var(--icon-color)" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <h4 class="text-white font-bold text-lg mb-2 transition-colors duration-300">{{__('Instant Activation')}}</h4>
                            <p class="text-gray-400 text-sm">{{__('Start watching immediately')}}</p>
                        </div>
                        <div class="group bg-gray-800/30 backdrop-blur-sm rounded-2xl p-8 border-2 border-gray-700 transition-all duration-300 text-center" onmouseover="this.style.borderColor='var(--theme-color)';this.querySelector('h4').style.color='var(--theme-color)';" onmouseout="this.style.borderColor='';this.querySelector('h4').style.color='';">                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform" style="background-color: rgb(var(--theme-color-rgb) / 0.1);">
                                <svg class="w-8 h-8" fill="none" stroke="var(--icon-color)" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <h4 class="text-white font-bold text-lg mb-2 transition-colors duration-300">{{__('24/7 Support')}}</h4>
                            <p class="text-gray-400 text-sm">{{__('Always here to help you')}}</p>
                        </div>
                        <div class="group bg-gray-800/30 backdrop-blur-sm rounded-2xl p-8 border-2 border-gray-700 transition-all duration-300 text-center" onmouseover="this.style.borderColor='var(--theme-color)';this.querySelector('h4').style.color='var(--theme-color)';" onmouseout="this.style.borderColor='';this.querySelector('h4').style.color='';">                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform" style="background-color: rgb(var(--theme-color-rgb) / 0.1);">
                                <svg class="w-8 h-8" fill="none" stroke="var(--icon-color)" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </div>
                            <h4 class="text-white font-bold text-lg mb-2 transition-colors duration-300">{{__('Money Back')}}</h4>
                            <p class="text-gray-400 text-sm">{{__('30-day guarantee')}}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-20">
                    <div class="bg-gray-800/30 backdrop-blur-sm rounded-3xl border-2 border-gray-700 p-16 max-w-lg mx-auto">
                        <svg class="w-24 h-24 text-gray-600 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-3xl font-bold text-white mb-4">{{__('Pricing Coming Soon')}}</h3>
                        <p class="text-gray-400 text-lg">{{__('We are preparing our pricing plans. Please check back later.')}}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
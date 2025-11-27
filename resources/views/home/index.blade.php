@extends('layouts.app')
@section('content')
    @push('javascript')
        <script src="{{asset('static/js/swiper.js')}}"></script>
    @endpush
    
    <!-- Hero Section with Slider -->
    <div class="-mt-16 pt-16 relative">
        <div class="swiper swiper-hero">
            <div class="swiper-wrapper">
                @if($heroSlides->count() > 0)
                    @foreach($heroSlides as $slide)
                        <div class="swiper-slide">
                            <div class="w-full h-auto min-h-[500px] lg:min-h-[600px] relative rounded-lg bg-gradient-to-br {{$slide['gradient']}}">
                                @if($slide['image'])
                                    <img src="{{ asset('storage/' . $slide->image) }}" 
                                         alt="{{ $slide->title }}"
                                         class="w-full h-auto object-cover rounded-lg">
                                @endif
                                
                                <div class="absolute inset-0 before:absolute before:inset-0 before:bg-gradient-to-b before:from-gray-950/30 before:to-transparent before:z-10 after:absolute after:inset-0 after:bg-gradient-to-t after:from-gray-950 after:to-transparent after:via-gray-950/60 after:z-10"></div>
                                <div class="absolute inset-0 before:absolute before:right-0 rtl:before:left-0 before:top-0 before:bottom-0 before:w-1/5 before:bg-gradient-to-l before:from-gray-950 before:to-transparent after:absolute after:left-0 after:top-0 after:bottom-0 after:w-1/2 after:bg-gradient-to-r after:from-gray-950/80 after:to-transparent z-10"></div>

                                <div class="absolute left-0 rtl:right-0 rtl:left-auto rtl:text-right top-20 lg:top-24 flex flex-col justify-start items-center text-center lg:items-start lg:max-w-3xl w-full z-20 px-4">
                                    <div class="lg:text-left hero-content-padding">
                                        <h1 class="text-3xl 2xl:text-6xl font-bold text-white mb-4 texture-text">{{$slide->title}}</h1>
                                        <p class="text-base lg:text-lg text-white/80 line-clamp-2 leading-loose mb-8">{{$slide->description}}</p>
                                        
                                        <div class="flex flex-wrap gap-4 items-center">
                                        <a href="{{$slide->button_url}}" class="inline-flex justify-center items-center gap-x-3 text-center bg-white text-black border border-transparent text-sm font-medium rounded-full focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-950 py-3 px-6 lg:px-10 transition-all" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'; this.style.color='white';" onmouseout="this.style.backgroundColor=''; this.style.color='';">
                                            {{$slide->button_text}}
                                        </a>
                                        <a href="{{$slide->secondary_button_url}}" class="inline-flex justify-center items-center gap-x-3 text-center bg-theme hover:bg-theme border-theme hover:border-theme text-white text-sm font-medium rounded-full focus:outline-none focus:ring-2 focus:ring-theme focus:ring-offset-2 focus:ring-offset-gray-950 py-3 px-6 lg:px-10 transition-all">
                                            {{$slide->secondary_button_text}}
                                        </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    @php
                        $defaultSlides = [
                            [
                                'title' => 'Premium IPTV Subscription',
                                'description' => 'Watch thousands of channels in HD and 4K quality. Stream your favorite content anytime, anywhere.',
                                'gradient' => 'from-blue-900 via-purple-900 to-gray-950'
                            ],
                            [
                                'title' => 'Multi-Device Streaming',
                                'description' => 'Enjoy seamless streaming on your TV, mobile, tablet, and computer. One subscription, unlimited devices.',
                                'gradient' => 'from-violet-900 via-indigo-900 to-gray-950'
                            ],
                            [
                                'title' => 'Live TV & On-Demand',
                                'description' => 'Access live sports, news, movies, series and more. Never miss your favorite shows again.',
                                'gradient' => 'from-purple-900 via-pink-900 to-gray-950'
                            ]
                        ];
                    @endphp
                    @foreach($defaultSlides as $slide)
                        <div class="swiper-slide">
                            <div class="w-full h-auto min-h-[500px] lg:min-h-[600px] relative rounded-lg bg-gradient-to-br {{$slide['gradient']}}">
                                <div class="absolute inset-0 before:absolute before:inset-0 before:bg-gradient-to-b before:from-gray-950/30 before:to-transparent before:z-10 after:absolute after:inset-0 after:bg-gradient-to-t after:from-gray-950 after:to-transparent after:via-gray-950/60 after:z-10"></div>
                                <div class="absolute inset-0 before:absolute before:right-0 rtl:before:left-0 before:top-0 before:bottom-0 before:w-1/5 before:bg-gradient-to-l before:from-gray-950 before:to-transparent after:absolute after:left-0 after:top-0 after:bottom-0 after:w-1/2 after:bg-gradient-to-r after:from-gray-950/80 after:to-transparent z-10"></div>

                                <div class="absolute left-0 rtl:right-0 rtl:left-auto rtl:text-right top-20 lg:top-24 flex flex-col justify-start items-center text-center lg:items-start lg:max-w-3xl w-full z-20 px-4">
                                    <div class="lg:text-left hero-content-padding">
                                        <h1 class="text-3xl 2xl:text-6xl font-bold text-white mb-4 texture-text">{{$slide['title']}}</h1>
                                        <p class="text-base lg:text-lg text-white/80 line-clamp-2 leading-loose mb-8">{{$slide['description']}}</p>
                                        
                                        <div class="flex flex-wrap gap-4 items-center">
                                        <a href="{{route('pricing')}}" class="inline-flex justify-center items-center gap-x-3 text-center bg-white text-black border border-transparent text-sm font-medium rounded-full focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-950 py-3 px-6 lg:px-10 transition-all" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'; this.style.color='white';" onmouseout="this.style.backgroundColor=''; this.style.color='';">
                                            {{__('Buy Now')}}
                                        </a>
                                        <a href="{{route('register')}}" class="inline-flex justify-center items-center gap-x-3 text-center bg-theme hover:bg-theme border-theme hover:border-theme text-white text-sm font-medium rounded-full focus:outline-none focus:ring-2 focus:ring-theme focus:ring-offset-2 focus:ring-offset-gray-950 py-3 px-6 lg:px-10 transition-all">
                                            {{__('Free Trial')}}
                                        </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            
            <!-- Pagination for all slides -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
    
    <div class="custom-container">
        {{-- Temporarily disabled old modules for IPTV conversion --}}
        {{--
        @foreach($modules as $module)
            @include('home.partials.'.$module->slug)
            @if($loop->index % 3 == 0)
                @include('partials.ads',['id'=> 4])
            @endif
        @endforeach
        --}}
        
        <!-- IPTV Content Sections -->
        <div class="mb-16">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">{{ $homeSettings->featured_channels_title }}</h2>
            </div>
            
            <!-- Featured Channels Logo Slider -->
            @if($homeSettings->featured_channels_slider && count($homeSettings->featured_channels_slider) > 0)
            <div class="mb-8 overflow-hidden">
                <div class="featured-slider-wrapper relative">
                    <div class="featured-slider flex items-center" style="gap: 3rem;">
                        @foreach($homeSettings->featured_channels_slider as $image)
                            <div class="logo-slide flex-shrink-0">
                                <img src="{{ asset('storage/' . $image) }}" 
                                     alt="Partner Logo" 
                                     class="h-16 w-auto object-contain opacity-60 dark:opacity-40 hover:opacity-100 transition-opacity duration-300 grayscale hover:grayscale-0">
                            </div>
                        @endforeach
                        <!-- Duplicate for seamless loop -->
                        @foreach($homeSettings->featured_channels_slider as $image)
                            <div class="logo-slide flex-shrink-0">
                                <img src="{{ asset('storage/' . $image) }}" 
                                     alt="Partner Logo" 
                                     class="h-16 w-auto object-contain opacity-60 dark:opacity-40 hover:opacity-100 transition-opacity duration-300 grayscale hover:grayscale-0">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Advertisement Placement 1 -->
        @include('partials.ads-placement', ['placement' => 'home'])
        
        <div class="mb-16">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">{{ $homeSettings->popular_categories_title }}</h2>
            </div>
            
            <!-- Popular Categories Logo Slider -->
            @if($homeSettings->popular_categories_slider && count($homeSettings->popular_categories_slider) > 0)
            <div class="mb-8 overflow-hidden">
                <div class="popular-slider-wrapper relative">
                    <div class="popular-slider flex items-center" style="gap: 1.5rem;">
                        @foreach($homeSettings->popular_categories_slider as $image)
                            <div class="logo-slide flex-shrink-0">
                                <img src="{{ asset('storage/' . $image) }}" 
                                     alt="Partner Logo" 
                                     class="h-64 w-auto object-cover rounded-lg shadow-lg opacity-90 dark:opacity-80 hover:opacity-100 transition-all duration-300 hover:scale-105">
                            </div>
                        @endforeach
                        <!-- Duplicate for seamless loop -->
                        @foreach($homeSettings->popular_categories_slider as $image)
                            <div class="logo-slide flex-shrink-0">
                                <img src="{{ asset('storage/' . $image) }}" 
                                     alt="Partner Logo" 
                                     class="h-64 w-auto object-cover rounded-lg shadow-lg opacity-90 dark:opacity-80 hover:opacity-100 transition-all duration-300 hover:scale-105">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @php
                    $categories = \App\Models\ChannelCategory::withCount('channels')->limit(8)->get();
                @endphp
                @forelse($categories as $category)
                    <div class="bg-white dark:bg-gray-900 rounded-lg p-6 text-center hover:shadow-lg transition-shadow border border-gray-200 dark:border-gray-800">
                        <div class="text-3xl mb-3">📺</div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-1">{{$category->name}}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{$category->channels_count}} {{__('channels')}}</p>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
        
        <!-- Pricing Section -->
        <div class="mb-16 bg-black rounded-3xl py-16 px-4 shadow-lg">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                    {{ $homeSettings->pricing_section_title }}
                </h2>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    {{__('Flexible pricing for every need. Cancel anytime with full money-back guarantee.')}}
                </p>
            </div>

            @php
                $pricingTabs = \App\Models\PricingTab::with(['activePlans.features'])->where('status', 'active')->get();
            @endphp

            @if($pricingTabs->count() > 0)
                <div x-data="{ activeTab: '{{ $pricingTabs->first()->slug }}' }">
                    <!-- Device Tabs -->
                    <div class="flex flex-wrap justify-center gap-3 mb-10 pricing-tabs-container">
                        @foreach($pricingTabs as $tab)
                            <button @click="activeTab = '{{ $tab->slug }}'"
                                    :class="activeTab === '{{ $tab->slug }}' ? 'text-white shadow-2xl scale-105' : 'bg-gray-800/50 backdrop-blur-sm text-gray-300 hover:bg-gray-800 hover:text-white border-gray-700'"
                                    :style="activeTab === '{{ $tab->slug }}' ? 'background-color: var(--theme-color); border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.5);' : ''"
                                    class="group px-5 py-3 rounded-xl font-semibold text-base transition-all duration-300 transform hover:scale-105 border-2">
                                <div class="flex items-center space-x-2.5">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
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
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 px-8 md:px-16 pricing-cards-container">
                                    @foreach($tab->activePlans as $plan)
                                        <div class="relative group py-8">
                                            <!-- Glow Effect -->
                                            <div class="absolute -inset-1 bg-gradient-to-r {{ $plan->popular_badge ? 'from-gray-700 to-gray-800' : 'from-gray-700 to-gray-800' }} rounded-[2rem] blur-xl opacity-30 group-hover:opacity-75 transition-all duration-500" @if($plan->popular_badge) style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));" @endif></div>
                                            
                                            <div class="relative bg-gradient-to-br from-gray-800 via-gray-900 to-gray-800 rounded-[2rem] p-5 border-2 {{ $plan->popular_badge ? 'transform scale-105' : 'border-gray-700/50' }} hover:shadow-2xl hover:scale-105 transition-all duration-500 h-full flex flex-col backdrop-blur-sm" @if($plan->popular_badge) style="border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.2);" @endif style="border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.3);">
                                                
                                                <!-- Popular Badge -->
                                                @if($plan->popular_badge)
                                                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 z-10">
                                                        <span class="inline-flex items-center text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase shadow-xl ring-2 ring-white/20" style="background: linear-gradient(135deg, var(--theme-color), var(--theme-color-hover)); box-shadow: 0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.5);">
                                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                            {{ $plan->popular_badge }}
                                                        </span>
                                                    </div>
                                                @endif

                                                <!-- Plan Header -->
                                                <div class="text-center mb-5 pt-2">
                                                    <h3 class="text-lg font-bold text-white mb-2.5">{{ $plan->name }}</h3>
                                                    <div class="mb-1.5">
                                                        <span class="text-4xl font-extrabold text-theme" style="color: var(--theme-color);">{{ $plan->currency }}{{ number_format($plan->price, 0) }}</span>
                                                        @if(fmod($plan->price, 1) != 0)
                                                            <span class="text-lg text-theme" style="color: var(--theme-color);">.{{ str_pad(explode('.', number_format($plan->price, 2))[1], 2, '0') }}</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-gray-400 text-sm">
                                                        {{ $plan->duration_months }} {{ $plan->duration_months == 1 ? __('Month') : __('Months') }}
                                                    </p>
                                                    
                                                    @if($plan->discount_percentage)
                                                        <div class="mt-2.5">
                                                            <span class="inline-flex items-center bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-1 rounded-full font-bold border border-emerald-500/30">
                                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                                </svg>
                                                                {{__('Save')}} {{ $plan->discount_percentage }}%
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Features -->
                                                <ul class="space-y-2.5 mb-5 flex-grow">
                                                    @foreach($plan->features as $feature)
                                                        <li class="flex items-start text-gray-300">
                                                            <svg class="w-4 h-4 text-emerald-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span class="leading-snug text-xs font-medium">{{ $feature->feature_text }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>

                                                <!-- Buy Button -->
                                                <div class="flex justify-center">
                                                    <a href="{{ $plan->checkout_url }}" 
                                                       target="_blank"
                                                       class="inline-flex items-center justify-center px-6 py-2.5 rounded-lg font-semibold text-sm transition-all duration-500 transform hover:scale-110 {{ $plan->popular_badge ? 'text-white shadow-2xl' : 'bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-white shadow-xl hover:shadow-2xl' }}" @if($plan->popular_badge) style="background-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'; this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.8)';" onmouseout="this.style.backgroundColor='var(--theme-color)'; this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6)';" @endif>
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                        </svg>
                                                        {{__('Buy Now')}}
                                                    </a>
                                                </div>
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
            @endif
        </div>

        <!-- Advertisement Placement 2 -->
        @include('partials.ads-placement', ['placement' => 'home'])

        <!-- Features Section - Why Choose Us -->
        @if($features && $features->count() > 0)
        <div class="mb-16 py-12">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                    Why Choose Us
                </h2>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    {{__('Experience the best IPTV service with our premium features')}}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                @foreach($features as $feature)
                    <div class="group relative">
                        <!-- Animated Glow Effect -->
                        <div class="absolute -inset-1 bg-gradient-to-r rounded-2xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        
                        <!-- Card -->
                        <div class="relative bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform hover:scale-105 shadow-sm h-full flex flex-col items-center text-center" onmouseover="this.style.borderColor='var(--theme-color)'; this.style.boxShadow='0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.3)'; this.querySelector('h3').style.color='var(--theme-color)';" onmouseout="this.style.borderColor=''; this.style.boxShadow=''; this.querySelector('h3').style.color='';">
                            <!-- Icon Container -->
                            <div class="mb-4 relative">
                                <!-- Icon with Purple Color -->
                                <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                    <div class="w-16 h-16 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url({{ asset($feature->icon_path) }}) no-repeat center; mask: url({{ asset($feature->icon_path) }}) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                </div>
                            </div>

                            <!-- Title -->
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 transition-colors duration-300">
                                {{ $feature->title }}
                            </h3>

                            <!-- Description -->
                            <p class="text-gray-600 dark:text-gray-400 text-base leading-relaxed">
                                {{ $feature->description }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Advertisement Placement 3 -->
        @include('partials.ads-placement', ['placement' => 'home'])

        <!-- Supported Devices Section -->
        @if($homeSettings->supported_devices_title || $homeSettings->supported_devices_description || $homeSettings->supported_devices_image)
        <div class="mb-16 py-12">
            <div class="text-center mb-16">
                @if($homeSettings->supported_devices_title)
                    <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                        {{ $homeSettings->supported_devices_title }}
                    </h2>
                @endif
                
                @if($homeSettings->supported_devices_description)
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                        {{ $homeSettings->supported_devices_description }}
                    </p>
                @endif
            </div>

            <div class="max-w-4xl mx-auto">
                @if($homeSettings->supported_devices_image)
                    <div class="relative group">
                        
                        <img src="{{ asset('storage/' . $homeSettings->supported_devices_image) }}" 
                             alt="{{ $homeSettings->supported_devices_title }}" 
                             class="relative w-full h-auto rounded-2xl shadow-2xl transform group-hover:scale-105 transition-transform duration-500">
                    </div>
                @else
                    <div class="relative group">
                        
                        <img src="{{ asset('static/img/home-images/supported-devices.png') }}" 
                             alt="{{ $homeSettings->supported_devices_title ?? 'Supported Devices' }}" 
                             class="relative w-full h-auto rounded-2xl shadow-2xl transform group-hover:scale-105 transition-transform duration-500">
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Channels from Every Corner of the World Section -->
        @if($homeSettings->world_channels_title || $homeSettings->world_channels_description || $homeSettings->world_channels_image)
        <div class="mb-16 py-12">
            <div class="text-center mb-16">
                @if($homeSettings->world_channels_title)
                    <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                        {{ $homeSettings->world_channels_title }}
                    </h2>
                @endif
                
                @if($homeSettings->world_channels_description)
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                        {{ $homeSettings->world_channels_description }}
                    </p>
                @endif
            </div>

            <div class="max-w-4xl mx-auto">
                @if($homeSettings->world_channels_image)
                    <div class="relative group">
                        
                        <img src="{{ asset('storage/' . $homeSettings->world_channels_image) }}" 
                             alt="{{ $homeSettings->world_channels_title }}" 
                             class="relative w-full h-auto rounded-2xl shadow-2xl transform group-hover:scale-105 transition-transform duration-500">
                    </div>
                @else
                    <div class="relative group">
                        
                        <img src="{{ asset('static/img/home-images/Channels-from-Every-Corner-of-th-World.png') }}" 
                             alt="{{ $homeSettings->world_channels_title ?? 'Channels from Every Corner of the World' }}" 
                             class="relative w-full h-auto rounded-2xl shadow-2xl transform group-hover:scale-105 transition-transform duration-500">
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Advertisement Placement 4 -->
        @include('partials.ads-placement', ['placement' => 'home'])

        <!-- Frequently Asked Questions Section -->
        @if($faqs && $faqs->count() > 0)
        <div class="mb-16 py-12">
            <div class="max-w-4xl mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                        {{ $homeSettings->faq_section_heading ?? __('Frequently Asked Questions') }}
                    </h2>
                </div>
                
                <!-- FAQ Items -->
                <div class="space-y-4" x-data="{active: 1}">
                    @foreach($faqs as $index => $faq)
                        <!-- FAQ {{ $index + 1 }} -->
                        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                            <button @click="active = active === {{ $index + 1 }} ? null : {{ $index + 1 }}" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $faq->question }}</h3>
                                <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{'rotate-180': active === {{ $index + 1 }}}" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                            <div x-show="active === {{ $index + 1 }}" x-collapse class="px-6 pb-5">
                                <p class="text-gray-600 dark:text-gray-400">{{ $faq->answer }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
        @if(config('settings.footer_description'))
            <div class="pb-6 lg:pb-10">{!! editor_preview(config('settings.footer_description')) !!}</div>
        @endif
    </div>
    
    @push('javascript')
    <style>
        .swiper-hero .swiper-pagination {
            position: absolute;
            bottom: 3rem;
            left: 0;
            right: 0;
            z-index: 50;
        }
        
        /* Small devices styling - apply 100vh and remove padding */
        @media (max-width: 1023px) {
            .hero-content-padding {
                padding-left: 0 !important;
                padding-top: 0 !important;
            }
            
            /* Make hero section take full viewport height on small devices */
            .swiper-hero .swiper-slide > div {
                min-height: 100vh !important;
            }
            
            /* Make images take full height on small devices */
            .swiper-hero .swiper-slide img {
                height: 100vh !important;
                object-fit: cover !important;
            }
            
            /* Ensure gradient overlays work on small devices */
            .swiper-hero .swiper-slide > div {
                display: flex;
                flex-direction: column;
            }
            
            /* Center content vertically and reduce width on small devices */
            .swiper-hero .swiper-slide .absolute.left-0 {
                top: 50% !important;
                transform: translateY(-50%);
                display: flex;
                justify-content: center;
                align-items: center;
            }
            
            /* Reduce content width on small devices */
            .swiper-hero .swiper-slide .hero-content-padding {
                max-width: 90%;
                margin: 0 auto;
            }
            
            /* Remove line-clamp and add spacing for description on small devices */
            .swiper-hero .swiper-slide .hero-content-padding p {
                display: block !important;
                -webkit-line-clamp: unset !important;
                -webkit-box-orient: unset !important;
                overflow: visible !important;
                margin-bottom: 2rem !important;
            }
            
            /* Center buttons on small devices */
            .swiper-hero .swiper-slide .hero-content-padding .flex {
                justify-content: center !important;
            }
            
            /* Pricing tabs styling for small devices */
            .pricing-tabs-container {
                display: flex !important;
                flex-wrap: nowrap !important;
                justify-content: space-evenly !important;
                gap: 0.5rem !important;
                overflow-x: visible !important;
                padding: 0 0.5rem !important;
            }
            
            .pricing-tabs-container button {
                padding: 0.375rem 0.5rem !important;
                font-size: 0.75rem !important;
                white-space: nowrap !important;
                flex-shrink: 1 !important;
                min-width: 0 !important;
            }
            
            .pricing-tabs-container button svg {
                display: none !important;
            }
            
            .pricing-tabs-container button span {
                font-size: 0.75rem !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            
            /* Reduce container padding on small devices */
            .custom-container {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            
            /* Pricing cards carousel for small devices */
            .pricing-cards-container {
                display: flex !important;
                flex-direction: row !important;
                overflow-x: auto !important;
                scroll-snap-type: x mandatory !important;
                scroll-behavior: smooth !important;
                gap: 1rem !important;
                padding: 0 1rem !important;
                -webkit-overflow-scrolling: touch !important;
            }
            
            .pricing-cards-container::-webkit-scrollbar {
                display: none !important;
            }
            
            .pricing-cards-container > div {
                flex: 0 0 85% !important;
                scroll-snap-align: center !important;
            }
            
            /* Center the popular card on load */
            .pricing-cards-container > div:has([style*="border-color: var(--theme-color)"]) {
                scroll-snap-align: center !important;
            }
            
            /* Why Choose Us cards - reduce width on small devices */
            .grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3.gap-6.max-w-5xl > div > div {
                max-width: 85% !important;
                margin: 0 auto !important;
            }
            
            /* Reduce hover shadow effects on popular pricing cards */
            .pricing-cards-container .group:hover .absolute.-inset-1 {
                opacity: 0.3 !important;
            }
            
            .pricing-cards-container .relative.bg-gradient-to-br:hover {
                box-shadow: 0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.15) !important;
            }
            
            /* Limit heading width for better design on small devices */
            h2.text-4xl.md\:text-5xl.font-extrabold {
                max-width: 90% !important;
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
        
        /* Large screens styling - keep original styles unchanged */
        @media (min-width: 1024px) {
            .hero-content-padding {
                padding-left: 5rem;
                padding-top: 10rem;
            }
        }
    </style>
    <script>
        var swiper = new Swiper('.swiper-hero', {
            pagination: {
                el: '.swiper-hero .swiper-pagination',
                clickable: true
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false
            },
            loop: true,
            autoHeight: true,
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            watchSlidesProgress: true
        });

        // Featured Channels slider animation
        const featuredSlider = document.querySelector('.featured-slider');
        if (featuredSlider) {
            let scrollPosition = 0;
            const scrollSpeed = 1;
            
            function animateFeaturedSlider() {
                scrollPosition += scrollSpeed;
                const maxScroll = featuredSlider.scrollWidth / 2;
                
                if (scrollPosition >= maxScroll) {
                    scrollPosition = 0;
                }
                
                featuredSlider.style.transform = `translateX(-${scrollPosition}px)`;
                requestAnimationFrame(animateFeaturedSlider);
            }
            
            animateFeaturedSlider();
        }

        // Popular Categories slider animation
        const popularSlider = document.querySelector('.popular-slider');
        if (popularSlider) {
            let scrollPosition = 0;
            const scrollSpeed = 1;
            
            function animatePopularSlider() {
                scrollPosition += scrollSpeed;
                const maxScroll = popularSlider.scrollWidth / 2;
                
                if (scrollPosition >= maxScroll) {
                    scrollPosition = 0;
                }
                
                popularSlider.style.transform = `translateX(-${scrollPosition}px)`;
                requestAnimationFrame(animatePopularSlider);
            }
            
            animatePopularSlider();
        }
    </script>
    @endpush
@endsection

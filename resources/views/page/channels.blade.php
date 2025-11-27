@extends('layouts.app')
@section('content')
    <div class="bg-black py-16 min-h-screen">
        <div class="container mx-auto px-4 lg:px-12 xl:px-20">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4 max-w-4xl mx-auto" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                    {{ $settings->heading ?? 'Channels from Every Corner of the World' }}
                </h1>
                @if($settings->description)
                    <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                        {{ $settings->description }}
                    </p>
                @endif
            </div>

            <!-- Advertisement Placement 1 -->
            @include('partials.ads-placement', ['placement' => 'channels'])

            <!-- Video Section -->
            @if($settings->video_url)
                <div class="max-w-3xl mx-auto mb-16">
                    <div class="relative group">
                        <!-- Glow Effect -->
                        <div class="absolute -inset-1 rounded-3xl blur-2xl opacity-30 group-hover:opacity-50 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        
                        <div class="relative bg-gray-800/50 backdrop-blur-sm rounded-3xl overflow-hidden border-2 transition-all duration-500 shadow-2xl" style="border-color: rgb(var(--theme-color-rgb) / 0.3);" onmouseover="this.style.borderColor='var(--theme-color)';" onmouseout="this.style.borderColor='rgb(var(--theme-color-rgb) / 0.3)';">
                            <div class="aspect-video">
                                <iframe 
                                    src="{{ $settings->video_url }}{{ strpos($settings->video_url, '?') !== false ? '&' : '?' }}autoplay=1&muted=1" 
                                    class="w-full h-full"
                                    frameborder="0" 
                                    allow="autoplay; fullscreen; picture-in-picture" 
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Image Section -->
            @if($settings->image)
                <div class="max-w-6xl mx-auto mb-16">
                    <div class="relative group">
                        <!-- Glow Effect -->
                        <div class="absolute -inset-1 rounded-3xl blur-2xl opacity-30 group-hover:opacity-50 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        
                        <div class="relative bg-gray-800/50 backdrop-blur-sm rounded-3xl overflow-hidden border-2 transition-all duration-500 shadow-2xl" style="border-color: rgb(var(--theme-color-rgb) / 0.3);" onmouseover="this.style.borderColor='var(--theme-color)';" onmouseout="this.style.borderColor='rgb(var(--theme-color-rgb) / 0.3)';">
                            <img 
                                src="{{ asset('storage/' . $settings->image) }}" 
                                alt="{{ $settings->heading ?? 'Channels' }}"
                                class="w-full h-auto object-cover"
                            >
                        </div>
                    </div>
                </div>
            @endif

            <!-- Advertisement Placement 2 -->
            @include('partials.ads-placement', ['placement' => 'channels'])

            <!-- Features Grid -->
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-6 px-8">
                    <!-- Feature Card 1 -->
                    <div class="group relative" onmouseover="this.querySelector('.channel-card').style.borderColor='var(--theme-color)'; this.querySelector('.channel-card').style.boxShadow='0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.3)';" onmouseout="this.querySelector('.channel-card').style.borderColor=''; this.querySelector('.channel-card').style.boxShadow='';">
                        <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        <div class="channel-card relative bg-white dark:bg-gray-900 rounded-3xl p-8 lg:p-6 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform group-hover:scale-105 shadow-sm h-full flex flex-col items-center text-center">
                            <div class="mb-6 relative">
                                <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                    <div class="w-20 h-20 lg:w-16 lg:h-16 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url({{ asset('static/img/icons/001-worldwide-network-icon.svg') }}) no-repeat center; mask: url({{ asset('static/img/icons/001-worldwide-network-icon.svg') }}) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-xl font-bold text-gray-900 dark:text-white mb-3 lg:mb-2 transition-colors duration-300 group-hover-theme">{{__('Global Coverage')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-lg lg:text-sm leading-relaxed">{{__('Access channels from every continent with diverse programming in multiple languages.')}}</p>
                        </div>
                    </div>

                    <!-- Feature Card 2 -->
                    <div class="group relative" onmouseover="this.querySelector('.channel-card').style.borderColor='var(--theme-color)'; this.querySelector('.channel-card').style.boxShadow='0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.3)';" onmouseout="this.querySelector('.channel-card').style.borderColor=''; this.querySelector('.channel-card').style.boxShadow='';">
                        <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        <div class="channel-card relative bg-white dark:bg-gray-900 rounded-3xl p-8 lg:p-6 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform group-hover:scale-105 shadow-sm h-full flex flex-col items-center text-center">
                            <div class="mb-6 relative">
                                <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                    <div class="w-20 h-20 lg:w-16 lg:h-16 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url({{ asset('static/img/icons/002-hd.svg') }}) no-repeat center; mask: url({{ asset('static/img/icons/002-hd.svg') }}) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-xl font-bold text-gray-900 dark:text-white mb-3 lg:mb-2 transition-colors duration-300 group-hover-theme">{{__('HD Quality')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-lg lg:text-sm leading-relaxed">{{__('Enjoy crystal-clear HD streaming with minimal buffering on all devices.')}}</p>
                        </div>
                    </div>

                    <!-- Feature Card 3 -->
                    <div class="group relative" onmouseover="this.querySelector('.channel-card').style.borderColor='var(--theme-color)'; this.querySelector('.channel-card').style.boxShadow='0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.3)';" onmouseout="this.querySelector('.channel-card').style.borderColor=''; this.querySelector('.channel-card').style.boxShadow='';">
                        <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        <div class="channel-card relative bg-white dark:bg-gray-900 rounded-3xl p-8 lg:p-6 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform group-hover:scale-105 shadow-sm h-full flex flex-col items-center text-center">
                            <div class="mb-6 relative">
                                <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                    <div class="w-20 h-20 lg:w-16 lg:h-16 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url({{ asset('static/img/icons/003-24-7.svg') }}) no-repeat center; mask: url({{ asset('static/img/icons/003-24-7.svg') }}) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-xl font-bold text-gray-900 dark:text-white mb-3 lg:mb-2 transition-colors duration-300 group-hover-theme">{{__('24/7 Available')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-lg lg:text-sm leading-relaxed">{{__('Watch your favorite channels anytime, anywhere with unlimited access.')}}</p>
                        </div>
                    </div>

                    <!-- Feature Card 4 -->
                    <div class="group relative" onmouseover="this.querySelector('.channel-card').style.borderColor='var(--theme-color)'; this.querySelector('.channel-card').style.boxShadow='0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.3)';" onmouseout="this.querySelector('.channel-card').style.borderColor=''; this.querySelector('.channel-card').style.boxShadow='';">
                        <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        <div class="channel-card relative bg-white dark:bg-gray-900 rounded-3xl p-8 lg:p-6 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform group-hover:scale-105 shadow-sm h-full flex flex-col items-center text-center">
                            <div class="mb-6 relative">
                                <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                    <div class="w-20 h-20 lg:w-16 lg:h-16 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url({{ asset('static/img/icons/004-soccer-player.svg') }}) no-repeat center; mask: url({{ asset('static/img/icons/004-soccer-player.svg') }}) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-xl font-bold text-gray-900 dark:text-white mb-3 lg:mb-2 transition-colors duration-300 group-hover-theme">{{__('Sports & News')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-lg lg:text-sm leading-relaxed">{{__('Stay updated with live sports events and breaking news from around the world.')}}</p>
                        </div>
                    </div>

                    <!-- Feature Card 5 -->
                    <div class="group relative" onmouseover="this.querySelector('.channel-card').style.borderColor='var(--theme-color)'; this.querySelector('.channel-card').style.boxShadow='0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.3)';" onmouseout="this.querySelector('.channel-card').style.borderColor=''; this.querySelector('.channel-card').style.boxShadow='';">
                        <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        <div class="channel-card relative bg-white dark:bg-gray-900 rounded-3xl p-8 lg:p-6 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform group-hover:scale-105 shadow-sm h-full flex flex-col items-center text-center">
                            <div class="mb-6 relative">
                                <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                    <div class="w-20 h-20 lg:w-16 lg:h-16 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url({{ asset('static/img/icons/005-cinema.svg') }}) no-repeat center; mask: url({{ asset('static/img/icons/005-cinema.svg') }}) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-xl font-bold text-gray-900 dark:text-white mb-3 lg:mb-2 transition-colors duration-300 group-hover-theme">{{__('Entertainment')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-lg lg:text-sm leading-relaxed">{{__('Thousands of movies, TV shows, and entertainment channels for the whole family.')}}</p>
                        </div>
                    </div>

                    <!-- Feature Card 6 -->
                    <div class="group relative" onmouseover="this.querySelector('.channel-card').style.borderColor='var(--theme-color)'; this.querySelector('.channel-card').style.boxShadow='0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.3)';" onmouseout="this.querySelector('.channel-card').style.borderColor=''; this.querySelector('.channel-card').style.boxShadow='';">
                        <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));"></div>
                        <div class="channel-card relative bg-white dark:bg-gray-900 rounded-3xl p-8 lg:p-6 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform group-hover:scale-105 shadow-sm h-full flex flex-col items-center text-center">
                            <div class="mb-6 relative">
                                <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                    <div class="w-20 h-20 lg:w-16 lg:h-16 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url({{ asset('static/img/icons/006-devices.svg') }}) no-repeat center; mask: url({{ asset('static/img/icons/006-devices.svg') }}) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-xl font-bold text-gray-900 dark:text-white mb-3 lg:mb-2 transition-colors duration-300 group-hover-theme">{{__('Multi-User Support')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-lg lg:text-sm leading-relaxed">{{__('Create multiple profiles for your family members with personalized preferences.')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

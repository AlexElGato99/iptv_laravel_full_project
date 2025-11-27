@extends('layouts.app')
@section('content')
    <div class="pb-6 pt-6 lg:pt-8 lg:pb-16">
        <div class="max-w-4xl lg:max-w-2xl mx-auto px-4">
            <div class="text-center mb-10 lg:mb-10">
                <h1 class="text-3xl lg:text-3xl xl:text-4xl font-bold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">{{__('Frequently Asked Questions')}}</h1>
                <p class="text-gray-500 dark:text-gray-400 text-lg lg:text-base">{{__('Find answers to common questions about our IPTV service')}}</p>
            </div>
            
            <!-- FAQ Items -->
            <div class="space-y-4 lg:space-y-2" x-data="{active: 1}">
                
                @if($faqs->count() > 0)
                    @foreach($faqs as $index => $faq)
                    <!-- FAQ {{$index + 1}} -->
                    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                        <button @click="active = active === {{$index + 1}} ? null : {{$index + 1}}" class="w-full px-6 py-5 lg:px-4 lg:py-3 text-left flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                            <h3 class="text-lg lg:text-sm font-semibold text-gray-900 dark:text-white">{{ $faq->question }}</h3>
                            <svg class="w-5 h-5 lg:w-4 lg:h-4 text-gray-500 transition-transform" :class="{'rotate-180': active === {{$index + 1}}}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                        <div x-show="active === {{$index + 1}}" x-collapse class="px-6 pb-5 lg:px-4 lg:pb-3">
                            <div class="text-gray-600 dark:text-gray-400 text-base lg:text-xs">{!! nl2br(e($faq->answer)) !!}</div>
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden p-12 text-center">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">{{__('No FAQs Available')}}</h3>
                    <p class="text-gray-600 dark:text-gray-400">{{__('FAQs will be added soon. Please check back later.')}}</p>
                </div>
                @endif
                
            </div>
            
            <!-- Still have questions -->
            <div class="mt-12 lg:mt-8 bg-gradient-to-br from-primary-50 to-violet-50 dark:from-primary-900/20 dark:to-violet-900/20 rounded-xl p-8 lg:p-6 text-center border border-primary-100 dark:border-primary-800">
                <h3 class="text-2xl lg:text-xl font-semibold text-gray-900 dark:text-white mb-3 lg:mb-2">{{__('Still have questions?')}}</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6 lg:mb-4 text-base lg:text-sm">{{__('Can\'t find the answer you\'re looking for? Our support team is here to help.')}}</p>
                <a href="{{route('contact')}}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-violet-600 text-white px-8 py-3 rounded-full font-medium hover:shadow-lg transition-shadow">
                    {{__('Contact Support')}}
                </a>
            </div>
        </div>
    </div>
@endsection

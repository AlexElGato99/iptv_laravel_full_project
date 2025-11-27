@extends('layouts.app')
@section('content')
    <div class="pb-6 pt-6 lg:pt-8 lg:pb-16">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-10 lg:mb-14">
                <h1 class="text-3xl xl:text-5xl font-bold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">{{__('IPTV Setup Tutorial')}}</h1>
                <p class="text-gray-500 dark:text-gray-400 text-lg">{{__('Learn how to set up and use your IPTV subscription')}}</p>
            </div>
            
            <!-- Steps -->
            <div class="space-y-8">
                <!-- Step 1 -->
                <div class="bg-white dark:bg-gray-900 rounded-xl p-6 lg:p-8 shadow-sm border border-gray-200 dark:border-gray-800">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-primary-600 to-violet-600 rounded-full flex items-center justify-center text-white font-bold text-lg">1</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">{{__('Subscribe to a Plan')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">{{__('Choose a subscription plan that fits your needs from our pricing page. After payment, you will receive your credentials via email.')}}</p>
                            <a href="{{route('pricing')}}" class="inline-flex items-center gap-2 text-primary-500 hover:text-primary-600 font-medium">
                                {{__('View Plans')}} →
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Step 2 -->
                <div class="bg-white dark:bg-gray-900 rounded-xl p-6 lg:p-8 shadow-sm border border-gray-200 dark:border-gray-800">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-primary-600 to-violet-600 rounded-full flex items-center justify-center text-white font-bold text-lg">2</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">{{__('Get Your M3U Playlist URL')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">{{__('After subscribing, you can find your personal M3U playlist URL in your account settings. This URL contains all your channels.')}}</p>
                            @auth
                                <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-4 font-mono text-sm break-all">
                                    {{route('playlist.m3u', Auth::user()->m3u_token ?? 'your-token')}}
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
                
                <!-- Step 3 -->
                <div class="bg-white dark:bg-gray-900 rounded-xl p-6 lg:p-8 shadow-sm border border-gray-200 dark:border-gray-800">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-primary-600 to-violet-600 rounded-full flex items-center justify-center text-white font-bold text-lg">3</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">{{__('Install IPTV Player')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">{{__('Choose and install an IPTV player application on your device. Here are our recommended players:')}}</p>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">{{__('For Smart TV & Android')}}</h4>
                                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                        <li>• IPTV Smarters Pro</li>
                                        <li>• TiviMate</li>
                                        <li>• GSE Smart IPTV</li>
                                    </ul>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">{{__('For iOS & Computer')}}</h4>
                                    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                                        <li>• VLC Media Player</li>
                                        <li>• GSE Smart IPTV</li>
                                        <li>• Perfect Player</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Step 4 -->
                <div class="bg-white dark:bg-gray-900 rounded-xl p-6 lg:p-8 shadow-sm border border-gray-200 dark:border-gray-800">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-primary-600 to-violet-600 rounded-full flex items-center justify-center text-white font-bold text-lg">4</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">{{__('Add M3U URL to Player')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">{{__('Open your IPTV player app and add your M3U playlist URL. Most apps have an "Add Playlist" or "Add URL" option in their settings.')}}</p>
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <div class="flex gap-3">
                                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <div class="text-sm text-blue-800 dark:text-blue-200">
                                        <strong>{{__('Tip:')}}</strong> {{__('For EPG (Electronic Program Guide), use the XMLTV URL provided in your account.')}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Step 5 -->
                <div class="bg-white dark:bg-gray-900 rounded-xl p-6 lg:p-8 shadow-sm border border-gray-200 dark:border-gray-800">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-primary-600 to-violet-600 rounded-full flex items-center justify-center text-white font-bold text-lg">5</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">{{__('Start Watching')}}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">{{__('Once the playlist is loaded, you can browse through all available channels and start watching your favorite content immediately!')}}</p>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{route('channels')}}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-violet-600 text-white px-6 py-3 rounded-full font-medium hover:shadow-lg transition-shadow">
                                    {{__('Browse Channels')}}
                                </a>
                                <a href="{{route('contact')}}" class="inline-flex items-center gap-2 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white px-6 py-3 rounded-full font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                    {{__('Need Help?')}}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Additional Resources -->
            <div class="mt-12 bg-gradient-to-br from-primary-50 to-violet-50 dark:from-primary-900/20 dark:to-violet-900/20 rounded-xl p-8 border border-primary-100 dark:border-primary-800">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">{{__('Need Additional Help?')}}</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">{{__('If you have any questions or need assistance with setup, our support team is here to help you 24/7.')}}</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{route('faq')}}" class="inline-flex items-center gap-2 text-primary-600 dark:text-primary-400 font-medium hover:text-primary-700 dark:hover:text-primary-300">
                        {{__('Check FAQ')}} →
                    </a>
                    <a href="{{route('contact')}}" class="inline-flex items-center gap-2 text-primary-600 dark:text-primary-400 font-medium hover:text-primary-700 dark:hover:text-primary-300">
                        {{__('Contact Support')}} →
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

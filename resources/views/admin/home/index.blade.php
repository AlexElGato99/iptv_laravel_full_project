@extends('layouts.admin')
@section('content')
    <div class="container">
        <div class="mb-6 grid grid-cols-1 lg:grid-cols-4 gap-5">

            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="user-report" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Live Visitors')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['liveVisitors'] ?? 0}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="chart-up" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Today\'s Visitors')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['todayVisitors'] ?? 0}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="chart-doth" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Last 7 Days')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['last7Days'] ?? 0}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="refresh-2" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Total Users')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['user']}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="calendar" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Year to Date')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['yearToDate'] ?? 0}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="clock" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Last Year')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['lastYear'] ?? 0}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="server" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Lifetime Visitors')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['lifetimeVisitors'] ?? 0}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <x-ui.icon name="chart-up" class="w-9 h-9" stroke="currentColor"/>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            {{__('Last 30 Days')}}
                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{$data['last30Days'] ?? 0}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            @if($data['visitors'])
            <div class="lg:col-span-3">
                <div
                    class="border border-gray-200 rounded-xl shadow-sm bg-white  dark:bg-gray-900 dark:border-gray-800 p-6 lg:p-8">
                    <div id="home-chart" class=""></div>

                    <div class="grid grid-cols-1 md:grid-cols-4 lg:gap-x-6 py-1">

                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <x-ui.icon name="chart-doth" class="w-9 h-9" stroke="currentColor"/>
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400">{{__('Page Views')}}</div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        {{$data['pageViews']}}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <x-ui.icon name="user-report" class="w-9 h-9" stroke="currentColor"/>
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400">{{__('Sessions')}}</div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        {{$data['sessions']}}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <x-ui.icon name="refresh-2" class="w-9 h-9" stroke="currentColor"/>
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400">{{__('Bounce Rate')}}</div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        {{floor($data['bounceRate']*100).' %'}}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <x-ui.icon name="chart-up" class="w-9 h-9" stroke="currentColor"/>
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400">{{__('New Sessions')}}</div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        {{$data['newSessions']}}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card -->

            @if(isset($data['popular']))
                <div class="bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-4 lg:p-6">
                    <header class="pb-3 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="font-medium text-gray-700 dark:text-gray-200">{{__('Most Popular')}}</h3>
                    </header>
                    <div class="grow pt-3">
                        <div class="flex flex-col h-full">
                            <!-- Card content -->
                            <div class="grow">
                                <ul class="flex justify-between text-xs text-gray-400 space-x-2">
                                    <li>{{__('Page Url')}}</li>
                                    <li>{{__('Pageview')}}</li>
                                </ul>
                                @if(count($data['popular'])>0)
                                    <ul class="space-y-2 text-sm text-gray-700 dark:text-gray-300 mt-3 mb-4 -mx-2">
                                        @php
                                            $max = $data['popular'][0]['screenPageViews'];
                                        @endphp
                                        @foreach($data['popular'] as $page)
                                            <!-- Item -->
                                            <li class="relative px-3 py-1.5">
                                                <div
                                                    class="absolute inset-0 bg-primary-500/10 dark:bg-primary-500/20 rounded-lg"
                                                    aria-hidden="true"
                                                    style="width: {{($page['screenPageViews'] / $max) * 100;}}%;"></div>
                                                <div class="relative flex items-center justify-between space-x-10">
                                                    <a href="{{'https://'.$page['fullPageUrl']}}" target="_blank"
                                                       class="truncate hover:text-primary-500 dark:hover:text-white">{{$page['fullPageUrl']}}</a>
                                                    <div
                                                        class="font-medium text-xs">{{$page['screenPageViews']}}</div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Google Analytics Configuration -->
            <div class="lg:col-span-4 bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-6">
                <header class="pb-3 border-b border-gray-100 dark:border-gray-800 mb-4">
                    <h3 class="font-medium text-gray-700 dark:text-gray-200">{{__('Google Analytics Configuration')}}</h3>
                </header>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            @if(env('GOOGLE_P12') AND env('ANALYTICS_PROPERTY_ID'))
                                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            @else
                                <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            @if(env('GOOGLE_P12') AND env('ANALYTICS_PROPERTY_ID'))
                                <h4 class="font-medium text-gray-900 dark:text-white mb-1">{{__('Analytics Active')}}</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{__('Google Analytics is configured and collecting data')}}</p>
                                <div class="mt-3 space-y-2">
                                    <div class="flex items-center text-sm">
                                        <span class="text-gray-500 dark:text-gray-400 w-32">{{__('Property ID')}}:</span>
                                        <span class="text-gray-700 dark:text-gray-300 font-mono">{{substr(env('ANALYTICS_PROPERTY_ID'), 0, 15)}}...</span>
                                    </div>
                                    <div class="flex items-center text-sm">
                                        <span class="text-gray-500 dark:text-gray-400 w-32">{{__('Status')}}:</span>
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">{{__('Connected')}}</span>
                                    </div>
                                </div>
                            @else
                                <h4 class="font-medium text-gray-900 dark:text-white mb-1">{{__('Analytics Not Configured')}}</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">{{__('Configure Google Analytics to track visitor data and insights')}}</p>
                                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 space-y-2 text-sm">
                                    <p class="text-gray-600 dark:text-gray-400">{{__('Required environment variables')}}:</p>
                                    <ul class="list-disc list-inside text-gray-500 dark:text-gray-500 space-y-1 ml-2">
                                        <li><code class="px-1.5 py-0.5 bg-gray-200 dark:bg-gray-700 rounded text-xs">GOOGLE_P12</code> - Service account key file path</li>
                                        <li><code class="px-1.5 py-0.5 bg-gray-200 dark:bg-gray-700 rounded text-xs">ANALYTICS_PROPERTY_ID</code> - GA4 property ID</li>
                                    </ul>
                                    <a href="https://analytics.google.com" target="_blank" class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 mt-2">
                                        <span>{{__('Get started with Google Analytics')}}</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <div
                class="hidden lg:flex flex-col bg-white border shadow-sm rounded-xl  dark:bg-gray-900 dark:border-gray-800 dark:text-gray-500 p-6 col-span-full">

                <div class="flex items-center lg:gap-x-3 py-1">

                    <x-ui.icon name="server" class="w-10 h-10 opacity-50 lg:ml-2 mr-4" stroke="currentColor"/>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3">{{phpversion()}}</div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">php version</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3">{{ini_get('allow_url_fopen') ? 'Active' : 'Disable'}}</div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">allow_url_fopen</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3">{{extension_loaded('gd') ? 'Active' : 'Disable'}}</div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">gd Image</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3">{{extension_loaded('curl') ? 'Active' : 'Disable'}}</div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">Curl</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3">{{extension_loaded('mbstring') ? 'Active' : 'Disable'}}</div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">mbstring</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3">{{extension_loaded('openssl') ? 'Active' : 'Disable'}}</div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">openssl</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3">{{extension_loaded('json') ? 'Active' : 'Disable'}}</div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">json</div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
        </div>
    </div>

    @push('javascript')

        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            // Laravel tarafından alınan verileri JavaScript'e aktar
            var newUsersData = @json($data['visitors']);
            var labels = @json($data['date']);
        </script>
        <script>

            var height = '400';

            var options = {
                series: [{
                    name: '{{__('Visitors')}}',
                    data: newUsersData
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'area',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                },
                colors: ['{{config('settings.color') ? config('settings.color') : '#8871FD'}}'],
                fill: {
                    colors: ['{{config('settings.color') ? config('settings.color') : '#8871FD'}}'],
                    type: 'gradient',
                    gradient: {
                        type: 'vertical',
                        shadeIntensity: 0.15,
                        opacityFrom: 0.3,
                        opacityTo: 0.1,
                        stops: [0, 100]
                    }
                },
                stroke: {
                    curve: 'smooth',
                    show: true,
                    width: 3,
                    colors: ['{{config('settings.color') ? config('settings.color') : '#8871FD'}}']
                },
                xaxis: {
                    categories: labels,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    offsetX: 0,
                    tickAmount: 3,
                    labels: {
                        rotate: 0,
                        rotateAlways: false,
                        show: true,
                        style: {
                            colors: '#a1a1aa',
                            fontSize: '12px'
                        }
                    },
                    crosshairs: {
                        position: 'front',
                        stroke: {
                            color: 'transparent',
                            width: 1,
                            dashArray: 3
                        }
                    },
                    tooltip: {
                        enabled: false,
                        formatter: undefined,
                        offsetY: 0,
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    tickAmount: 5,
                    labels: {
                        show: false
                    }
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return val;
                        }
                    }
                },
                grid: {
                    borderColor: '#d4d4d8',
                    strokeDashArray: 6,
                    yaxis: {
                        lines: {
                            show: false
                        }
                    },
                    xaxis: {
                        lines: {
                            show: true
                        }
                    }
                },
                markers: {
                    strokeColor: ['{{config('settings.color') ? config('settings.color') : '#8871FD'}}'],
                    strokeWidth: 3
                }
            };

            var chart = new ApexCharts(document.querySelector("#home-chart"), options);
            chart.render();

        </script>
    @endpush
@endsection

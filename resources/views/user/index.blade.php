@extends('layouts.app')
@section('content')

    <div class="pb-6 lg:pb-16">
        @include('user.partials.header')
        <div class="custom-container">
            <div class="flex space-x-8">
                <div class="flex-1">
                    <h3 class="text-xl font-medium text-gray-700 dark:text-white mb-5">{{__('Activity')}}</h3>
                    <div
                        class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3">
                        @foreach($result['log'] as $item)
                            @if(isset($item->postable->type) AND $item->postable->type == 'movie' OR $item->postable->type == 'tv')
                                <a class="text-sm flex items-center gap-x-8 text-gray-600 decoration-2 group dark:text-gray-500 mb-5"
                                   href="{{route($item->postable->type,$item->postable->slug)}}">
                                    <div class="w-24 aspect-square overflow-hidden relative rounded-md">
                                        <img src="{{$item->postable->storyurl}}"
                                             class="absolute h-full w-full object-cover">
                                    </div>
                                    <div class="flex-1 dark:text-gray-200">
                                        <h3 class="text-base tracking-tighter font-medium text-gray-300 line-clamp-2 group-hover:underline">{{$item->postable->title}}</h3>
                                        <div class="text-xs text-white/50 space-x-3 mt-3 flex items-center">

                                            <div
                                                class="text-xxs bg-gray-800 rounded py-0.5 px-1.5 text-gray-300">{{$item->postable->type == 'movie' ? __('Movie') : __('TV Show')}}</div>

                                        </div>
                                    </div>
                                </a>
                            @else

                                <a class="text-sm flex items-center gap-x-8 text-gray-600 decoration-2 group dark:text-gray-500 mb-5"
                                   href="{{route('episode',['slug'=>$item->postable->post->slug,'season'=>$item->postable->season->season_number,'episode'=>$item->postable->episode_number])}}">
                                    <div class="w-24 aspect-square overflow-hidden relative rounded-md">
                                        <img src="{{$item->postable->post->storyurl}}"
                                             class="absolute h-full w-full object-cover">
                                    </div>
                                    <div class="flex-1 dark:text-gray-200">
                                        <div
                                            class="text-xs text-gray-400 before:content-['#']">{{__(':number Season',['number'=>$item->postable->season_number]).' '.__(':number Episode',['number'=>$item->postable->episode_number])}}</div>
                                        <h3 class="text-base tracking-tighter font-medium text-gray-300 line-clamp-2 group-hover:underline">{{$item->postable->post->title}}</h3>
                                        <div class="text-xs text-white/50 space-x-3 mt-3 flex items-center">
                                            <div
                                                class="text-xxs bg-gray-800 rounded py-0.5 px-1.5 text-gray-300">{{__('Episode')}}</div>
                                        </div>
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="max-w-sm w-full">
                    <div
                        class="bg-white border border-gray-200 dark:border-gray-900 shadow-sm dark:bg-gray-800 p-8 rounded-xl mb-4">
                        <h3 class=" font-medium text-gray-700 dark:text-white mb-5">{{__('Overview')}}</h3>

                        <hr class="my-4 lg:my-6 border-gray-100 dark:border-gray-700/50">
                        
                        <!-- Subscription Status -->
                        <div class="flex items-center space-x-8 mb-6">
                            <div class="flex-1">
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{__('Subscription Status')}}</div>
                                @if($listing->plan_id && $listing->plan_ends_at && $listing->plan_ends_at->isFuture())
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            {{__('Active')}}
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-600 dark:text-gray-400 mt-2">
                                        {{__('Plan')}}: <span class="font-medium text-gray-700 dark:text-gray-200">{{ $listing->plan_name ?? 'Subscription Plan' }}</span>
                                    </div>
                                    <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                        {{__('Expires')}}: <span class="font-medium text-gray-700 dark:text-gray-200">{{$listing->plan_ends_at->format('M d, Y')}}</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            {{__('No Active Subscription')}}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <hr class="my-4 lg:my-6 border-gray-100 dark:border-gray-700/50">
                        
                        <div class="flex items-center space-x-8">
                            <div class="flex-1">
                                <div
                                    class="text-xs text-gray-500 dark:text-gray-400">{{__('Member for')}}</div>
                                <div class="text-sm text-gray-700 dark:text-gray-100">{{$listing->created_at->diffForHumans()}}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

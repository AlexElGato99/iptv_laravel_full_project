@extends('layouts.admin')
@section('content')

    <div class="container-fluid">
        <div class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-500 shadow-sm rounded-xl">
            <div class="flex items-center justify-between p-5 sm:p-6 border-b border-gray-200 dark:border-gray-800">
                <div class="">
                    <h3 class="font-semibold text-lg text-gray-800 dark:text-white">
                        {{__('Tutorials')}}
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{__('Manage setup tutorials for different devices')}}
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.tutorial.create') }}" class="inline-flex items-center px-4 py-2 rounded-lg font-medium text-white transition-colors duration-200 bg-theme hover:bg-theme">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{__('Add Tutorial')}}
                    </a>
                </div>
            </div>
            
            @if(session('success'))
                <div class="p-4 m-4 bg-green-100 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-auto lg:overflow-visible">
                <table class="table-list">
                    <thead>
                        <tr>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Name')}}
                                </div>
                            </th>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Icon')}}
                                </div>
                            </th>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Steps')}}
                                </div>
                            </th>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Status')}}
                                </div>
                            </th>
                            <th scope="col"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tutorials as $tutorial)
                            <tr>
                                <td>
                                    <a class="text-sm text-gray-600 dark:text-gray-200 flex items-center space-x-3 group"
                                       href="{{ route('admin.tutorial.edit', $tutorial) }}">
                                        <div class="font-medium group-hover:underline">{{ $tutorial->name }}</div>
                                    </a>
                                </td>
                                <td>
                                    <div class="text-sm text-gray-600 dark:text-gray-300">
                                        @if($tutorial->icon_image)
                                            <img src="{{ Storage::url($tutorial->icon_image) }}" 
                                                 alt="{{ $tutorial->name }}" 
                                                 class="w-8 h-8 object-contain rounded border border-gray-200 dark:border-gray-700 p-1 bg-gray-50 dark:bg-gray-800">
                                        @elseif($tutorial->icon)
                                            <div class="w-8 h-8 flex items-center justify-center rounded border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                                                <x-ui.icon name="{{ $tutorial->icon }}" class="w-5 h-5 text-gray-700 dark:text-gray-300" />
                                            </div>
                                        @else
                                            <span class="text-gray-400 dark:text-gray-500">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ $tutorial->steps_count }} {{__('steps')}}
                                    </div>
                                </td>
                                <td>
                                    @if($tutorial->status == 'active')
                                        <span class="badge-success">{{__('Active')}}</span>
                                    @else
                                        <span class="badge-danger">{{__('Passive')}}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('admin.tutorial.edit', $tutorial) }}"
                                           class="btn-icon btn-secondary">
                                            <x-ui.icon name="edit" class="w-4 h-4" stroke="currentColor" />
                                        </a>
                                        <form action="{{ route('admin.tutorial.destroy', $tutorial) }}"
                                              method="POST"
                                              onsubmit="return confirm('{{__('Are you sure?')}}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-danger">
                                                <x-ui.icon name="trash" class="w-4 h-4" stroke="currentColor" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-500">
                                    {{__('No tutorials found. Create your first tutorial!')}}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden">
                @forelse($tutorials as $tutorial)
                    <div class="p-4 border-b border-gray-200 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <div class="flex items-start gap-3">
                            <!-- Icon -->
                            <div class="flex-shrink-0">
                                @if($tutorial->icon_image)
                                    <img src="{{ Storage::url($tutorial->icon_image) }}" 
                                         alt="{{ $tutorial->name }}" 
                                         class="w-10 h-10 object-contain rounded border border-gray-200 dark:border-gray-700 p-1 bg-gray-50 dark:bg-gray-800">
                                @elseif($tutorial->icon)
                                    <div class="w-10 h-10 flex items-center justify-center rounded border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                                        <x-ui.icon name="{{ $tutorial->icon }}" class="w-6 h-6 text-gray-700 dark:text-gray-300" />
                                    </div>
                                @else
                                    <div class="w-10 h-10 flex items-center justify-center rounded border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                                        <span class="text-gray-400 dark:text-gray-500 text-xs">-</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                        {{ $tutorial->name }}
                                    </h4>
                                    @if($tutorial->status == 'active')
                                        <span class="badge-success flex-shrink-0">{{__('Active')}}</span>
                                    @else
                                        <span class="badge-danger flex-shrink-0">{{__('Passive')}}</span>
                                    @endif
                                </div>
                                
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                                    {{ $tutorial->steps_count }} {{__('steps')}}
                                </p>

                                <!-- Actions -->
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.tutorial.edit', $tutorial) }}"
                                       class="flex-1 inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium rounded-lg bg-theme hover:bg-theme text-white transition-colors">
                                        <x-ui.icon name="edit" class="w-3.5 h-3.5 mr-1.5" stroke="currentColor" />
                                        {{__('Edit')}}
                                    </a>
                                    <form action="{{ route('admin.tutorial.destroy', $tutorial) }}"
                                          method="POST"
                                          onsubmit="return confirm('{{__('Are you sure?')}}')"
                                          class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium rounded-lg bg-red-600 hover:bg-red-700 text-white transition-colors">
                                            <x-ui.icon name="trash" class="w-3.5 h-3.5 mr-1.5" stroke="currentColor" />
                                            {{__('Delete')}}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                        {{__('No tutorials found. Create your first tutorial!')}}
                    </div>
                @endforelse
            </div>

            @if($tutorials->hasPages())
                <div class="p-5 border-t border-gray-200 dark:border-gray-800">
                    {{ $tutorials->links() }}
                </div>
            @endif
        </div>
    </div>

@endsection

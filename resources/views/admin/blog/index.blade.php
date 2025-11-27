@extends('layouts.admin')
@section('content')

    <div class="container-fluid">
        <div class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-500 shadow-sm rounded-xl">
            <div class="flex items-center justify-between p-5 sm:p-6 border-b border-gray-200 dark:border-gray-800">
                <div class="">
                    <h3 class="font-semibold text-lg text-gray-800 dark:text-white">
                        {{__('Blogs')}}
                    </h3>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center px-4 py-2 rounded-lg font-medium text-white transition-colors duration-200 bg-theme hover:bg-theme">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{__('Add Blog')}}
                    </a>
                </div>
            </div>
            
            @if(session('success'))
                <div class="p-4 m-4 bg-green-100 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-auto lg:overflow-visible">
                <table class="table-list">
                    <thead>
                        <tr>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Blog')}}
                                </div>
                            </th>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Author')}}
                                </div>
                            </th>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Status')}}
                                </div>
                            </th>
                            <th scope="col">
                                <div class="text-xs font-medium tracking-wide text-gray-700 dark:text-gray-200">
                                    {{__('Published')}}
                                </div>
                            </th>
                            <th scope="col"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($blogs as $blog)
                            <tr>
                                <td>
                                    <a class="text-sm text-gray-600 dark:text-gray-200 flex items-center space-x-4 group"
                                       href="{{ route('admin.blog.edit', $blog->id) }}">
                                        @if($blog->featured_image)
                                            <div class="aspect-video bg-gray-100 dark:bg-gray-800 rounded-md w-20 overflow-hidden relative">
                                                <img src="{{ asset('storage/' . $blog->featured_image) }}"
                                                     class="absolute inset-0 object-cover" alt="{{ $blog->title }}">
                                            </div>
                                        @else
                                            <div class="aspect-video bg-gray-100 dark:bg-gray-800 rounded-md w-20 flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-medium group-hover:underline">{{ $blog->title }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $blog->excerpt }}</div>
                                        </div>
                                    </a>
                                </td>
                                <td>
                                    <div class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ $blog->author->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    @if($blog->status === 'published')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                            {{__('Published')}}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                            {{__('Draft')}}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ $blog->published_at ? $blog->published_at->format('M d, Y') : '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end text-end space-x-5">
                                        <x-form.button-edit route="{{ route('admin.blog.edit', $blog->id) }}"/>
                                        <x-form.button-delete route="{{ route('admin.blog.destroy', $blog->id) }}"/>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    {{__('No blogs found. Create your first blog post!')}}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                
                @if($blogs->hasPages())
                    <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                        {{ $blogs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

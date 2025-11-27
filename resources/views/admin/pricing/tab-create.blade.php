@extends('layouts.admin')
@section('content')
    <div class="container max-w-3xl mx-auto w-full">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{__('Create Device Tab')}}</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">{{__('Create a new device category for pricing plans')}}</p>
        </div>

        <form method="post" action="{{ route('admin.pricing.tab.store') }}"
              class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 shadow-sm rounded-xl p-6">
            @csrf

            <div class="mb-5">
                <x-form.label for="name" :value="__('Tab Name')" required/>
                <x-form.input type="text" name="name" placeholder="{{__('e.g., 1 Device, 2 Devices, 3 Devices')}}"
                              value="{{ old('name') }}" required/>
                <x-form.error :messages="$errors->get('name')" class="mt-2"/>
                <div class="text-gray-400 dark:text-gray-400 text-xs mt-2">
                    {{__('This will be displayed as a tab on the pricing page')}}
                </div>
            </div>

            <div class="mb-5">
                <x-form.label for="status" :value="__('Status')" required/>
                <x-form.select name="status">
                    <option value="active" selected>{{__('Active')}}</option>
                    <option value="inactive">{{__('Inactive')}}</option>
                </x-form.select>
                <x-form.error :messages="$errors->get('status')" class="mt-2"/>
            </div>

            <div class="flex items-center justify-between pt-5 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.pricing.index') }}"
                   class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    {{__('Cancel')}}
                </a>
                <x-form.primary>
                    <x-ui.icon name="check" class="w-5 h-5 mr-2"/>
                    {{__('Create Tab')}}
                </x-form.primary>
            </div>
        </form>
    </div>
@endsection

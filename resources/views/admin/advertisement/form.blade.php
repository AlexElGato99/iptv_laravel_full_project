@extends('layouts.admin')
@section('content')
    <div class="max-w-2xl mx-auto w-full">
        <!-- Grid -->
        <x-form.layout>
            <!-- End Grid -->
            <form method="post">
                @csrf
                @if(empty($listing->id))
                    <div class="mb-5">
                        <x-form.label for="name" :value="__('Title')"/>
                        <x-form.input id="name" class="block mt-1 w-full" type="text" name="name"
                                      value="{{ old('name', isset($listing) ? $listing->name : '') }}"
                                      required placeholder="{{__('Title')}}"/>
                        <x-form.error :messages="$errors->get('name')" class="mt-2"/>
                    </div>
                @elseif($listing->id)
                    <div class="mb-5">
                        <x-form.label for="name" :value="__('Title')"/>
                        <x-form.input id="name" class="block mt-1 w-full" type="text" name="name"
                                      value="{{ old('name', isset($listing) ? $listing->name : '') }}"
                                      disabled="" placeholder="{{__('Title')}}"/>
                        <x-form.error :messages="$errors->get('name')" class="mt-2"/>
                    </div>
                @endif
                <div class="mb-5">
                    <x-form.label for="placement" :value="__('Page Placement')"/>
                    <x-form.select name="placement" id="placement">
                        <option value="home" @if(isset($listing->placement) AND $listing->placement == 'home') selected @endif>{{__('Home Page')}}</option>
                        <option value="pricing" @if(isset($listing->placement) AND $listing->placement == 'pricing') selected @endif>{{__('Pricing/Subscription Page')}}</option>
                        <option value="channels" @if(isset($listing->placement) AND $listing->placement == 'channels') selected @endif>{{__('Channels Page')}}</option>
                        <option value="other" @if(isset($listing->placement) AND $listing->placement == 'other') selected @endif>{{__('Other Pages')}}</option>
                    </x-form.select>
                    <x-form.error :messages="$errors->get('placement')" class="mt-2"/>
                </div>
                <div class="mb-5">
                    <x-form.label for="position" :value="__('Display Order')"/>
                    <x-form.input id="position" class="block mt-1 w-full" type="number" name="position"
                                  value="{{ old('position', isset($listing) ? $listing->position : 1) }}"
                                  min="1" placeholder="{{__('Position (1 = First)')}}"/>
                    <x-form.error :messages="$errors->get('position')" class="mt-2"/>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{__('Lower numbers appear first. Use this to control the order of ads on the same page.')}}</p>
                </div>
                <div class="mb-5">
                    <x-form.label for="body" :value="__('Advertisement Code')"/>
                    <x-form.textarea name="body" placeholder="{{__('Paste your ad code here (Google AdSense, Banner HTML, etc.)')}}"
                                     rows="5">{{ old('body', isset($listing) ? $listing->body : '') }}</x-form.textarea>
                    <x-form.error :messages="$errors->get('body')" class="mt-2"/>
                </div>
                <div class="mb-5">
                    <x-form.label for="status" :value="__('Status')"/>
                    <x-form.select name="status" x-model="status" id="status">
                        <option value="publish" @if(isset($listing->status) AND $listing->status == 'publish')
                            {{'selected'}}
                            @endif>{{__('Publish')}}</option>
                        <option value="draft" @if(isset($listing->status) AND $listing->status == 'draft')
                            {{'selected'}}
                            @endif>{{__('Draft')}}</option>
                    </x-form.select>
                    <x-form.error :messages="$errors->get('status')" class="mt-2"/>
                </div>
                <x-form.primary class="w-full">{{__('Save change')}}</x-form.primary>
            </form>
        </x-form.layout>
    </div>
@endsection

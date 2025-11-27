<div class="grid grid-cols-1 lg:grid-cols-12 gap-x-10 gap-y-2">
    <div class="lg:col-span-12">
        <div class="mb-5">
            <x-form.label for="site_name" :value="__('Site name')"/>
            <x-form.input id="site_name" name="site_name" type="text" class="mt-1 block w-full"
                          value="{{ old('site_name', config('settings.site_name')) }}"
                          placeholder="{{__('Site name')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('site_name')"/>
        </div>
    </div>
    <div class="lg:col-span-12">
        <div class="mb-5">
            <x-form.label for="site_about" :value="__('Site about')"/>
            <x-form.input id="site_about" name="site_about" type="text" class="mt-1 block w-full"
                          value="{{ old('site_about', config('settings.site_about')) }}"
                          placeholder="{{__('Site about')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('site_about')"/>
        </div>
    </div>
    <div class="lg:col-span-12">
        <div class="mb-5">
            <x-form.label for="whatsapp_number" :value="__('WhatsApp Number')"/>
            <x-form.input id="whatsapp_number" name="whatsapp_number" type="text" class="mt-1 block w-full"
                          value="{{ old('whatsapp_number', config('settings.whatsapp_number')) }}"
                          placeholder="{{__('1234567890')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('whatsapp_number')"/>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{__('Enter phone number with country code (without + or spaces)')}}</p>
        </div>
    </div>
    <div class="lg:col-span-12">
        <div class="mb-5">
            <x-form.label for="language" :value="__('Language')"/>
            <x-form.select name="language">
                @foreach($languages as $language)
                    <option value="{{$language->code}}" @if(config('settings.language') == $language->code)
                        {{'selected'}}
                        @endif>{{$language->name}}</option>
                @endforeach
            </x-form.select>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="logo" :value="__('Logo')"/>
            <x-form.file id="logo" name="logo" type="file" class="mt-1 block w-full" placeholder="{{__('logo')}}"/>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="favicon" :value="__('Favicon')"/>
            <x-form.file id="favicon" name="favicon" type="file" class="mt-1 block w-full"
                         placeholder="{{__('Favicon')}}"/>
        </div>
    </div>
    <div class="lg:col-span-12">
        <hr class="my-6 border-gray-100 dark:border-gray-800">
    </div>
    <div class="lg:col-span-12">
        <div class="mb-5">
            <x-form.label for="custom_code" :value="__('Custom code')"/>
            <x-form.textarea name="custom_code"
                             placeholder="{{__('Custom code')}}">{{old('custom_code', config('settings.custom_code'))}}</x-form.textarea>
        </div>
    </div>

    <div class="lg:col-span-4">
        <div class="mb-5">
            <x-form.label for="user_register" :value="__('Registration')"/>
            <div class="flex items-center space-x-4">
                <x-form.switch type="checkbox" id="register" name="register" value="disable"
                               :checked="config('settings.register') == 'disable' ? true : false"/>
                <x-form.label for="register" class="lg:mb-0 cursor-pointer font-normal"
                              :value="__('Disable user registration')"/>
            </div>
        </div>
    </div>
    <div class="lg:col-span-4">
        <div class="mb-5">
            <x-form.label for="cookie" :value="__('Cookie Policy')"/>
            <div class="flex items-center space-x-4">
                <x-form.switch type="checkbox" id="cookie" name="cookie" value="active"
                               :checked="config('settings.cookie') == 'active' ? true : false"/>
                <x-form.label for="cookie" class="lg:mb-0 cursor-pointer font-normal"
                              :value="__('Show Cookie Policy')"/>
            </div>
        </div>
    </div>
    <div class="lg:col-span-12">
        <div class="mb-5">
            <x-form.label for="terms_url" :value="__('Terms of service URL')"/>
            <x-form.input id="terms_url" name="terms_url" type="text" class="mt-1 block w-full"
                          value="{{ old('terms_url', config('settings.terms_url')) }}"
                          placeholder="{{__('https://')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('terms_url')"/>
        </div>
    </div>
    <div class="lg:col-span-4">
        <div class="mb-5">
            <x-form.label for="privacy_url" :value="__('Privacy policy URL')"/>
            <x-form.input id="privacy_url" name="privacy_url" type="text" class="mt-1 block w-full"
                          value="{{ old('privacy_url', config('settings.privacy_url')) }}"
                          placeholder="{{__('https://')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('privacy_url')"/>
        </div>
    </div>
    <div class="lg:col-span-4">
        <div class="mb-5">
            <x-form.label for="cookie_url" :value="__('Cookie policy URL')"/>
            <x-form.input id="cookie_url" name="cookie_url" type="text" class="mt-1 block w-full"
                          value="{{ old('cookie_url', config('settings.cookie_url')) }}"
                          placeholder="{{__('https://')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('cookie_url')"/>
        </div>
    </div>

    <div class="lg:col-span-12">
        <hr class="my-6 border-gray-100 dark:border-gray-800">
    </div>
    <div class="lg:col-span-3">
        <div class="mb-5">
            <x-form.label for="facebook" :value="__('Facebook')"/>
            <x-form.input id="facebook" name="facebook" type="text" class="mt-1 block w-full"
                          value="{{ old('facebook', config('settings.facebook')) }}"
                          placeholder="{{__('https://')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('facebook')"/>
        </div>
    </div>
    <div class="lg:col-span-3">
        <div class="mb-5">
            <x-form.label for="twitter" :value="__('Twitter')"/>
            <x-form.input id="twitter" name="twitter" type="text" class="mt-1 block w-full"
                          value="{{ old('twitter', config('settings.twitter')) }}"
                          placeholder="{{__('https://')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('twitter')"/>
        </div>
    </div>
    <div class="lg:col-span-3">
        <div class="mb-5">
            <x-form.label for="instagram" :value="__('Instagram')"/>
            <x-form.input id="instagram" name="instagram" type="text" class="mt-1 block w-full"
                          value="{{ old('instagram', config('settings.instagram')) }}"
                          placeholder="{{__('https://')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('instagram')"/>
        </div>
    </div>
    <div class="lg:col-span-3">
        <div class="mb-5">
            <x-form.label for="youtube" :value="__('Youtube')"/>
            <x-form.input id="youtube" name="youtube" type="text" class="mt-1 block w-full"
                          value="{{ old('youtube', config('settings.youtube')) }}"
                          placeholder="{{__('https://')}}"/>
            <x-form.error class="mt-2" :messages="$errors->get('youtube')"/>
        </div>
    </div>
</div>

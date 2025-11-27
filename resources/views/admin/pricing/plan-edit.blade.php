@extends('layouts.admin')
@section('content')
    <div class="container max-w-4xl mx-auto w-full">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{__('Edit Pricing Plan')}}</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">
                {{__('Update plan in')}} <span class="font-medium">{{ $pricingPlan->tab->name }}</span>
            </p>
        </div>

        <form method="post" action="{{ route('admin.pricing.plan.update', $pricingPlan->id) }}"
              class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 shadow-sm rounded-xl p-6">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
                <div>
                    <x-form.label for="name" :value="__('Plan Name')" required/>
                    <x-form.input type="text" name="name" placeholder="{{__('e.g., 1 Month, 3 Months, 6 Months')}}"
                                  value="{{ old('name', $pricingPlan->name) }}" required/>
                    <x-form.error :messages="$errors->get('name')" class="mt-2"/>
                </div>

                <div>
                    <x-form.label for="duration_months" :value="__('Duration (Months)')" required/>
                    <x-form.input type="number" name="duration_months" min="1" placeholder="{{__('e.g., 1, 3, 6, 12')}}"
                                  value="{{ old('duration_months', $pricingPlan->duration_months) }}" required/>
                    <x-form.error :messages="$errors->get('duration_months')" class="mt-2"/>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
                <div>
                    <x-form.label for="price" :value="__('Price')" required/>
                    <x-form.input type="number" step="0.01" name="price" placeholder="{{__('e.g., 9.99')}}"
                                  value="{{ old('price', $pricingPlan->price) }}" required/>
                    <x-form.error :messages="$errors->get('price')" class="mt-2"/>
                </div>

                <div>
                    <x-form.label for="currency" :value="__('Currency')" required/>
                    <x-form.select name="currency">
                        <option value="$" {{ old('currency', $pricingPlan->currency) === '$' ? 'selected' : '' }}>$ (USD)</option>
                        <option value="€" {{ old('currency', $pricingPlan->currency) === '€' ? 'selected' : '' }}>€ (EUR)</option>
                        <option value="£" {{ old('currency', $pricingPlan->currency) === '£' ? 'selected' : '' }}>£ (GBP)</option>
                        <option value="د.إ" {{ old('currency', $pricingPlan->currency) === 'د.إ' ? 'selected' : '' }}>د.إ (AED)</option>
                    </x-form.select>
                    <x-form.error :messages="$errors->get('currency')" class="mt-2"/>
                </div>

                <div>
                    <x-form.label for="discount_percentage" :value="__('Discount %')"/>
                    <x-form.input type="number" step="0.01" name="discount_percentage" min="0" max="100"
                                  placeholder="{{__('Optional')}}" value="{{ old('discount_percentage', $pricingPlan->discount_percentage) }}"/>
                    <x-form.error :messages="$errors->get('discount_percentage')" class="mt-2"/>
                </div>
            </div>

            <div class="mb-5 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <h3 class="font-medium text-gray-900 dark:text-white mb-3">{{__('Checkout Settings')}}</h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <div>
                        <x-form.label for="checkout_type" :value="__('Checkout Type')" required/>
                        <x-form.select name="checkout_type" id="checkout_type" onchange="toggleCheckoutValue()">
                            <option value="whatsapp" {{ old('checkout_type', $pricingPlan->checkout_type) === 'whatsapp' ? 'selected' : '' }}>
                                {{__('WhatsApp')}}
                            </option>
                            <option value="stripe" {{ old('checkout_type', $pricingPlan->checkout_type) === 'stripe' ? 'selected' : '' }}>
                                {{__('Stripe Payment')}}
                            </option>
                            <option value="paypal" {{ old('checkout_type', $pricingPlan->checkout_type) === 'paypal' ? 'selected' : '' }}>
                                {{__('PayPal Payment')}}
                            </option>
                            <option value="transfer" {{ old('checkout_type', $pricingPlan->checkout_type) === 'transfer' ? 'selected' : '' }}>
                                {{__('Direct Transfer')}}
                            </option>
                            <option value="link" {{ old('checkout_type', $pricingPlan->checkout_type) === 'link' ? 'selected' : '' }}>
                                {{__('Custom Link')}}
                            </option>
                        </x-form.select>
                        <x-form.error :messages="$errors->get('checkout_type')" class="mt-2"/>
                        <div class="text-gray-400 dark:text-gray-400 text-xs mt-1" id="checkout_help">
                            @if($pricingPlan->checkout_type === 'whatsapp')
                                {{__('WhatsApp will use the number from General Settings')}}
                            @else
                                {{__('Enter the full URL for external checkout')}}
                            @endif
                        </div>
                    </div>

                    <div id="checkout_value_container" style="display: {{ old('checkout_type', $pricingPlan->checkout_type) === 'link' ? 'block' : 'none' }};">
                        <x-form.label for="checkout_value" :value="__('Custom Link')"/>
                        <x-form.input type="text" name="checkout_value" id="checkout_value"
                                      placeholder="{{__('e.g., https://...')}}"
                                      value="{{ old('checkout_value', $pricingPlan->checkout_type === 'link' ? $pricingPlan->checkout_value : '') }}"/>
                        <x-form.error :messages="$errors->get('checkout_value')" class="mt-2"/>
                        <div class="text-gray-400 dark:text-gray-400 text-xs mt-1">
                            {{__('Enter the full URL where customers will be redirected')}}
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                    <x-form.label :value="__('Plan Features')" required/>
                    <button type="button" onclick="addFeature()"
                            class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-white rounded-lg transition-colors shadow-sm hover:shadow-md w-full sm:w-auto"
                            style="background-color: var(--theme-color);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'" onmouseout="this.style.backgroundColor='var(--theme-color)'">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        {{__('Add Feature')}}
                    </button>
                </div>
                <div id="features-container" class="space-y-2">
                    @if($pricingPlan->features->count() > 0)
                        @foreach($pricingPlan->features as $feature)
                            <div class="flex items-center space-x-2 feature-row">
                                <x-form.input type="text" name="features[]" value="{{ $feature->feature_text }}"
                                              placeholder="{{__('e.g., Full HD Quality')}}" class="flex-1"/>
                                <button type="button" onclick="removeFeature(this)"
                                        class="px-3 py-2 text-red-600 hover:text-red-700 dark:text-red-400">
                                    <x-ui.icon name="trash" class="w-5 h-5"/>
                                </button>
                            </div>
                        @endforeach
                    @else
                        <div class="flex items-center space-x-2 feature-row">
                            <x-form.input type="text" name="features[]" placeholder="{{__('e.g., Full HD Quality')}}"
                                          class="flex-1"/>
                            <button type="button" onclick="removeFeature(this)"
                                    class="px-3 py-2 text-red-600 hover:text-red-700 dark:text-red-400">
                                <x-ui.icon name="trash" class="w-5 h-5"/>
                            </button>
                        </div>
                    @endif
                </div>
                <x-form.error :messages="$errors->get('features')" class="mt-2"/>
                <div class="text-gray-400 dark:text-gray-400 text-xs mt-2">
                    {{__('Add features that customers will get with this plan')}}
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
                <div class="lg:col-span-2">
                    <x-form.label for="popular_badge" :value="__('Popular Badge Text (Optional)')"/>
                    <x-form.input type="text" name="popular_badge" placeholder="{{__('e.g., Popular, Best Value, Most Loved, etc.')}}"
                                  value="{{ old('popular_badge', $pricingPlan->popular_badge) }}" maxlength="50"/>
                    <x-form.error :messages="$errors->get('popular_badge')" class="mt-2"/>
                    <div class="text-gray-400 dark:text-gray-400 text-xs mt-1">
                        {{__('Leave empty to hide badge. Enter custom text like "Popular", "Best Value", etc.')}}
                    </div>
                </div>

                <div>
                    <x-form.label for="sorting" :value="__('Sort Order')"/>
                    <x-form.input type="number" name="sorting" value="{{ old('sorting', $pricingPlan->sorting) }}"/>
                    <x-form.error :messages="$errors->get('sorting')" class="mt-2"/>
                </div>

                <div>
                    <x-form.label for="status" :value="__('Status')" required/>
                    <x-form.select name="status">
                        <option value="active" {{ old('status', $pricingPlan->status) === 'active' ? 'selected' : '' }}>{{__('Active')}}</option>
                        <option value="inactive" {{ old('status', $pricingPlan->status) === 'inactive' ? 'selected' : '' }}>{{__('Inactive')}}</option>
                    </x-form.select>
                    <x-form.error :messages="$errors->get('status')" class="mt-2"/>
                </div>
            </div>

            <div class="flex items-center justify-between pt-5 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.pricing.index') }}"
                   class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    {{__('Cancel')}}
                </a>
                <x-form.primary>
                    <x-ui.icon name="check" class="w-5 h-5 mr-2"/>
                    {{__('Update Plan')}}
                </x-form.primary>
            </div>
        </form>
    </div>

    <script>
        function addFeature() {
            const container = document.getElementById('features-container');
            const newRow = document.createElement('div');
            newRow.className = 'flex items-center space-x-2 feature-row';
            newRow.innerHTML = `
                <input type="text" name="features[]" placeholder="{{__('e.g., Full HD Quality')}}"
                       class="flex-1 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"/>
                <button type="button" onclick="removeFeature(this)"
                        class="px-3 py-2 text-red-600 hover:text-red-700 dark:text-red-400">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </button>
            `;
            container.appendChild(newRow);
        }

        function removeFeature(button) {
            const container = document.getElementById('features-container');
            if (container.children.length > 1) {
                button.closest('.feature-row').remove();
            }
        }

        function toggleCheckoutValue() {
            const checkoutType = document.getElementById('checkout_type').value;
            const checkoutHelp = document.getElementById('checkout_help');
            const checkoutValueContainer = document.getElementById('checkout_value_container');
            const checkoutInput = document.getElementById('checkout_value');
            
            if (checkoutType === 'whatsapp') {
                checkoutHelp.textContent = "{{__('WhatsApp will use the number from General Settings')}}";
                checkoutValueContainer.style.display = 'none';
                checkoutInput.required = false;
            } else if (checkoutType === 'stripe') {
                checkoutHelp.textContent = "{{__('Customers will be redirected to Stripe payment gateway')}}";
                checkoutValueContainer.style.display = 'none';
                checkoutInput.required = false;
            } else if (checkoutType === 'paypal') {
                checkoutHelp.textContent = "{{__('Customers will be redirected to PayPal payment gateway')}}";
                checkoutValueContainer.style.display = 'none';
                checkoutInput.required = false;
            } else if (checkoutType === 'transfer') {
                checkoutHelp.textContent = "{{__('Customers will see direct bank transfer instructions')}}";
                checkoutValueContainer.style.display = 'none';
                checkoutInput.required = false;
            } else {
                checkoutHelp.textContent = "{{__('Enter the full URL for external checkout')}}";
                checkoutValueContainer.style.display = 'block';
                checkoutInput.required = true;
            }
        }
    </script>
@endsection

<?php $__env->startSection('content'); ?>
    <div class="bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                    <?php echo e(__('Choose Your Perfect Plan')); ?>

                </h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    <?php echo e(__('Flexible pricing for every need. Cancel anytime with full money-back guarantee.')); ?>

                </p>
            </div>

            <!-- Advertisement Placement 1 -->
            <?php echo $__env->make('partials.ads-placement', ['placement' => 'pricing'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if($pricingTabs->count() > 0): ?>
                <!-- Device Tabs -->
                <div class="mb-16" x-data="{ activeTab: '<?php echo e($pricingTabs->first()->slug); ?>' }">
                    <div class="flex flex-wrap justify-center gap-3 mb-10">
                        <?php $__currentLoopData = $pricingTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button @click="activeTab = '<?php echo e($tab->slug); ?>'"
                                    :class="activeTab === '<?php echo e($tab->slug); ?>' ? 'text-white shadow-2xl scale-105' : 'bg-gray-800/50 backdrop-blur-sm text-gray-300 hover:bg-gray-800 hover:text-white border-gray-700'"
                                    :style="activeTab === '<?php echo e($tab->slug); ?>' ? 'background-color: var(--theme-color); border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.5);' : ''"
                                    class="group px-5 py-3 rounded-xl font-semibold text-base transition-all duration-300 transform hover:scale-105 border-2">
                                <div class="flex items-center space-x-2.5">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L7.586 10 5.293 7.707a1 1 0 010-1.414zM11 12a1 1 0 100 2h3a1 1 0 100-2h-3z"/>
                                    </svg>
                                    <span><?php echo e($tab->name); ?></span>
                                </div>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <!-- Plans for each tab -->
                    <?php $__currentLoopData = $pricingTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div x-show="activeTab === '<?php echo e($tab->slug); ?>'"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 transform translate-y-4"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             class="max-w-7xl mx-auto">
                            
                            <?php if($tab->activePlans->count() > 0): ?>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 px-8 md:px-16">
                                    <?php $__currentLoopData = $tab->activePlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="relative group">
                                            <!-- Glow Effect -->
                                            <div class="absolute -inset-1 bg-gradient-to-r <?php echo e($plan->popular_badge ? 'from-gray-700 to-gray-800' : 'from-gray-700 to-gray-800'); ?> rounded-[2rem] blur-xl opacity-30 group-hover:opacity-75 transition-all duration-500" <?php if($plan->popular_badge): ?> style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));" <?php endif; ?>></div>
                                            
                                            <div class="relative bg-gradient-to-br from-gray-800 via-gray-900 to-gray-800 rounded-[2rem] p-5 border-2 <?php echo e($plan->popular_badge ? 'transform scale-105' : 'border-gray-700/50'); ?> hover:shadow-2xl hover:scale-105 transition-all duration-500 h-full flex flex-col backdrop-blur-sm" <?php if($plan->popular_badge): ?> style="border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.2);" <?php endif; ?> style="border-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.3);">
                                                
                                                <!-- Popular Badge -->
                                                <?php if($plan->popular_badge): ?>
                                                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 z-10">
                                                        <span class="inline-flex items-center text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase shadow-xl ring-2 ring-white/20" style="background: linear-gradient(135deg, var(--theme-color), var(--theme-color-hover)); box-shadow: 0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.5);">
                                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                            <?php echo e($plan->popular_badge); ?>

                                                        </span>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Plan Header -->
                                                <div class="text-center mb-5 pt-2">
                                                    <h3 class="text-lg font-bold text-white mb-2.5"><?php echo e($plan->name); ?></h3>
                                                    <div class="mb-1.5">
                                                        <span class="text-4xl font-extrabold text-theme" style="color: var(--theme-color);"><?php echo e($plan->currency); ?><?php echo e(number_format($plan->price, 0)); ?></span>
                                                        <?php if(fmod($plan->price, 1) != 0): ?>
                                                            <span class="text-lg text-theme" style="color: var(--theme-color);">.<?php echo e(str_pad(explode('.', number_format($plan->price, 2))[1], 2, '0')); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <p class="text-gray-400 text-sm">
                                                        <?php echo e($plan->duration_months); ?> <?php echo e($plan->duration_months == 1 ? __('Month') : __('Months')); ?>

                                                    </p>
                                                    
                                                    <?php if($plan->discount_percentage): ?>
                                                        <div class="mt-2.5">
                                                            <span class="inline-flex items-center bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-1 rounded-full font-bold border border-emerald-500/30">
                                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                                </svg>
                                                                <?php echo e(__('Save')); ?> <?php echo e($plan->discount_percentage); ?>%
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Features -->
                                                <ul class="space-y-2.5 mb-5 flex-grow">
                                                    <?php $__currentLoopData = $plan->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li class="flex items-start text-gray-300">
                                                            <svg class="w-4 h-4 text-emerald-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span class="leading-snug text-xs font-medium"><?php echo e($feature->feature_text); ?></span>
                                                        </li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>

                                                <!-- Subscribe Button -->
                                                <?php if(Auth::user()->plan_id == $plan->id): ?>
                                                    <div class="flex justify-center">
                                                        <button disabled
                                                           class="inline-flex items-center justify-center px-6 py-2.5 rounded-lg font-semibold text-sm bg-gray-700 text-gray-400 cursor-not-allowed opacity-60">
                                                            <?php echo e(__('Current Plan')); ?>

                                                        </button>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="flex justify-center">
                                                        <a href="<?php echo e($plan->checkout_url); ?>" 
                                                           target="_blank"
                                                           class="inline-flex items-center justify-center px-6 py-2.5 rounded-lg font-semibold text-sm transition-all duration-500 transform hover:scale-110 <?php echo e($plan->popular_badge ? 'text-white shadow-2xl' : 'bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-white shadow-xl hover:shadow-2xl'); ?>" <?php if($plan->popular_badge): ?> style="background-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'; this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.8)';" onmouseout="this.style.backgroundColor='var(--theme-color)'; this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6)';" <?php endif; ?>>
                                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                            </svg>
                                                            <?php echo e(__('Buy Now')); ?>

                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-20">
                                    <div class="bg-gray-800/30 backdrop-blur-sm rounded-[2rem] border-2 border-gray-700 p-12 max-w-md mx-auto">
                                        <svg class="w-20 h-20 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                        </svg>
                                        <p class="text-gray-400 text-lg"><?php echo e(__('No plans available for this device category.')); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Advertisement Placement 2 -->
                <?php echo $__env->make('partials.ads-placement', ['placement' => 'pricing'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <!-- Trust Badges -->
                <div class="mt-20">
                    <h3 class="text-center text-2xl font-bold bg-gradient-to-r bg-clip-text text-transparent mb-10" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);"><?php echo e(__('Why Choose Us?')); ?></h3>
                    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        <!-- Secure Payment -->
                        <div class="group relative">
                            <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color-lighter));"></div>
                            <div class="relative bg-white dark:bg-gray-900 rounded-3xl p-8 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform hover:scale-105 shadow-sm h-full flex flex-col items-center text-center"
                                 onmouseover="this.style.borderColor='var(--theme-color)';this.style.boxShadow='0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.3)';this.querySelector('h4').style.color='var(--theme-color)'"
                                 onmouseout="this.style.borderColor='';this.style.boxShadow='';this.querySelector('h4').style.color=''">
                                <div class="mb-6 relative">
                                    <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                        <div class="w-20 h-20 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url(<?php echo e(asset('static/img/icons/003-verified.svg')); ?>) no-repeat center; mask: url(<?php echo e(asset('static/img/icons/003-verified.svg')); ?>) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                    </div>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300"><?php echo e(__('Secure Payment')); ?></h4>
                                <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed"><?php echo e(__('100% secure transactions')); ?></p>
                            </div>
                        </div>
                        
                        <!-- Instant Activation -->
                        <div class="group relative">
                            <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color-lighter));"></div>
                            <div class="relative bg-white dark:bg-gray-900 rounded-3xl p-8 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform hover:scale-105 shadow-sm h-full flex flex-col items-center text-center"
                                 onmouseover="this.style.borderColor='var(--theme-color)';this.style.boxShadow='0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.3)';this.querySelector('h4').style.color='var(--theme-color)'"
                                 onmouseout="this.style.borderColor='';this.style.boxShadow='';this.querySelector('h4').style.color=''">
                                <div class="mb-6 relative">
                                    <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                        <div class="w-20 h-20 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url(<?php echo e(asset('static/img/icons/001-live.svg')); ?>) no-repeat center; mask: url(<?php echo e(asset('static/img/icons/001-live.svg')); ?>) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                    </div>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300"><?php echo e(__('Instant Activation')); ?></h4>
                                <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed"><?php echo e(__('Start watching immediately')); ?></p>
                            </div>
                        </div>
                        
                        <!-- 24/7 Support -->
                        <div class="group relative">
                            <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color-lighter));"></div>
                            <div class="relative bg-white dark:bg-gray-900 rounded-3xl p-8 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform hover:scale-105 shadow-sm h-full flex flex-col items-center text-center"
                                 onmouseover="this.style.borderColor='var(--theme-color)';this.style.boxShadow='0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.3)';this.querySelector('h4').style.color='var(--theme-color)'"
                                 onmouseout="this.style.borderColor='';this.style.boxShadow='';this.querySelector('h4').style.color=''">
                                <div class="mb-6 relative">
                                    <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                        <div class="w-20 h-20 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url(<?php echo e(asset('static/img/icons/005-customer-support.svg')); ?>) no-repeat center; mask: url(<?php echo e(asset('static/img/icons/005-customer-support.svg')); ?>) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                    </div>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300"><?php echo e(__('24/7 Support')); ?></h4>
                                <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed"><?php echo e(__('Always here to help you')); ?></p>
                            </div>
                        </div>
                        
                        <!-- Money Back -->
                        <div class="group relative">
                            <div class="absolute -inset-1 rounded-3xl blur-xl opacity-0 group-hover:opacity-0 transition-all duration-500" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color-lighter));"></div>
                            <div class="relative bg-white dark:bg-gray-900 rounded-3xl p-8 border border-gray-200 dark:border-gray-800 transition-all duration-500 transform hover:scale-105 shadow-sm h-full flex flex-col items-center text-center"
                                 onmouseover="this.style.borderColor='var(--theme-color)';this.style.boxShadow='0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.3)';this.querySelector('h4').style.color='var(--theme-color)'"
                                 onmouseout="this.style.borderColor='';this.style.boxShadow='';this.querySelector('h4').style.color=''">
                                <div class="mb-6 relative">
                                    <div class="relative transform group-hover:rotate-6 transition-all duration-500">
                                        <div class="w-20 h-20 group-hover:scale-110 transition-transform duration-500" style="-webkit-mask: url(<?php echo e(asset('static/img/icons/004-refund.svg')); ?>) no-repeat center; mask: url(<?php echo e(asset('static/img/icons/004-refund.svg')); ?>) no-repeat center; -webkit-mask-size: contain; mask-size: contain; background-color: var(--icon-color);"></div>
                                    </div>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300"><?php echo e(__('Money Back')); ?></h4>
                                <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed"><?php echo e(__('30-day guarantee')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-20">
                    <div class="bg-gray-800/30 backdrop-blur-sm rounded-[2rem] border-2 border-gray-700 p-16 max-w-lg mx-auto">
                        <svg class="w-24 h-24 text-gray-600 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-3xl font-bold text-white mb-4"><?php echo e(__('Pricing Coming Soon')); ?></h3>
                        <p class="text-gray-400 text-lg"><?php echo e(__('We are preparing our pricing plans. Please check back later.')); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/subscription/index.blade.php ENDPATH**/ ?>
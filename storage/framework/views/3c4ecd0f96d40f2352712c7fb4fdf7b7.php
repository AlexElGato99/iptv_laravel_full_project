
<?php $__env->startSection('content'); ?>

    <div class="container-fluid mt-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-theme">
                    <?php echo e(__('Setup Tutorials')); ?>

                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    <?php echo e(__('Follow our step-by-step guides to setup IPTV on your device')); ?>

                </p>
            </div>

            <?php if($tutorials->count() > 0): ?>
                <!-- Tabs -->
                <div class="mb-8" x-data="{ activeTab: '<?php echo e($tutorials->first()->slug); ?>' }">
                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200 dark:border-gray-800 overflow-x-auto scrollbar-none">
                        <nav class="-mb-px flex justify-center space-x-8 px-2" aria-label="Tabs">
                            <?php $__currentLoopData = $tutorials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tutorial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button
                                    @click="activeTab = '<?php echo e($tutorial->slug); ?>'"
                                    :class="activeTab === '<?php echo e($tutorial->slug); ?>' ? 'border-theme text-theme' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200 flex items-center space-x-2">
                                    <?php if($tutorial->icon_image): ?>
                                        <img src="<?php echo e(Storage::url($tutorial->icon_image)); ?>" alt="<?php echo e($tutorial->name); ?>" class="w-6 h-6 object-contain" style="filter: brightness(0) invert(1);">
                                    <?php elseif($tutorial->icon): ?>
                                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => ''.e($tutorial->icon).'','class' => 'w-6 h-6','style' => 'color: #ffffff; fill: #ffffff; stroke: #ffffff;']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($tutorial->icon).'','class' => 'w-6 h-6','style' => 'color: #ffffff; fill: #ffffff; stroke: #ffffff;']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                                    <?php endif; ?>
                                    <span><?php echo e($tutorial->name); ?></span>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="mt-8">
                        <?php $__currentLoopData = $tutorials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tutorial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div
                                x-show="activeTab === '<?php echo e($tutorial->slug); ?>'"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform translate-y-4"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                class="space-y-6">
                                
                                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-800">
                                    <div class="px-6 py-4" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));">
                                        <h2 class="text-2xl font-bold text-white flex items-center justify-center space-x-3">
                                            <?php if($tutorial->icon_image): ?>
                                                <img src="<?php echo e(Storage::url($tutorial->icon_image)); ?>" alt="<?php echo e($tutorial->name); ?>" class="w-8 h-8 object-contain" style="filter: brightness(0) invert(1);">
                                            <?php elseif($tutorial->icon): ?>
                                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => ''.e($tutorial->icon).'','class' => 'w-8 h-8','style' => 'color: #ffffff; fill: #ffffff; stroke: #ffffff;']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($tutorial->icon).'','class' => 'w-8 h-8','style' => 'color: #ffffff; fill: #ffffff; stroke: #ffffff;']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                                            <?php endif; ?>
                                            <span><?php echo e($tutorial->name); ?> <?php echo e(__('Setup Guide')); ?></span>
                                        </h2>
                                    </div>

                                    <div class="p-6 space-y-8">
                                        <?php if($tutorial->steps->count() > 0): ?>
                                            <?php $__currentLoopData = $tutorial->steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="text-center">
                                                    <!-- Step Number -->
                                                    <div class="flex justify-center mb-4">
                                                        <div class="flex items-center justify-center w-12 h-12 rounded-full font-bold text-lg" style="background-color: rgb(var(--theme-color-rgb) / 0.1); color: var(--theme-color);">
                                                            <?php echo e($step->step_number); ?>

                                                        </div>
                                                    </div>

                                                    <!-- Step Content -->
                                                    <div class="max-w-3xl mx-auto">
                                                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">
                                                            <?php echo e($step->title); ?>

                                                        </h3>
                                                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-6">
                                                            <?php echo e($step->content); ?>

                                                        </p>
                                                        <?php if($step->image): ?>
                                                            <div class="mt-4 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 max-w-2xl mx-auto">
                                                                <img src="<?php echo e(asset('storage/' . $step->image)); ?>" 
                                                                     alt="<?php echo e($step->title); ?>" 
                                                                     class="w-full h-auto">
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <?php if(!$loop->last): ?>
                                                    <div class="flex justify-center">
                                                        <div class="w-px border-l-2 border-gray-200 dark:border-gray-700 h-8"></div>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <div class="text-center py-12">
                                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                <p class="text-gray-500 dark:text-gray-400"><?php echo e(__('No steps available yet')); ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-16">
                    <svg class="w-20 h-20 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">
                        <?php echo e(__('No Tutorials Available')); ?>

                    </h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        <?php echo e(__('Tutorials are being prepared. Please check back later.')); ?>

                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/tutorial/index.blade.php ENDPATH**/ ?>
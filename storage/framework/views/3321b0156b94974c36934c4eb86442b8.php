<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="mb-6 grid grid-cols-1 lg:grid-cols-4 gap-5">

            <!-- Card -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-1">
                <div class="px-6 py-5 flex gap-x-6">
                    <div
                        class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'user-report','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user-report','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Live Visitors')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['liveVisitors'] ?? 0); ?>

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
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'chart-up','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chart-up','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Today\'s Visitors')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['todayVisitors'] ?? 0); ?>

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
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'chart-doth','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chart-doth','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Last 7 Days')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['last7Days'] ?? 0); ?>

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
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'refresh-2','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'refresh-2','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Total Users')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['user']); ?>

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
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'calendar','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'calendar','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Year to Date')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['yearToDate'] ?? 0); ?>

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
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'clock','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Last Year')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['lastYear'] ?? 0); ?>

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
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'server','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'server','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Lifetime Visitors')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['lifetimeVisitors'] ?? 0); ?>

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
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'chart-up','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chart-up','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">
                            <?php echo e(__('Last 30 Days')); ?>

                        </p>
                        <div class="flex items-center gap-x-2">
                            <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                <?php echo e($data['last30Days'] ?? 0); ?>

                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
            <?php if($data['visitors']): ?>
            <div class="lg:col-span-3">
                <div
                    class="border border-gray-200 rounded-xl shadow-sm bg-white  dark:bg-gray-900 dark:border-gray-800 p-6 lg:p-8">
                    <div id="home-chart" class=""></div>

                    <div class="grid grid-cols-1 md:grid-cols-4 lg:gap-x-6 py-1">

                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'chart-doth','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chart-doth','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('Page Views')); ?></div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        <?php echo e($data['pageViews']); ?>

                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'user-report','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user-report','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('Sessions')); ?></div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        <?php echo e($data['sessions']); ?>

                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'refresh-2','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'refresh-2','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('Bounce Rate')); ?></div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        <?php echo e(floor($data['bounceRate']*100).' %'); ?>

                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-x-6">
                            <div
                                class="flex-shrink-0 flex justify-center items-center text-gray-500 rounded-full dark:text-gray-500">
                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'chart-up','class' => 'w-9 h-9','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chart-up','class' => 'w-9 h-9','stroke' => 'currentColor']); ?>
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
                            </div>
                            <div>
                                <div
                                    class="font-medium text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('New Sessions')); ?></div>
                                <div class="flex items-center gap-x-2">
                                    <h3 class="mt-1 text-xl lg:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                        <?php echo e($data['newSessions']); ?>

                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card -->

            <?php if(isset($data['popular'])): ?>
                <div class="bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-4 lg:p-6">
                    <header class="pb-3 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="font-medium text-gray-700 dark:text-gray-200"><?php echo e(__('Most Popular')); ?></h3>
                    </header>
                    <div class="grow pt-3">
                        <div class="flex flex-col h-full">
                            <!-- Card content -->
                            <div class="grow">
                                <ul class="flex justify-between text-xs text-gray-400 space-x-2">
                                    <li><?php echo e(__('Page Url')); ?></li>
                                    <li><?php echo e(__('Pageview')); ?></li>
                                </ul>
                                <?php if(count($data['popular'])>0): ?>
                                    <ul class="space-y-2 text-sm text-gray-700 dark:text-gray-300 mt-3 mb-4 -mx-2">
                                        <?php
                                            $max = $data['popular'][0]['screenPageViews'];
                                        ?>
                                        <?php $__currentLoopData = $data['popular']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <!-- Item -->
                                            <li class="relative px-3 py-1.5">
                                                <div
                                                    class="absolute inset-0 bg-primary-500/10 dark:bg-primary-500/20 rounded-lg"
                                                    aria-hidden="true"
                                                    style="width: <?php echo e(($page['screenPageViews'] / $max) * 100); ?>%;"></div>
                                                <div class="relative flex items-center justify-between space-x-10">
                                                    <a href="<?php echo e('https://'.$page['fullPageUrl']); ?>" target="_blank"
                                                       class="truncate hover:text-primary-500 dark:hover:text-white"><?php echo e($page['fullPageUrl']); ?></a>
                                                    <div
                                                        class="font-medium text-xs"><?php echo e($page['screenPageViews']); ?></div>
                                                </div>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Google Analytics Configuration -->
            <div class="lg:col-span-4 bg-white border shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-6">
                <header class="pb-3 border-b border-gray-100 dark:border-gray-800 mb-4">
                    <h3 class="font-medium text-gray-700 dark:text-gray-200"><?php echo e(__('Google Analytics Configuration')); ?></h3>
                </header>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <?php if(env('GOOGLE_P12') AND env('ANALYTICS_PROPERTY_ID')): ?>
                                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            <?php else: ?>
                                <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <?php if(env('GOOGLE_P12') AND env('ANALYTICS_PROPERTY_ID')): ?>
                                <h4 class="font-medium text-gray-900 dark:text-white mb-1"><?php echo e(__('Analytics Active')); ?></h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(__('Google Analytics is configured and collecting data')); ?></p>
                                <div class="mt-3 space-y-2">
                                    <div class="flex items-center text-sm">
                                        <span class="text-gray-500 dark:text-gray-400 w-32"><?php echo e(__('Property ID')); ?>:</span>
                                        <span class="text-gray-700 dark:text-gray-300 font-mono"><?php echo e(substr(env('ANALYTICS_PROPERTY_ID'), 0, 15)); ?>...</span>
                                    </div>
                                    <div class="flex items-center text-sm">
                                        <span class="text-gray-500 dark:text-gray-400 w-32"><?php echo e(__('Status')); ?>:</span>
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400"><?php echo e(__('Connected')); ?></span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <h4 class="font-medium text-gray-900 dark:text-white mb-1"><?php echo e(__('Analytics Not Configured')); ?></h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3"><?php echo e(__('Configure Google Analytics to track visitor data and insights')); ?></p>
                                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 space-y-2 text-sm">
                                    <p class="text-gray-600 dark:text-gray-400"><?php echo e(__('Required environment variables')); ?>:</p>
                                    <ul class="list-disc list-inside text-gray-500 dark:text-gray-500 space-y-1 ml-2">
                                        <li><code class="px-1.5 py-0.5 bg-gray-200 dark:bg-gray-700 rounded text-xs">GOOGLE_P12</code> - Service account key file path</li>
                                        <li><code class="px-1.5 py-0.5 bg-gray-200 dark:bg-gray-700 rounded text-xs">ANALYTICS_PROPERTY_ID</code> - GA4 property ID</li>
                                    </ul>
                                    <a href="https://analytics.google.com" target="_blank" class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 mt-2">
                                        <span><?php echo e(__('Get started with Google Analytics')); ?></span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <div
                class="hidden lg:flex flex-col bg-white border shadow-sm rounded-xl  dark:bg-gray-900 dark:border-gray-800 dark:text-gray-500 p-6 col-span-full">

                <div class="flex items-center lg:gap-x-3 py-1">

                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'server','class' => 'w-10 h-10 opacity-50 lg:ml-2 mr-4','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'server','class' => 'w-10 h-10 opacity-50 lg:ml-2 mr-4','stroke' => 'currentColor']); ?>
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
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3"><?php echo e(phpversion()); ?></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">php version</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3"><?php echo e(ini_get('allow_url_fopen') ? 'Active' : 'Disable'); ?></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">allow_url_fopen</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3"><?php echo e(extension_loaded('gd') ? 'Active' : 'Disable'); ?></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">gd Image</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3"><?php echo e(extension_loaded('curl') ? 'Active' : 'Disable'); ?></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">Curl</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3"><?php echo e(extension_loaded('mbstring') ? 'Active' : 'Disable'); ?></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">mbstring</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3"><?php echo e(extension_loaded('openssl') ? 'Active' : 'Disable'); ?></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">openssl</div>
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-gray-800 mr-5" aria-hidden="true"></div>
                    <div class="mr-5">
                        <div class="flex items-center">
                            <div
                                class="text-xs font-semibold text-gray-800 dark:text-white mr-3"><?php echo e(extension_loaded('json') ? 'Active' : 'Disable'); ?></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">json</div>
                    </div>
                </div>
            </div>
            <!-- End Card -->
        </div>
    </div>

    <?php $__env->startPush('javascript'); ?>

        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            // Laravel tarafından alınan verileri JavaScript'e aktar
            var newUsersData = <?php echo json_encode($data['visitors'], 15, 512) ?>;
            var labels = <?php echo json_encode($data['date'], 15, 512) ?>;
        </script>
        <script>

            var height = '400';

            var options = {
                series: [{
                    name: '<?php echo e(__('Visitors')); ?>',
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
                colors: ['<?php echo e(config('settings.color') ? config('settings.color') : '#8871FD'); ?>'],
                fill: {
                    colors: ['<?php echo e(config('settings.color') ? config('settings.color') : '#8871FD'); ?>'],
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
                    colors: ['<?php echo e(config('settings.color') ? config('settings.color') : '#8871FD'); ?>']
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
                    strokeColor: ['<?php echo e(config('settings.color') ? config('settings.color') : '#8871FD'); ?>'],
                    strokeWidth: 3
                }
            };

            var chart = new ApexCharts(document.querySelector("#home-chart"), options);
            chart.render();

        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/admin/home/index.blade.php ENDPATH**/ ?>
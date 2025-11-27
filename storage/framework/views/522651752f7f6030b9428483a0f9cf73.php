<link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('favicon/apple-touch-icon.png')); ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('favicon/favicon-32x32.png')); ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('favicon/favicon-16x16.png')); ?>">
<link rel="manifest" href="<?php echo e(asset('site.webmanifest')); ?>">
<?php echo app('Illuminate\Foundation\Vite')(['resources/scss/app.scss', 'resources/js/app.js']); ?>

<style>
    :root {
    <?php if(config('settings.palette')): ?>
        <?php $__currentLoopData = config('attr.colors.'.config('settings.palette')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo e('--color-gray-'.$color.':'.hexToRgb('#'.$value)); ?>;
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <?php $__currentLoopData = config('attr.colors.zinc'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo e('--color-gray-'.$color.':'.hexToRgb('#'.$value)); ?>;
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
           --color-primary-500: <?php if(config('settings.color')): ?><?php echo e(hexToRgb(config('settings.color'))); ?><?php else: ?><?php echo e(hexToRgb('#8b5cf6')); ?><?php endif; ?>;
    }
</style>
<?php echo config('settings.custom_code'); ?>

<?php if(config('settings.onesignal_id')): ?>
    <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" defer></script>
    <script>
        window.OneSignal = window.OneSignal || [];
        OneSignal.push(function () {
            OneSignal.init({
                appId: "<?php echo e(env('ONESIGNAL_APP_ID')); ?>"
            });
        });

        OneSignal.push(function () {
            OneSignal.showNativePrompt();
        });
    </script>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/partials/head.blade.php ENDPATH**/ ?>
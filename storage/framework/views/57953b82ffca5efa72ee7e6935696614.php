<?php
    $ads = \App\Models\Advertisement::getByPlacement($placement ?? 'home');
?>
<?php if($ads->count() > 0): ?>
    <?php $__currentLoopData = $ads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="my-8 text-center">
            <?php echo html_entity_decode($ad->body); ?>

        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/partials/ads-placement.blade.php ENDPATH**/ ?>
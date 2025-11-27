<?php
    $themeColor = config('settings.color', '#6366f1');
    $iconColor = config('settings.icon_color', $themeColor); // Use theme color as fallback
    
    // Convert hex to RGB for shadow effects
    $hex = str_replace('#', '', $themeColor);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    $rgb = "$r $g $b";
    
    // Calculate darker hover color (darken by 15%)
    $r_hover = max(0, round($r * 0.85));
    $g_hover = max(0, round($g * 0.85));
    $b_hover = max(0, round($b * 0.85));
    $hoverColor = sprintf('#%02x%02x%02x', $r_hover, $g_hover, $b_hover);
    $rgb_hover = "$r_hover $g_hover $b_hover";
    
    // Calculate lighter variant (lighten by 10%)
    $r_light = min(255, round($r + (255 - $r) * 0.1));
    $g_light = min(255, round($g + (255 - $g) * 0.1));
    $b_light = min(255, round($b + (255 - $b) * 0.1));
    $lighterColor = sprintf('#%02x%02x%02x', $r_light, $g_light, $b_light);
    
    // Process icon color
    $iconHex = str_replace('#', '', $iconColor);
    $ir = hexdec(substr($iconHex, 0, 2));
    $ig = hexdec(substr($iconHex, 2, 2));
    $ib = hexdec(substr($iconHex, 4, 2));
    
    // Calculate HSL for icon filter (using icon color)
    // Convert RGB to 0-1 range
    $r_norm = $ir / 255;
    $g_norm = $ig / 255;
    $b_norm = $ib / 255;
    
    $max = max($r_norm, $g_norm, $b_norm);
    $min = min($r_norm, $g_norm, $b_norm);
    $delta = $max - $min;
    
    // Calculate Hue
    if ($delta == 0) {
        $h = 0;
    } elseif ($max == $r_norm) {
        $h = 60 * fmod((($g_norm - $b_norm) / $delta), 6);
    } elseif ($max == $g_norm) {
        $h = 60 * ((($b_norm - $r_norm) / $delta) + 2);
    } else {
        $h = 60 * ((($r_norm - $g_norm) / $delta) + 4);
    }
    
    if ($h < 0) {
        $h += 360;
    }
    
    // Calculate Lightness
    $l = ($max + $min) / 2;
    
    // Calculate Saturation
    if ($delta == 0) {
        $s = 0;
    } else {
        $s = $delta / (1 - abs(2 * $l - 1));
    }
    
    // For icon filter: invert + sepia + saturate + hue-rotate + brightness + contrast
    // Base purple is around hue 240-280, so calculate rotation needed
    $baseHue = 240; // Base purple hue
    $hueRotate = round($h - $baseHue);
    
    // Adjust saturation (100% = original, >100% = more saturated)
    $saturate = round(100 + ($s * 100));
    
    // Adjust brightness based on lightness
    $brightness = round(80 + ($l * 40));
    
    // Invert amount - start at 50% and adjust based on lightness
    $invert = round(40 + ($l * 20));
?>

<style>
    :root {
        --theme-color: <?php echo e($themeColor); ?>;
        --theme-color-rgb: <?php echo e($rgb); ?>;
        --theme-color-hover: <?php echo e($hoverColor); ?>;
        --theme-color-hover-rgb: <?php echo e($rgb_hover); ?>;
        --theme-color-lighter: <?php echo e($lighterColor); ?>;
        --icon-color: <?php echo e($iconColor); ?>;
    }
    .bg-theme { background-color: var(--theme-color) !important; }
    .text-theme { color: var(--theme-color) !important; }
    .border-theme { border-color: var(--theme-color) !important; }
    .hover\:bg-theme:hover { background-color: var(--theme-color-hover) !important; }
    .hover\:text-theme:hover { color: var(--theme-color) !important; }
    .hover\:border-theme:hover { border-color: var(--theme-color) !important; }
    .from-theme { --tw-gradient-from: var(--theme-color) var(--tw-gradient-from-position) !important; --tw-gradient-to: rgb(var(--theme-color-rgb) / 0) var(--tw-gradient-to-position) !important; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important; }
    .shadow-theme\/50 { --tw-shadow-color: rgb(var(--theme-color-rgb) / 0.5) !important; --tw-shadow: var(--tw-shadow-colored) !important; }
    .shadow-theme\/30 { --tw-shadow-color: rgb(var(--theme-color-rgb) / 0.3) !important; --tw-shadow: var(--tw-shadow-colored) !important; }
    .shadow-theme\/60 { --tw-shadow-color: rgb(var(--theme-color-rgb) / 0.6) !important; --tw-shadow: var(--tw-shadow-colored) !important; }
    .shadow-theme\/80 { --tw-shadow-color: rgb(var(--theme-color-rgb) / 0.8) !important; --tw-shadow: var(--tw-shadow-colored) !important; }
    .theme-icon-color { 
        color: var(--icon-color) !important;
        fill: var(--icon-color) !important;
        stroke: var(--icon-color) !important;
    }
    .theme-icon-filter { 
        filter: invert(<?php echo e($invert); ?>%) sepia(100%) saturate(<?php echo e($saturate); ?>%) hue-rotate(<?php echo e($hueRotate); ?>deg) brightness(<?php echo e($brightness); ?>%) contrast(90%) !important; 
    }
</style>
<?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/partials/theme-colors.blade.php ENDPATH**/ ?>
# Dynamic Theme Color System

## Overview
The entire platform now uses a dynamic theme color system that can be controlled from **Admin Panel → Customize → Theme Color**. All purple colors throughout the site will automatically adapt to your chosen color.

## How It Works

### 1. Theme Colors Component
Located at: `resources/views/partials/theme-colors.blade.php`

This component is automatically included in all layouts and provides:
- CSS variables for colors and effects
- Utility classes for easy styling
- Automatic RGB conversion for shadows
- Dynamic icon color filtering

### 2. Available CSS Variables

```css
:root {
    --theme-color: #6366f1;              /* Main theme color */
    --theme-color-rgb: 99 102 241;       /* RGB values for shadows */
    --theme-color-hover: #6366f1dd;      /* Hover state with opacity */
    --theme-icon-filter: ...;             /* SVG icon color filter */
}
```

### 3. Available Utility Classes

Use these classes in your Blade templates:

```html
<!-- Background Colors -->
<div class="bg-theme">...</div>
<div class="hover:bg-theme">...</div>

<!-- Text Colors -->
<span class="text-theme">...</span>
<span class="hover:text-theme">...</span>

<!-- Border Colors -->
<div class="border-theme">...</div>
<div class="hover:border-theme">...</div>

<!-- Gradients -->
<div class="from-theme">...</div>

<!-- Shadows -->
<div class="shadow-theme/50">...</div>  <!-- 50% opacity -->
<div class="shadow-theme/30">...</div>  <!-- 30% opacity -->
<div class="shadow-theme/60">...</div>  <!-- 60% opacity -->
<div class="shadow-theme/80">...</div>  <!-- 80% opacity -->

<!-- Icon Filters -->
<img class="theme-icon-filter" src="icon.svg">
```

### 4. Using Inline Styles

For gradients and complex effects:

```html
<!-- Simple Background -->
<div style="background-color: var(--theme-color);">...</div>

<!-- Gradient -->
<div style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));">
    ...
</div>

<!-- Shadow with Opacity -->
<div style="box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.5);">
    ...
</div>

<!-- Border -->
<div style="border-color: var(--theme-color);">...</div>
```

### 5. Using with Alpine.js

For dynamic states with Alpine.js:

```html
<!-- Dynamic Class Binding -->
<button :class="active ? 'bg-white' : 'bg-gray-800'"
        :style="active ? 'background-color: var(--theme-color);' : ''">
    ...
</button>

<!-- Dynamic Hover Effects -->
<div onmouseover="this.style.borderColor='var(--theme-color)';" 
     onmouseout="this.style.borderColor='';">
    ...
</div>
```

## Updated Pages

All pages now use the dynamic theme color system:

### Frontend Pages
- ✅ Home page (`resources/views/home/index.blade.php`)
  - Hero buttons
  - Section headings (Featured, Popular, Pricing, Features, Devices, World Channels, FAQ)
  - Pricing plans (borders, shadows, badges, prices, buttons)
  - Feature cards (icons, borders, hover effects)

- ✅ Subscription page (`resources/views/subscription/index.blade.php`)
  - Device tabs
  - Plan cards (all states)
  - Trust badges
  - Buy buttons

- ✅ Pricing page (`resources/views/page/pricing.blade.php`)
  - Device tabs
  - Plan cards
  - Trust badges (icons, borders)
  - Buy buttons

- ✅ Channels page (`resources/views/page/channels.blade.php`)
  - Category cards (glow effects, borders)
  - Feature cards

### Admin Pages
- ✅ Admin pricing page (`resources/views/admin/pricing/index.blade.php`)
  - Tab navigation
  - Action buttons
  - Plan cards
  - Popular badges

- ✅ Admin channel page (`resources/views/admin/channel/index.blade.php`)
  - Form inputs (focus states)
  - Submit buttons

## Changing the Theme Color

1. Go to **Admin Panel** → **Customize**
2. Click on the **Theme Color** picker
3. Choose your desired color
4. Save changes
5. All pages will instantly reflect the new color!

## For Developers

### Adding New Elements

When adding new UI elements that should use the theme color:

1. **For solid colors**: Use utility classes (`bg-theme`, `text-theme`, `border-theme`)
2. **For gradients**: Use inline styles with `var(--theme-color)`
3. **For shadows**: Use `rgb(var(--theme-color-rgb) / 0.X)` for opacity
4. **For icons**: Add `theme-icon-filter` class to SVG images

### Example: Creating a Theme-Colored Button

```html
<!-- Simple Button -->
<button class="bg-theme hover:bg-theme text-white">
    Click Me
</button>

<!-- Button with Shadow -->
<button class="bg-theme text-white" 
        style="box-shadow: 0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.5);">
    Click Me
</button>

<!-- Gradient Button -->
<button class="text-white" 
        style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));">
    Click Me
</button>

<!-- Button with Alpine.js Dynamic State -->
<button :class="isActive ? 'text-white' : 'text-gray-300'"
        :style="isActive ? 'background-color: var(--theme-color);' : ''">
    Click Me
</button>
```

### Icon Color Filtering

The system automatically calculates the correct CSS filter to change SVG icon colors:

```html
<!-- Before: Hardcoded purple filter -->
<img src="icon.svg" style="filter: invert(45%) sepia(85%) saturate(1729%) hue-rotate(226deg) brightness(96%) contrast(92%);">

<!-- After: Dynamic theme color filter -->
<img src="icon.svg" class="theme-icon-filter">
```

## Technical Details

### Color Conversion
The system automatically converts your hex color to:
- **RGB values**: For shadow effects with opacity
- **HSL values**: For icon filtering
- **Hover variants**: Adds opacity for hover states

### Browser Support
- All modern browsers (Chrome, Firefox, Safari, Edge)
- CSS custom properties (CSS variables) are used
- Fallback colors provided in component

### Performance
- Styles are generated once per page load
- No JavaScript required for color changes
- Minimal CSS overhead (~500 bytes)

## Troubleshooting

### Colors not updating?
1. Clear Laravel cache: `php artisan cache:clear`
2. Clear view cache: `php artisan view:clear`
3. Hard refresh browser (Ctrl+F5 / Cmd+Shift+R)

### Icons not changing color?
Make sure your icons:
- Are SVG format
- Have the `theme-icon-filter` class
- Are not using hardcoded fill/stroke colors that override filters

### Alpine.js dynamic colors not working?
- Use `:style` binding instead of `:class` for theme colors
- Example: `:style="condition ? 'background-color: var(--theme-color);' : ''"`

## Migration Notes

All hardcoded purple colors have been replaced:
- `#6366f1` → `var(--theme-color)`
- `#8b5cf6` → `var(--theme-color)`
- `#7c3aed` → `var(--theme-color)`
- `#4f46e5` → `var(--theme-color)`

The only remaining hardcoded references are fallback values in:
- `resources/views/partials/theme-colors.blade.php` (default fallback)
- `resources/views/partials/head.blade.php` (CSS variable fallback)
- `resources/views/layouts/*.blade.php` (primary color fallback)

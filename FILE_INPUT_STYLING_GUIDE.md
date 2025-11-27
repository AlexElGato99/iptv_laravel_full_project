# File Input Styling Guide

## Global File Input Styling

All file inputs across the entire admin dashboard now have consistent, beautiful styling automatically applied.

### ✨ Automatic Styling

**Every `<input type="file">` in the admin panel automatically gets:**
- Purple "Choose File" button with hover effects
- Consistent border and rounded corners
- Dark mode support
- Smooth transition effects
- Professional appearance matching the home-settings page

### 🎨 Styling Applied Globally

The styling is applied through `resources/css/app.css` using Tailwind's `@layer components`, which means:
- **No manual classes needed** on file inputs
- **Consistent look** across all pages
- **Works in light and dark mode**
- **Cross-browser compatible** (Chrome, Firefox, Safari, Edge)

### 📝 Usage Examples

#### Basic File Upload
```blade
<input type="file" name="image" id="image">
```

#### Multiple Files
```blade
<input type="file" name="images[]" multiple accept="image/*">
```

#### With Specific Accept Types
```blade
<input type="file" 
       name="logo" 
       accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp">
```

### 🎯 Using the Blade Component (Optional)

For more control, you can use the custom Blade component:

```blade
<x-form.file-input 
    name="images[]" 
    id="featured_slider_images"
    multiple
    accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp" />
```

**Component Props:**
- `disabled` - Disables the input (boolean)
- `multiple` - Allows multiple file selection (boolean)
- `accept` - File type restrictions (string)
- `id` - Input ID (string)
- `name` - Input name (string)

### 🎨 Visual Appearance

**Light Mode:**
- White background
- Gray border
- Purple "Choose File" button
- Black text for filename

**Dark Mode:**
- Dark gray background
- Lighter gray border
- Purple "Choose File" button
- Light gray text for filename

**Hover State:**
- "Choose File" button changes to darker purple
- Smooth transition effect

### 📍 Where It Works

This styling is automatically applied to:
- ✅ Home Settings page (`/admin/home-settings`)
- ✅ Channels Settings page (`/admin/channels-settings`)
- ✅ Advertisement forms (`/admin/advertisement`)
- ✅ Pricing Plans forms (`/admin/pricing`)
- ✅ Hero Slider forms (`/admin/hero-slider`)
- ✅ FAQ forms
- ✅ Feature management forms
- ✅ **ALL other admin pages with file uploads**

### 🔧 Technical Details

**CSS Location:** `resources/css/app.css`

**Browser Support:**
- `::file-selector-button` - Modern browsers (Chrome, Edge, Firefox 82+)
- `::-webkit-file-upload-button` - Webkit browsers (Safari, older Chrome)
- `::-ms-browse` - Internet Explorer/Old Edge

**Tailwind Classes Applied:**
- Background: `bg-white dark:bg-gray-800`
- Border: `border border-gray-300 dark:border-gray-700`
- Button: `bg-primary-500 hover:bg-primary-600`
- Text: `text-gray-900 dark:text-gray-400`
- Transitions: `transition-colors`

### 💡 Best Practices

1. **Always add a label** for accessibility:
   ```blade
   <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
       {{ __('Upload Image') }}
   </label>
   <input type="file" name="image" id="image">
   ```

2. **Add helper text** for file requirements:
   ```blade
   <input type="file" name="image" id="image">
   <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
       {{ __('Max size: 2MB. Accepted formats: JPEG, PNG, GIF, SVG, WEBP') }}
   </p>
   ```

3. **Show current files** when editing:
   ```blade
   @if($model->image)
       <div class="mb-4">
           <img src="{{ asset('storage/' . $model->image) }}" 
                alt="Current" 
                class="w-32 h-32 object-cover rounded-lg border">
       </div>
   @endif
   ```

### 🚀 No Action Required!

The styling is already active. All existing and new file inputs will automatically use this consistent styling.

### 🔄 Updating Styles

If you need to customize the global file input styling:

1. Edit `resources/css/app.css`
2. Modify the `input[type="file"]` section
3. Run `npm run dev` (if Vite is running) or refresh the page
4. Changes apply automatically to all file inputs

### 📱 Responsive Design

The file input is fully responsive:
- Mobile: Full width with touch-friendly button
- Tablet: Full width with optimized spacing
- Desktop: Full width with hover effects

---

**Note:** The file input component was created to match the exact styling used in `/admin/home-settings`, ensuring complete consistency across your admin dashboard.

# Loading Components Documentation

This document describes the reusable loading components that have been created to provide consistent user feedback across the application.

## Components Overview

### 1. Loading Spinner (`<x-loading-spinner>`)

A customizable spinning loader that can be used to indicate loading states.

**Props:**
- `size`: Size of the spinner (`xs`, `sm`, `md`, `lg`, `xl`, `2xl`)
- `color`: Color theme (`blue`, `green`, `red`, `yellow`, `gray`, `white`)
- `text`: Optional text to display next to the spinner
- `inline`: Whether to display inline or centered (default: `false`)

**Usage Examples:**
```blade
<!-- Basic spinner -->
<x-loading-spinner />

<!-- Small red spinner with text -->
<x-loading-spinner size="sm" color="red" text="Loading..." />

<!-- Inline white spinner -->
<x-loading-spinner size="sm" color="white" inline="true" />
```

### 2. Progress Bar (`<x-progress-bar>`)

A progress bar component for showing completion status of operations.

**Props:**
- `progress`: Progress percentage (0-100)
- `size`: Height of the bar (`sm`, `md`, `lg`, `xl`)
- `color`: Color theme (`blue`, `green`, `red`, `yellow`, `gray`, `purple`)
- `showPercentage`: Whether to show percentage (default: `true`)
- `label`: Optional label text
- `animated`: Whether to show animation (default: `true`)

**Usage Examples:**
```blade
<!-- Basic progress bar -->
<x-progress-bar :progress="75" />

<!-- Progress bar with label -->
<x-progress-bar 
    :progress="50" 
    label="Uploading files..." 
    color="blue" 
/>

<!-- Large green progress bar without percentage -->
<x-progress-bar 
    :progress="90" 
    size="lg" 
    color="green" 
    :show-percentage="false" 
/>
```

### 3. Loading Button (`<x-loading-button>`)

A button component that shows loading states and can be disabled during operations.

**Props:**
- `loading`: Whether the button is in loading state
- `loadingText`: Text to show when loading (default: "Loading...")
- `disabled`: Whether the button is disabled
- `type`: Button type (`button`, `submit`, `reset`)
- `variant`: Button style (`primary`, `secondary`, `success`, `danger`, `warning`, `outline`, `ghost`)
- `size`: Button size (`xs`, `sm`, `md`, `lg`, `xl`)

**Usage Examples:**
```blade
<!-- Basic loading button -->
<x-loading-button 
    wire:click="saveData" 
    :loading="$isSaving"
    loading-text="Saving..."
>
    Save Changes
</x-loading-button>

<!-- Success variant button -->
<x-loading-button 
    wire:click="submitForm" 
    :loading="$isSubmitting"
    variant="success"
    size="lg"
>
    Submit Form
</x-loading-button>

<!-- Disabled button -->
<x-loading-button 
    wire:click="deleteItem" 
    variant="danger"
    :disabled="!$canDelete"
>
    Delete Item
</x-loading-button>
```

### 4. Flash Message (`<x-flash-message>`)

A dismissible message component for showing success, error, warning, and info messages.

**Props:**
- `type`: Message type (`success`, `error`, `warning`, `info`)
- `dismissible`: Whether the message can be dismissed (default: `true`)
- `autoHide`: Whether to auto-hide after delay (default: `true`)
- `autoHideDelay`: Delay before auto-hide in milliseconds (default: 5000)

**Usage Examples:**
```blade
<!-- Success message -->
<x-flash-message type="success">
    Your changes have been saved successfully!
</x-flash-message>

<!-- Error message that doesn't auto-hide -->
<x-flash-message type="error" :auto-hide="false">
    An error occurred. Please try again.
</x-flash-message>

<!-- Warning message with custom delay -->
<x-flash-message type="warning" :auto-hide-delay="10000">
    Please review your input before proceeding.
</x-flash-message>
```

## Implementation in Livewire Components

### Adding Loading States

1. **Add loading properties to your Livewire component:**
```php
class YourComponent extends Component
{
    public $isLoading = false;
    public $isSaving = false;
    public $isDeleting = false;
    
    public function saveData()
    {
        $this->isSaving = true;
        
        try {
            // Your logic here
            session()->flash('message', 'Data saved successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred.');
        } finally {
            $this->isSaving = false;
        }
    }
}
```

2. **Use the components in your Blade view:**
```blade
<!-- Show loading spinner -->
@if($isLoading)
    <x-loading-spinner text="Loading data..." />
@endif

<!-- Loading button -->
<x-loading-button 
    wire:click="saveData" 
    :loading="$isSaving"
    loading-text="Saving..."
>
    Save Data
</x-loading-button>

<!-- Flash messages -->
@if (session()->has('message'))
    <x-flash-message type="success">
        {{ session('message') }}
    </x-flash-message>
@endif
```

## Best Practices

1. **Always provide loading feedback** for operations that take time
2. **Use consistent loading states** across similar operations
3. **Disable interactive elements** during loading to prevent multiple submissions
4. **Provide clear success/error messages** after operations complete
5. **Use appropriate colors** for different message types
6. **Consider accessibility** - loading states should be clear to screen readers

## Styling

All components use Tailwind CSS classes and are designed to work with the existing design system. The components automatically adapt to the current theme and can be customized by modifying the component files.

## Browser Support

These components use modern CSS features and Alpine.js for interactivity. They work in all modern browsers that support:
- CSS Grid and Flexbox
- CSS Transitions and Animations
- ES6+ JavaScript features

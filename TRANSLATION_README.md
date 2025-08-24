# Brazilian Portuguese Translation Setup

This application has been fully translated to Brazilian Portuguese (pt_BR) with the following features:

## Language Files Structure

```
resources/lang/
├── pt_BR/                    # Brazilian Portuguese translations
│   ├── auth.php             # Authentication translations
│   ├── admin.php            # Admin panel translations
│   ├── professor.php        # Professor interface translations
│   ├── student.php          # Student interface translations
│   ├── welcome.php          # Welcome page translations
│   ├── validation.php       # Form validation messages
│   ├── ui.php               # Common UI elements
│   └── json                 # JSON fallback translations
├── en/                      # English fallback translations
│   └── welcome.php          # English welcome page
```

## Configuration Changes

### 1. App Configuration (`config/app.php`)
- Default locale set to `pt_BR`
- Fallback locale set to `pt_BR`

### 2. Middleware (`app/Http/Middleware/SetLocale.php`)
- Automatically detects user's preferred language
- Supports session-based language switching
- Falls back to Accept-Language header
- Supports user profile language preference

### 3. Routes (`routes/web.php`)
- Added language switching route: `/language/{locale}`
- Supports `pt_BR` and `en` locales

## Language Switching

### Language Controller (`app/Http/Controllers/LanguageController.php`)
- Handles language switching requests
- Updates session and user preferences
- Validates supported locales

### Language Switcher Component (`resources/views/components/language-switcher.blade.php`)
- Dropdown menu for language selection
- Shows current language with flag
- Integrated into welcome page header

## Translation Keys

### Authentication (`auth.*`)
- `login`, `register`, `logout`
- `email`, `password`, `confirm_password`
- `dashboard`, `welcome`

### Admin Panel (`admin.*`)
- `user_management`, `course_management`
- `add_user`, `edit_user`, `delete_user`
- `roles.admin`, `roles.professor`, `roles.student`

### Professor Interface (`professor.*`)
- `course_management`, `student_tracking`
- `progress`, `grades`, `attendance`

### Student Interface (`student.*`)
- `my_courses`, `assignments`, `grades`
- `course_materials`, `discussions`

### Common UI (`ui.*`)
- `common.save`, `common.cancel`, `common.edit`
- `navigation.home`, `navigation.dashboard`
- `messages.success`, `messages.error`

## Usage Examples

### In Blade Templates
```php
{{ __('welcome.title') }}
{{ __('admin.user_management') }}
{{ __('ui.common.save') }}
```

### In PHP Controllers
```php
$message = __('auth.login');
$title = __('admin.add_user');
```

### With Parameters
```php
{{ __('validation.min.string', ['attribute' => 'name', 'min' => 3]) }}
```

## Adding New Translations

1. **Add to existing files**: Add new keys to the appropriate language file
2. **Create new files**: For new features, create dedicated language files
3. **Update both languages**: Always provide both Portuguese and English translations

### Example:
```php
// resources/lang/pt_BR/new-feature.php
return [
    'title' => 'Novo Recurso',
    'description' => 'Descrição do novo recurso',
];

// resources/lang/en/new-feature.php
return [
    'title' => 'New Feature',
    'description' => 'Description of the new feature',
];
```

## Testing Translations

1. **Switch languages**: Use the language switcher in the header
2. **Check fallbacks**: Ensure English appears when Portuguese is missing
3. **Validate forms**: Test validation messages in both languages
4. **Check all pages**: Verify translations across the entire application

## Best Practices

1. **Use descriptive keys**: Make translation keys self-explanatory
2. **Group related translations**: Organize translations by feature/context
3. **Maintain consistency**: Use consistent terminology across translations
4. **Test thoroughly**: Verify translations work in all contexts
5. **Keep updated**: Update translations when adding new features

## Troubleshooting

### Common Issues:
1. **Missing translations**: Check if translation keys exist in both languages
2. **Cache issues**: Clear Laravel cache: `php artisan cache:clear`
3. **Middleware not working**: Verify `SetLocale` middleware is registered
4. **Route not found**: Check if language switching route is properly defined

### Debug Commands:
```bash
# Check current locale
php artisan tinker
echo app()->getLocale();

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Future Enhancements

1. **Database translations**: Store translations in database for easy management
2. **Admin interface**: Web-based translation management system
3. **Auto-translation**: Integration with translation services
4. **RTL support**: Support for right-to-left languages
5. **Pluralization**: Handle plural forms properly
6. **Date/Time formatting**: Localized date and time display

## Support

For translation-related issues or questions, refer to:
- Laravel Localization Documentation
- Translation file structure in this project
- Language switching implementation
- Middleware configuration

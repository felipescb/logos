# Registration Control Feature

## Overview
The registration page can now be enabled or disabled using an environment variable. By default, registration is **disabled**.

## Configuration

### Enable/Disable Registration

Add this line to your `.env` file:

```env
REGISTRATION_ENABLED=false
```

- Set to `true` to enable user registration
- Set to `false` to disable user registration (default)

### Example .env Configuration

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:your-key-here
APP_DEBUG=true
APP_URL=http://localhost

# Registration Settings
# Set to true to enable user registration, false to disable
REGISTRATION_ENABLED=false
```

## What Changes When Registration is Disabled?

1. **Register Route**: The `/register` route will not be registered, resulting in a 404 error if accessed directly
2. **Login Page**: The "Sign up" link on the login page will automatically disappear
3. **User Redirection**: Any attempt to access the registration page will fail (404 Not Found)

## Implementation Details

### Files Modified:
- `config/app.php` - Added `registration_enabled` configuration option
- `routes/web.php` - Made register route conditional based on config
- `app/Http/Middleware/RegistrationEnabled.php` - Created middleware for registration check (for future use if needed)
- `resources/lang/en/auth.php` - Added translation for "registration disabled" message
- `resources/lang/pt_BR/auth.php` - Added Portuguese translation

### How It Works:
The register route is only registered if `REGISTRATION_ENABLED=true` is set in the `.env` file. The login page already checks if the register route exists using `Route::has('register')`, so the sign-up link will automatically hide when registration is disabled.

## Testing

### Test with Registration Disabled (Default):
1. Ensure `REGISTRATION_ENABLED=false` in your `.env` file (or remove the line entirely)
2. Clear the config cache: `php artisan config:clear`
3. Visit the login page - the "Sign up" link should not appear
4. Try to access `/register` directly - you should get a 404 error

### Test with Registration Enabled:
1. Set `REGISTRATION_ENABLED=true` in your `.env` file
2. Clear the config cache: `php artisan config:clear`
3. Visit the login page - the "Sign up" link should appear
4. Click the link or access `/register` directly - the registration form should load

## Commands to Run After Changing Configuration

```bash
# Clear the configuration cache
php artisan config:clear

# Clear the route cache
php artisan route:clear

# Optional: Cache the new configuration
php artisan config:cache
php artisan route:cache
```

## Security Note
This feature only controls the visibility and availability of the registration page. It does not affect existing user accounts or authentication mechanisms.


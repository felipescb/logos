# Rede Logos LMS - GitHub Copilot Custom Instructions

## Project Overview
This is a Learning Management System (LMS) similar to Google Classroom, built with Laravel 12, Livewire 3, Flux UI, and Tailwind CSS 4. The system supports role-based access control for three user types: Admin, Professor, and Student.

## Technology Stack

### Backend
- **Framework**: Laravel 12.x (Latest)
- **PHP Version**: 8.2+
- **Database**: MySQL with Eloquent ORM
- **Authentication**: Laravel Breeze
- **Testing**: Pest PHP 3.x

### Frontend
- **UI Framework**: Livewire 3 with Volt
- **Component Library**: Flux UI 2.x
- **CSS Framework**: Tailwind CSS 4.x
- **JavaScript**: Alpine.js 3.x (via Livewire)
- **Build Tool**: Vite 7.x
- **Date Picker**: Flatpickr

### Additional Libraries
- **PowerGrid**: Livewire PowerGrid 6.x for data tables
- **Icons**: Heroicons (via Flux UI)

## Code Style & Conventions

### PHP/Laravel Standards
- Follow PSR-12 coding standards
- Use Laravel Pint for automatic code formatting
- Use strict typing where appropriate: `declare(strict_types=1);`
- Prefer Eloquent relationships over manual queries
- Use query builder methods for complex queries
- Implement validation using Livewire attributes (`#[Validate]`)

### Naming Conventions
- **Models**: Singular PascalCase (e.g., `Course`, `Assignment`, `LessonProgress`)
- **Controllers**: PascalCase with Controller suffix (e.g., `CourseController`)
- **Livewire Components**: PascalCase organized by role (e.g., `Student\CourseDetail`, `Professor\CreateLesson`)
- **Database Tables**: Plural snake_case (e.g., `courses`, `assignments`, `lesson_progress`)
- **Pivot Tables**: Alphabetically ordered singular names (e.g., `course_user`, `module_user`)
- **Migrations**: Descriptive with timestamp prefix
- **Routes**: Kebab-case for URLs (e.g., `/courses/{course}/lessons/{lesson}`)

### Livewire Best Practices
- Use Livewire 3 syntax with class-based components
- Implement `mount()` method for initialization
- Use `wire:model.live` for real-time validation
- Leverage Livewire attributes: `#[Validate]`, `#[Computed]`, `#[On]`
- Implement authorization checks in `mount()` method
- Use `WithPagination` trait for paginated lists
- Emit events for component communication
- Keep components focused and single-responsibility

### Database & Models
- Always use Eloquent relationships over raw queries
- Define relationships explicitly: `belongsTo`, `hasMany`, `belongsToMany`, `hasManyThrough`
- Use mass assignment protection with `$fillable` arrays
- Implement custom accessor methods using `getXxxAttribute()` format
- Use `withTimestamps()` on pivot relationships
- Apply cascade deletes where appropriate in migrations
- Use query scopes for reusable query logic

### Blade & Views
- Use Flux UI components for consistency (e.g., `<flux:button>`, `<flux:modal>`, `<flux:input>`)
- Organize views by role: `admin/`, `professor/`, `student/`, `livewire/`
- Use Blade components for reusable UI elements
- Implement layouts with `<x-app-layout>` wrapper
- Use `@props()` directive for component properties
- Leverage Alpine.js for lightweight interactivity

### Security & Authorization
- Always check user authentication in Livewire `mount()` methods
- Use middleware for route protection: `AdminMiddleware`, `ProfessorMiddleware`, `StudentMiddleware`
- Implement role-checking methods in User model: `isAdmin()`, `isProfessor()`, `isStudent()`
- Verify user permissions before allowing actions
- Use Laravel's authorization gates and policies where appropriate
- Sanitize user inputs and validate all data

## Architecture Patterns

### Role-Based Access Control
The system has three distinct user roles with separate interfaces:

1. **Admin**: Full system access - user management, course creation, system oversight
2. **Professor**: Course management - lesson/assignment creation, grading, content management
3. **Student**: Learning interface - course viewing, assignment submission, progress tracking

### Course Structure
The system supports two course structures:
- **Single Structure**: Course → Lessons → Assignments
- **Modular Structure**: Course → Modules → Lessons → Assignments

Always check `$course->isModular()` before rendering course content.

### Key Domain Models
- **User**: Central model with role attribute and course relationships
  - Extended profile fields: personal info, address, university, socioeconomic data
  - Avatar support with fallback to initials
  - Progress tracking methods for courses and lessons
- **Course**: Container for learning content with professor/student assignments
  - Supports single and modular structures
  - Polymorphic relationships for flexible associations
- **Module**: Organizational unit for modular courses with primary professor
  - Module-user pivot table for professor assignments
- **Lesson**: Content unit with ordering, title, description, duration
  - Belongs to course (single structure) or module (modular structure)
- **Assignment**: Gradable task with due dates and max grade
  - Polymorphic file attachments support
- **Submission**: Student's assignment submission with grade and feedback
  - Polymorphic file attachments support
- **LessonProgress**: Tracks student completion of lessons
- **Announcement**: Course-level communication from professors
- **FileAttachment**: Polymorphic model for file uploads on assignments/submissions

## Common Patterns & Implementation Guidelines

### Creating Livewire Components
```php
// Always extend Livewire\Component
namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\Attributes\Validate;

class ComponentName extends Component
{
    #[Validate('required|string|max:255')]
    public $property;

    public function mount($id)
    {
        // 1. Get authenticated user
        $user = auth()->user();
        
        // 2. Check authorization
        if (!$user->hasAccess()) {
            abort(403);
        }
        
        // 3. Load data with relationships
        $this->loadData($id);
    }

    public function render()
    {
        return view('livewire.folder.component-name');
    }
}
```

### Database Queries
```php
// Prefer eager loading to avoid N+1 queries
$course = Course::with(['lessons', 'professors', 'students'])->find($id);

// Use relationship methods for queries
$user->enrolledCourses()->where('active', true)->get();

// Use query scopes for reusable logic
$course->assignments()->active()->orderBy('due_date')->get();
```

### Validation
```php
// Use Livewire attributes for validation
#[Validate('required|string|max:255')]
public $title;

#[Validate('required|email|unique:users,email')]
public $email;

// For complex validation, use validate() method
$this->validate([
    'due_date' => 'required|date|after:today',
    'max_grade' => 'required|numeric|min:0|max:100',
]);
```

### Custom Validation Rules

The system includes Brazilian-specific validation rules:

#### CPF Validation (Brazilian Tax ID)
```php
use App\Rules\CpfValidation;

// In Livewire component
#[Validate(['cpf' => new CpfValidation])]
public $cpf;

// Or in validate() method
$this->validate([
    'cpf' => ['required', new CpfValidation],
]);
```

#### CEP Validation (Brazilian Postal Code)
```php
use App\Rules\CepValidation;

// In Livewire component
#[Validate(['cep' => new CepValidation])]
public $cep;

// Validates format: 12345-678 or 12345678
```

#### Creating Custom Validation Rules
```php
// app/Rules/CustomRule.php
namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class CustomRule implements Rule
{
    public function passes($attribute, $value): bool
    {
        // Validation logic
        return true; // or false
    }
    
    public function message(): string
    {
        return __('validation.custom_rule');
    }
}

// Usage
#[Validate(['field' => new CustomRule])]
public $field;
```

### Error Handling & Debugging

#### Authorization Errors
```php
// In Livewire mount() method - always check authorization first
public function mount($courseId)
{
    $user = auth()->user();
    
    if (!$user) {
        abort(401, 'User not authenticated');
    }
    
    $course = Course::findOrFail($courseId);  // 404 if not found
    
    // Check if user has access
    if (!$course->hasAccess($user)) {
        abort(403, 'You do not have permission to access this course');
    }
    
    $this->course = $course;
}
```

#### Livewire Error Handling
```php
public function save()
{
    try {
        // Validate inputs
        $this->validate();
        
        // Perform action
        $this->course->update([
            'name' => $this->name,
            'description' => $this->description,
        ]);
        
        // Success feedback
        session()->flash('success', __('messages.saved_successfully'));
        
        return redirect()->route('courses.index');
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        // Validation errors are automatically shown
        throw $e;
        
    } catch (\Exception $e) {
        // Log error for debugging
        \Log::error('Error saving course', [
            'user_id' => auth()->id(),
            'course_id' => $this->course->id ?? null,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        // Show user-friendly error
        session()->flash('error', __('messages.error_occurred'));
    }
}
```

#### Database Transaction Error Handling
```php
use Illuminate\Support\Facades\DB;

public function complexOperation()
{
    try {
        DB::beginTransaction();
        
        // Multiple database operations
        $course = Course::create([...]);
        $course->professors()->attach($professorId);
        $course->students()->attach($studentIds);
        
        DB::commit();
        
        session()->flash('success', __('messages.operation_successful'));
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        \Log::error('Complex operation failed', [
            'error' => $e->getMessage(),
            'context' => $this->getLogContext(),
        ]);
        
        session()->flash('error', __('messages.operation_failed'));
    }
}
```

#### Debug Logging Levels
```php
// Info - General information
\Log::info('User enrolled in course', [
    'user_id' => $user->id,
    'course_id' => $course->id,
]);

// Warning - Something unexpected but not critical
\Log::warning('Assignment submission late', [
    'assignment_id' => $assignment->id,
    'due_date' => $assignment->due_date,
    'submitted_at' => now(),
]);

// Error - Something went wrong
\Log::error('Failed to upload file', [
    'user_id' => auth()->id(),
    'error' => $e->getMessage(),
]);

// Debug - Detailed debugging information (development only)
\Log::debug('Processing assignment', [
    'assignment' => $assignment->toArray(),
    'submission_data' => $data,
]);
```

#### Useful Debug Helpers
```php
// Dump and die (development only)
dd($variable);

// Dump without stopping execution
dump($variable);

// Ray debugging (if installed)
ray($variable)->label('Debug Info');

// Laravel Telescope (if installed) - automatic logging
// Visit /telescope to see queries, logs, requests, etc.
```

### Flux UI Components
```blade
<!-- Forms -->
<flux:input wire:model.live="title" label="Title" placeholder="Enter title" />
<flux:textarea wire:model.live="description" label="Description" rows="5" />
<flux:select wire:model.live="role" label="Select Role">
    <option value="student">Student</option>
    <option value="professor">Professor</option>
</flux:select>

<!-- Buttons -->
<flux:button type="submit" variant="primary">Save</flux:button>
<flux:button wire:click="cancel" variant="ghost">Cancel</flux:button>

<!-- Modals -->
<flux:modal wire:model="showModal" name="modal-name">
    <flux:modal.header>Modal Title</flux:modal.header>
    <!-- Content -->
</flux:modal>

<!-- Tables -->
<flux:table>
    <flux:table.header>
        <flux:table.heading>Name</flux:table.heading>
    </flux:table.header>
    <flux:table.body>
        @foreach($items as $item)
            <flux:table.row>
                <flux:table.cell>{{ $item->name }}</flux:table.cell>
            </flux:table.row>
        @endforeach
    </flux:table.body>
</flux:table>
```

## File Upload & Storage

### File Attachment Pattern (Polymorphic)
The system uses a polymorphic `FileAttachment` model for flexible file uploads:

- **Models Supporting Uploads**: `Assignment`, `Submission`
- **Storage Location**: `storage/app/public/attachments/{model_type}/`
- **Upload Limits**: Maximum 10MB per file, up to 5 files per upload
- **Allowed File Types**:
  - Documents: PDF (.pdf), Word (.doc, .docx), Text (.txt)
  - Images: JPG (.jpg, .jpeg), PNG (.png), GIF (.gif)

### File Upload in Livewire Components
```php
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

class ComponentName extends Component
{
    use WithFileUploads;
    
    // For avatar uploads (2MB limit)
    #[Validate('image|max:2048')]
    public $avatar;
    
    // For document uploads (10MB limit)
    #[Validate('file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif|max:10240')]
    public $document;
    
    public function uploadFile()
    {
        $this->validate();
        
        // Store file
        $path = $this->document->store('attachments/submissions', 'public');
        
        // Create attachment record
        FileAttachment::create([
            'attachable_type' => Submission::class,
            'attachable_id' => $this->submission->id,
            'file_name' => $this->document->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $this->document->getSize(),
            'mime_type' => $this->document->getMimeType(),
        ]);
    }
    
    public function deleteFile($attachmentId)
    {
        $attachment = FileAttachment::findOrFail($attachmentId);
        
        // Check authorization
        if (!$this->canDelete($attachment)) {
            abort(403);
        }
        
        // Delete physical file
        Storage::disk('public')->delete($attachment->file_path);
        
        // Delete database record
        $attachment->delete();
    }
}
```

### Polymorphic Relationship Setup
```php
// In Assignment or Submission model
public function fileAttachments()
{
    return $this->morphMany(FileAttachment::class, 'attachable');
}

// Usage examples
$assignment->fileAttachments()->create([...]);
$submission->fileAttachments()->get();

// Eager loading
Assignment::with('fileAttachments')->get();
```

### Storage Setup & Security
```bash
# Create storage symlink (run after installation)
php artisan storage:link
```

**Security Best Practices:**
- Use UUID-based filenames to prevent path traversal attacks
- Validate file types on server-side (MIME type checking)
- Enforce size limits to prevent storage abuse
- Check user permissions before file deletion
- Use `asset('storage/' . $path)` for public URLs
- Always clean up old files when replacing/deleting

### File Display in Views
```blade
<!-- Display uploaded files -->
@foreach($assignment->fileAttachments as $file)
    <div class="file-item">
        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
            {{ $file->file_name }}
        </a>
        <span>{{ $file->formatted_size }}</span>
        <flux:button wire:click="deleteFile({{ $file->id }})" size="sm" variant="danger">
            Delete
        </flux:button>
    </div>
@endforeach
```

## Avatar Management

### Avatar Component Usage
The system includes a comprehensive avatar system with automatic fallback to user initials:

```blade
<!-- Display user avatar with fallback to initials -->
<x-avatar :user="$user" size="md" />

<!-- Available sizes: xs (24px), sm (32px), md (40px), lg (48px), xl (64px), 2xl (80px), 3xl (96px) -->
<x-avatar :user="$user" size="lg" />

<!-- Admin interface avatar (simplified) -->
<x-admin-avatar :user="$user" />
```

### User Model Avatar Methods
```php
// Check if user has uploaded avatar
if ($user->hasAvatar()) {
    $url = $user->avatar_url;  // Returns asset URL or default placeholder
}

// Get user initials for fallback display
$initials = $user->initials();  // Returns "JD" for "John Doe"

// Get complete avatar display configuration
$display = $user->avatar_display;
// Returns: ['type' => 'image', 'url' => '...', 'alt' => '...']
// Or: ['type' => 'initials', 'text' => 'JD', 'background' => 'bg-blue-500']

// Get consistent background color for initials
$color = $user->getAvatarBackgroundColor();  // Returns 'bg-blue-500', 'bg-green-500', etc.
```

### Avatar Upload Component
The `AvatarUpload` Livewire component handles avatar management in user settings:

```php
// In settings profile view
<livewire:settings.avatar-upload />
```

**Avatar Validation Rules:**
- **File Types**: JPG, PNG, GIF only
- **Max Size**: 2MB
- **Min Dimensions**: 100x100 pixels
- **Storage**: `storage/app/public/avatars/`
- **Filename**: UUID-based for security

### Avatar Color System
Initials display with consistent, color-coded backgrounds based on user ID:
- 8 predefined colors: blue, green, purple, pink, indigo, yellow, red, teal
- Color assignment is deterministic (same user ID = same color)
- White text on colored backgrounds for contrast

### Avatar Management Features
```php
// Upload new avatar
$livewire->uploadAvatar($photoFile);

// Remove avatar (with confirmation)
$livewire->removeAvatar();

// Automatic cleanup of old avatars when replaced
// Old avatar files are automatically deleted from storage
```

## User Profile Data Structure

### Extended User Profile Fields
The User model includes comprehensive profile information beyond basic authentication:

**Personal Information:**
```php
$user->full_name           // Complete legal name
$user->social_name         // Preferred/social name
$user->cpf                 // Brazilian tax ID (validated)
$user->rg_number          // Brazilian ID number
$user->birth_date         // Date of birth (cast to Carbon)
$user->phone              // Contact phone number
```

**Address Information:**
```php
$user->cep                // Brazilian postal code (validated)
$user->state              // State/province
$user->city               // City
$user->neighborhood       // Neighborhood/district
$user->street             // Street name
$user->street_number      // Building number
$user->complement         // Apartment/unit number
$user->identity_territory // Regional/cultural identity
```

**University Information:**
```php
$user->university         // Institution name
$user->course            // Course/program of study
$user->university_function // Role at university
$user->education_level    // Current education level
```

**Socioeconomic Information:**
```php
$user->gender             // Gender identity
$user->race_ethnicity     // Race/ethnicity
$user->has_disability     // Boolean - has disability
$user->disability_type    // Type of disability
$user->other_disability_type // Other disability description
```

### Data Privacy & Security
```php
// User model hides sensitive data in API responses
protected $hidden = ['password', 'remember_token'];

// Always check authorization before displaying sensitive fields
if (auth()->user()->isAdmin() || auth()->id() === $user->id) {
    // Show full profile
}

// Use policies for fine-grained access control
if (Gate::allows('view-profile', $user)) {
    // Display profile data
}
```

## PowerGrid Data Tables

### Overview
PowerGrid is used for advanced data tables in admin interfaces with built-in search, filtering, sorting, and export capabilities.

### Configuration
```php
// config/livewire-powergrid.php
'theme' => \App\PowerGrid\Themes\TailwindApp::class,  // Custom theme
'filter' => 'outside',  // Filters displayed outside table (collapsed)
'persist_driver' => 'cookies',  // State persistence
```

### Flatpickr Date Picker
PowerGrid includes Flatpickr with Portuguese locale support:
```php
'flatpickr' => [
    'locales' => [
        'pt_BR' => [
            'locale' => 'pt',
            'dateFormat' => 'd/m/Y H:i',
            'enableTime' => true,
            'time_24hr' => true,
        ],
    ],
],
```

### Creating PowerGrid Components
```php
use PowerComponents\LivewirePowerGrid\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Column;

class UserTable extends PowerGridComponent
{
    public function setUp(): array
    {
        return [
            PowerGrid::header()
                ->showSearchInput()
                ->showToggleColumns(),
            
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }
    
    public function datasource()
    {
        return User::query()
            ->with(['enrolledCourses', 'teachingCourses']);
    }
    
    public function columns(): array
    {
        return [
            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),
            
            Column::make('Email', 'email')
                ->sortable()
                ->searchable(),
            
            Column::make('Role', 'role')
                ->sortable(),
            
            Column::make('Created At', 'created_at')
                ->sortable(),
        ];
    }
}
```

### PowerGrid Best Practices
- Use PowerGrid for admin data tables with complex filtering needs
- Configure filters outside table for better mobile UX
- Leverage built-in search, sorting, and pagination
- Use custom `TailwindApp` theme for consistent styling
- Export to XLSX/CSV for reporting needs
- Cache datasource queries for better performance

### Export Functionality
```php
// PowerGrid supports OpenSpout for exports
'exportable' => [
    'default' => 'openspout_v4',
    'openspout_v4' => [
        'xlsx' => ExportToXLS::class,
        'csv' => ExportToCsv::class,
    ],
],
```

## Testing Guidelines
- Write Pest tests for all features
- Use Feature tests for Livewire components
- Test authorization and access control
- Test database relationships and queries
- Test validation rules
- Use `actingAs()` to test different user roles
- Mock external services and APIs

## Translation & Localization

### Supported Languages
- **English (en)**: Default language
- **Portuguese Brazil (pt_BR)**: Full translation support

### Translation Files Structure
```
resources/lang/
├── en/
│   ├── auth.php          # Authentication messages
│   ├── courses.php       # Course-related text
│   ├── settings.php      # Settings interface
│   └── validation.php    # Validation messages
├── pt_BR/
│   ├── auth.php
│   ├── courses.php
│   ├── settings.php
│   └── validation.php
└── pt_BR.json           # JSON translations for Blade
```

### Translation Best Practices
```php
// Always use translation helpers for user-facing text
__('auth.login')
__('courses.title', ['name' => $course->name])

// In Blade views
{{ __('common.save') }}
@lang('messages.welcome', ['name' => $user->name])

// Pluralization
trans_choice('messages.assignments', $count)
```

### User Locale Preference
```php
// User model has locale field
$user->locale;  // 'en' or 'pt_BR'

// Apply user's locale preference
App::setLocale($user->locale ?? config('app.locale'));

// In middleware or controller
if (auth()->check()) {
    app()->setLocale(auth()->user()->locale ?? 'en');
}
```

### Adding New Translations
1. Add translation key to `resources/lang/en/{file}.php`
2. Add corresponding translation to `resources/lang/pt_BR/{file}.php`
3. Use descriptive key structure: `section.subsection.key`
4. Keep translations in sync between languages
5. Use placeholders for dynamic content: `:attribute`, `:count`, `:name`

**Example:**
```php
// resources/lang/en/courses.php
'enrollment' => [
    'success' => 'Successfully enrolled in :course',
    'already_enrolled' => 'You are already enrolled in this course',
],

// resources/lang/pt_BR/courses.php
'enrollment' => [
    'success' => 'Inscrito com sucesso em :course',
    'already_enrolled' => 'Você já está inscrito neste curso',
],
```

### Translation in Livewire Components
```php
// In Livewire component methods
session()->flash('success', __('courses.created'));

// In component properties
public function getHeaderProperty()
{
    return __('dashboard.welcome', ['name' => $this->user->name]);
}
```

## File Structure
```
app/
├── Console/Commands/         # Artisan commands
├── Http/
│   ├── Controllers/         # Traditional controllers (minimal usage)
│   └── Middleware/          # Role-based middleware
├── Livewire/               # Livewire components (primary UI)
│   ├── Admin/              # Admin-only components
│   ├── Professor/          # Professor-only components
│   ├── Student/            # Student-only components
│   └── Components/         # Shared components
├── Models/                 # Eloquent models
└── Rules/                  # Custom validation rules

resources/
├── views/
│   ├── livewire/           # Livewire component views
│   ├── admin/              # Admin layouts
│   ├── professor/          # Professor layouts
│   └── student/            # Student layouts
└── lang/                   # Translation files

database/
├── migrations/             # Database schema
├── seeders/               # Data seeders
└── factories/             # Model factories
```

## Common Development Tasks

### Adding a New Feature
1. Create migration if needed: `php artisan make:migration create_xxx_table`
2. Create/update model with relationships
3. Create Livewire component: `php artisan make:livewire Folder/ComponentName`
4. Implement component logic with authorization
5. Create view using Flux UI components
6. Add routes if needed
7. Write tests
8. Update translations

### Database Queries Best Practices
- Always eager load relationships to prevent N+1 queries
- Use `select()` to limit columns when loading large datasets
- Implement pagination for lists
- Use database transactions for multi-step operations
- Add database indexes for frequently queried columns

### Performance Optimization
- Cache frequently accessed data
- Use lazy loading for modal/tab content
- Implement pagination for large datasets
- Optimize images and assets
- Use `defer` attribute for non-critical scripts

## Important Notes
- **Role Context**: Always consider which role is using a feature (Admin/Professor/Student)
- **Authorization**: Every action must verify user permissions
- **Validation**: All user inputs must be validated
- **Relationships**: Leverage Eloquent relationships extensively
- **Modular Support**: Account for both single and modular course structures
- **Cascade Deletes**: Be mindful of relationship integrity when deleting records
- **Real-time Updates**: Use Livewire for dynamic interactions without page reloads

## CLI Commands & Artisan Console

### Custom Artisan Commands

#### Module Management
```bash
# Backfill primary professors for modules
# Ensures each module has a primary_professor_id set
# Attaches primary professor to module in module_user pivot table
php artisan modules:backfill-primary-professor
```

**What it does:**
- Finds modules without primary professors
- Assigns first available professor from course
- Ensures professor is attached to module with correct role

#### Course Structure Conversion
```bash
# Convert single-structure course to modular
php artisan courses:convert-to-modular {course_id}

# Convert with specific professor assignment
php artisan courses:convert-to-modular {course_id} --assign={professor_user_id}
```

**What it does:**
- Creates default "Module 1" for the course
- Moves all existing lessons to the new module
- Preserves lesson order and reindexes starting at 1
- Sets primary professor (auto-selected or specified)

### Development Commands
```bash
# Start development server with all services
# Runs: Laravel server + Queue listener + Vite dev server
composer dev

# Run test suite
composer test

# Format code with Laravel Pint
php artisan pint

# Run specific test file
php artisan test tests/Feature/AvatarTest.php

# Run tests with coverage
php artisan test --coverage
```

### Database Commands
```bash
# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Refresh database (drop all tables and re-migrate)
php artisan migrate:fresh

# Seed database
php artisan db:seed
php artisan db:seed --class=LmsSeeder

# Reset and seed
php artisan migrate:fresh --seed
```

### Cache & Optimization Commands
```bash
# Clear all caches
php artisan optimize:clear

# Clear specific caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Storage Commands
```bash
# Create storage symlink (required for file uploads)
php artisan storage:link

# Clear expired password reset tokens
php artisan auth:clear-resets
```

### Creating Custom Commands
```php
// app/Console/Commands/CustomCommand.php
namespace App\Console\Commands;

use Illuminate\Console\Command;

class CustomCommand extends Command
{
    // Command signature with arguments and options
    protected $signature = 'app:custom {argument} {--option=default}';
    
    // Command description
    protected $description = 'Description of what the command does';
    
    public function handle()
    {
        // Get argument and option
        $argument = $this->argument('argument');
        $option = $this->option('option');
        
        // Output styles
        $this->info('Information message');
        $this->warn('Warning message');
        $this->error('Error message');
        $this->line('Regular message');
        
        // Ask for input
        $name = $this->ask('What is your name?');
        
        // Confirm action
        if ($this->confirm('Do you wish to continue?')) {
            // Proceed
        }
        
        // Progress bar
        $users = User::all();
        $bar = $this->output->createProgressBar(count($users));
        
        foreach ($users as $user) {
            // Process user
            $bar->advance();
        }
        
        $bar->finish();
        
        // Return success or error code
        return Command::SUCCESS;
        // or return Command::FAILURE;
    }
}
```

## Development Environment
- **Server**: Laravel Artisan or Laragon
- **Database**: MySQL via Laragon
- **Frontend**: Vite dev server with HMR
- **Queue**: Synchronous (can be configured for Redis/database)

## Environment-Based Feature Configuration

### Registration Control
The system supports environment-based feature toggles for better control in production environments.

#### Enable/Disable User Registration
```env
# .env file
REGISTRATION_ENABLED=false  # Default: false (disabled)
```

**Implementation Pattern:**
```php
// config/app.php
'registration_enabled' => env('REGISTRATION_ENABLED', false),

// routes/web.php - Conditional route registration
if (config('app.registration_enabled')) {
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
}
```

**What Happens When Disabled:**
- `/register` route returns 404 (not registered)
- "Sign up" link automatically hidden on login page
- Existing users unaffected
- Admins can still create users manually

**Testing After Configuration Change:**
```bash
# Always clear caches after env changes
php artisan config:clear
php artisan route:clear

# Optional: cache for production
php artisan config:cache
php artisan route:cache
```

### Feature Flag Pattern
```php
// Create feature flags in config/app.php
'features' => [
    'registration' => env('REGISTRATION_ENABLED', false),
    'file_uploads' => env('FILE_UPLOADS_ENABLED', true),
    'announcements' => env('ANNOUNCEMENTS_ENABLED', true),
    'analytics' => env('ANALYTICS_ENABLED', false),
],

// Check feature flags in code
if (config('app.features.file_uploads')) {
    // Show upload interface
}

// In Blade views
@if(config('app.features.announcements'))
    <livewire:announcements />
@endif
```

### Environment-Specific Configuration
```env
# Development
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Production
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Staging
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://staging.yourdomain.com
```

**Best Practices:**
- Default to secure/restrictive settings (features disabled)
- Document all environment variables in `.env.example`
- Clear caches after changing configuration
- Use feature flags for gradual rollouts
- Test feature toggles in staging before production

## When Generating Code

### Core Principles
1. **Follow Established Patterns**: Always reference existing components for consistency
2. **Use Flux UI Components**: Never write custom HTML/Tailwind when Flux components exist
3. **Authorization First**: Check user permissions in `mount()` before loading any data
4. **Validate Everything**: All user inputs must have validation rules
5. **Eloquent Relationships**: Use relationships over raw queries and joins
6. **Descriptive Comments**: Explain complex business logic and edge cases
7. **Course Structure Awareness**: Always check `$course->isModular()` when dealing with courses
8. **Bilingual Support**: Use `__()` helper for all user-facing strings (EN/PT-BR)
9. **Test Coverage**: Write Pest tests for new features and bug fixes
10. **Laravel Best Practices**: Follow official Laravel and Livewire documentation

### Specific Patterns to Follow

**File Uploads:**
- Use polymorphic `FileAttachment` model
- Implement `WithFileUploads` trait
- Validate file types, sizes, and dimensions
- Clean up old files when replacing/deleting
- Store with UUID filenames for security

**User Profile Data:**
- Respect extended profile fields (personal, address, university, socioeconomic)
- Check authorization before displaying sensitive information
- Use User model helper methods: `hasAvatar()`, `initials()`, `avatar_display`

**Avatar Display:**
- Always use `<x-avatar>` component, never implement manually
- Fallback to initials with consistent colors is automatic

**PowerGrid Tables:**
- Use for admin interfaces with complex filtering
- Apply custom `TailwindApp` theme
- Configure filters outside table

**Validation:**
- Use Livewire `#[Validate]` attributes
- Leverage custom rules: `CpfValidation`, `CepValidation`
- Provide translated error messages

**Error Handling:**
- Always wrap database operations in try-catch
- Log errors with context using `\Log::error()`
- Show user-friendly translated messages
- Use database transactions for multi-step operations

**Feature Flags:**
- Check `config('app.features.xxx')` before showing optional features
- Default to disabled for new features in production

**Translations:**
- Add to both `resources/lang/en/` and `resources/lang/pt_BR/`
- Use descriptive key structure: `section.subsection.key`
- Include placeholders for dynamic content

**Console Commands:**
- Provide descriptive signatures with arguments/options
- Use output styles: `info()`, `warn()`, `error()`
- Show progress bars for long operations
- Return proper success/failure codes

## Project Documentation Files

The repository includes detailed feature documentation:
- `FILE_UPLOAD_README.md` - Complete file upload/attachment system documentation
- `docs/AVATAR_FEATURE.md` - Avatar system implementation guide
- `REGISTRATION_FEATURE.md` - Registration control feature documentation
- `TRANSLATION_README.md` - Translation and localization guide
- `TRANSLATION_STATUS.md` - Current translation completion status
- `docs/loading-components.md` - Loading states and component patterns
- `README.md` - Main project documentation and setup guide

**Reference these files when:**
- Implementing file upload features
- Working with user avatars
- Managing registration/authentication
- Adding translations
- Creating loading states

## External References
- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Livewire 3 Documentation](https://livewire.laravel.com/docs)
- [Flux UI Documentation](https://fluxui.dev/docs)
- [Tailwind CSS 4 Documentation](https://tailwindcss.com/docs)
- [Pest PHP Documentation](https://pestphp.com/docs)
- [PowerGrid Documentation](https://livewire-powergrid.com)

---

**Last Updated:** October 2025  
**Project:** Rede Logos LMS  
**Laravel Version:** 12.x  
**Livewire Version:** 3.x


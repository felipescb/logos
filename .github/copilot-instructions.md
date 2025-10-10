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
- **Course**: Container for learning content with professor/student assignments
- **Module**: Organizational unit for modular courses with primary professor
- **Lesson**: Content unit with ordering, title, description, duration
- **Assignment**: Gradable task with due dates and max grade
- **Submission**: Student's assignment submission with grade and feedback
- **LessonProgress**: Tracks student completion of lessons
- **Announcement**: Course-level communication from professors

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

## Testing Guidelines
- Write Pest tests for all features
- Use Feature tests for Livewire components
- Test authorization and access control
- Test database relationships and queries
- Test validation rules
- Use `actingAs()` to test different user roles
- Mock external services and APIs

## Translation & Localization
- Support for Portuguese (pt_BR) and English (en)
- Use `__()` helper for all user-facing strings
- Translation files located in `resources/lang/`
- Follow existing translation key structure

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

## CLI Commands
- `php artisan modules:backfill-primary-professor` - Ensure modules have primary professors
- `php artisan courses:convert-to-modular {course_id}` - Convert course to modular structure
- `composer dev` - Start dev server with queue listener and Vite
- `composer test` - Run Pest test suite
- `php artisan pint` - Format code with Laravel Pint

## Development Environment
- **Server**: Laravel Artisan or Laragon
- **Database**: MySQL via Laragon
- **Frontend**: Vite dev server with HMR
- **Queue**: Synchronous (can be configured for Redis/database)

## When Generating Code
1. Always follow the established patterns in existing components
2. Use Flux UI components instead of custom HTML/Tailwind
3. Implement proper authorization checks
4. Include validation for all user inputs
5. Use Eloquent relationships over raw queries
6. Write descriptive comments for complex logic
7. Consider both single and modular course structures
8. Support both English and Portuguese translations
9. Write tests for new features
10. Follow Laravel and Livewire best practices

## References
- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Livewire 3 Documentation](https://livewire.laravel.com/docs)
- [Flux UI Documentation](https://fluxui.dev/docs)
- [Tailwind CSS 4 Documentation](https://tailwindcss.com/docs)
- [Pest PHP Documentation](https://pestphp.com/docs)


# Security Audit Report — Rede Logos LMS

**Date:** 2026-03-30  
**Scope:** Full codebase review of all PHP source, configuration, routes, models, controllers, Livewire components, Volt components, views, events, notifications, seeders, and middleware.

---

## Executive Summary

The audit identified **5 Critical**, **8 High**, **9 Medium**, and **6 Low** severity findings across the application. The most serious issues involve debug/information-disclosure routes exposed in production, missing authorization checks in several Livewire components, file attachment downloads that bypass authentication entirely, mass-assignable sensitive fields on the User model, and excessive logging of user data.

---

## Critical Severity

### C-1: Debug Routes Expose Sensitive Application and User Data in Production

**Files:** `routes/web.php` (lines 16–27, 98–110, 195–203, 221–223)

Four debug routes are defined unconditionally (not gated behind `APP_DEBUG` or any environment check):

- **`GET /debug/locale`** — Returns the current locale, session locale, authenticated user's locale, and the `Accept-Language` header as JSON. No authentication required.
- **`GET /attachments/{id}/debug`** — Returns the file attachment's `id`, `file_path`, full filesystem path, and existence booleans as JSON. **No authentication required.** This reveals the server's absolute filesystem structure and confirms whether specific files exist on disk.
- **`GET /admin/test`** — Returns a plain-text string. While behind admin middleware, its existence is unusual.
- **`GET /admin/debug`** — Returns the authenticated admin's `user_id`, `name`, `email`, `role`, and `locale` as JSON. Behind admin middleware but still a data leak risk if the response is cached or logged.
- **`GET /admin/debug/courses`** — Returns all course IDs and names as JSON.

**Impact:** An unauthenticated attacker can probe `/attachments/{id}/debug` with sequential IDs to enumerate all file attachments, discover their storage paths, and confirm file existence. The `/debug/locale` endpoint leaks session and request metadata.

**Recommendation:** Remove all debug routes entirely, or gate them behind `app()->environment('local')`.

---

### C-2: File Attachment Downloads Bypass Authentication — Rely Solely on Signed URLs

**Files:** `routes/web.php` (line 93), `app/Http/Controllers/FileAttachmentController.php`

The attachment download route uses the `signed` middleware but has **no `auth` middleware**:

```php
Route::get('/attachments/{fileAttachment}/download', [FileAttachmentController::class, 'download'])
    ->middleware('signed')
    ->name('attachments.download');
```

The controller's `download()` method **does not call `isAuthorized()`** — the authorization method exists in the controller but is dead code (never invoked). Anyone possessing a valid signed URL can download any file, even after their account is deleted, their enrollment is revoked, or the URL is shared with unauthorized third parties.

Signed URLs expire after 1 hour (`FileAttachment::getFileUrlAttribute()` uses `now()->addHours(1)`), but during that window, the URL can be freely shared with anyone.

**Impact:** File attachments (which include student submissions, assignment materials, and course documents) can be accessed by anyone with a signed URL link, regardless of whether they have an account or permission.

**Recommendation:** Add `auth` middleware to the route and invoke the `isAuthorized()` method in the `download()` action.

---

### C-3: User Model `$fillable` Includes `role` — Enables Privilege Escalation via Mass Assignment

**File:** `app/Models/User.php` (line 26)

The User model's `$fillable` array includes `'role'`. This means any code path that calls `User::create($data)` or `$user->update($data)` with user-controlled input can set or change a user's role to `admin`.

Critically, the **registration form** (`auth/register.blade.php`) calls `User::create($validated)` where `$validated` comes from user input. While the registration validation only permits `first_name`, `last_name`, `email`, and `password`, the `$fillable` list also allows `role`. This means that a crafted Livewire request that injects a `role` field could potentially create an admin account.

Additionally, the profile settings form (`settings/profile-new.blade.php`) calls `$user->update(...)` with many fields — if the validation rules or form ever expand, the `role` field could be inadvertently mass-assigned.

The admin `UserManagement` and `UserDataTable` components explicitly set `role` during user creation (which is correct), but the `$fillable` inclusion of `role` creates a systemic risk.

**Impact:** Potential privilege escalation from student to admin via mass assignment.

**Recommendation:** Remove `'role'` from `$fillable`. Explicitly set role only in admin user-management code using `$user->role = 'admin'; $user->save();` or similar.

---

### C-4: `Professor/StudentTracking::selectCourse()` — No Authorization Check (IDOR)

**File:** `app/Livewire/Professor/StudentTracking.php` (line 72)

The `selectCourse($courseId)` method loads **any course by ID** without verifying that the authenticated professor teaches it:

```php
public function selectCourse($courseId)
{
    $this->selectedCourse = Course::with(['students', 'lessons', 'assignments'])->findOrFail($courseId);
    // ... no authorization check
}
```

A professor can call this Livewire method with an arbitrary `courseId` to view the student roster, progress data, grades, and submission details for **any course in the system**.

**Impact:** Complete IDOR allowing any professor to access all student data across all courses.

**Recommendation:** Add `abort_unless($course->isTeaching(auth()->user()), 403)` in `selectCourse()`.

---

### C-5: `Professor/StudentDetail::mount()` — No Authorization Check

**File:** `app/Livewire/Professor/StudentDetail.php` (line 44)

The `mount(Course $course, User $student)` method sets the course and student but **never verifies** that the authenticated professor teaches the course or that the student is enrolled:

```php
public function mount(Course $course, User $student)
{
    $this->course = $course;
    $this->student = $student;
    // ... computes module IDs but never checks isTeaching()
}
```

While the route-level closure in `web.php` (line 327) does check `isAdmin() || isProfessor()` and enrollment, the Livewire component itself is also registered as `professor.student-tracking` and may be rendered from different contexts. The component should enforce its own authorization.

**Impact:** If the component is rendered outside the route closure's protection, any authenticated professor can view detailed grade and progress data for any student in any course.

**Recommendation:** Add `abort_unless($course->isTeaching(auth()->user()) || auth()->user()->isAdmin(), 403)` in `mount()`.

---

## High Severity

### H-1: `Professor/AnnouncementManagement::mount()` — No Course Access Check

**File:** `app/Livewire/Professor/AnnouncementManagement.php` (line 42)

The `mount()` method only sets `$this->course` without checking whether the professor teaches this course. A professor could create, edit, or delete announcements for any course.

**Recommendation:** Add `abort_unless($course->isTeaching(auth()->user()) || $course->hasAdminAccess(auth()->user()), 403)`.

---

### H-2: `Admin/AnnouncementManagement` — No Ownership Check on Edit/Delete

**File:** `app/Livewire/Admin/AnnouncementManagement.php` (lines 59, 122, 131)

Unlike the professor version which has `canManageAnnouncement()`, the admin version allows **any admin** to edit or delete any announcement without ownership checks. While admins have broad permissions, the `deleteAnnouncement()` method takes an `Announcement` model directly from user input without verifying it belongs to the given course:

```php
public function deleteAnnouncement(Announcement $announcement)
{
    $announcement->delete(); // No check that announcement belongs to $this->course
}
```

**Impact:** An admin could delete announcements from other courses by crafting the Livewire request.

**Recommendation:** Add `abort_unless($announcement->course_id === $this->course->id, 403)`.

---

### H-3: `Admin/CourseManagement::mount()` — No Admin Authorization Check

**File:** `app/Livewire/Admin/CourseManagement.php` (line 21)

The `mount()` method logs and initializes the course but **never checks if the user is an admin**. It relies entirely on route middleware. If this component is rendered outside admin routes (e.g., via a Livewire component tag in a non-admin view), any authenticated user could manage courses.

**Recommendation:** Add `abort_unless(auth()->user()->isAdmin(), 403)` in `mount()`.

---

### H-4: `Components/FileUpload::mount()` — No Authorization on Attachable Type/ID

**File:** `app/Livewire/Components/FileUpload.php` (line 48)

The `mount($attachableType, $attachableId, ...)` method accepts `attachableType` and `attachableId` as parameters with **no authorization check**. These are Livewire public properties that can be manipulated via the wire protocol:

```php
public function mount($attachableType, $attachableId, $uploadedBy = null)
{
    $this->attachableType = $attachableType;
    $this->attachableId = $attachableId;
    $this->uploadedBy = $uploadedBy ?? auth()->id();
    $this->loadAttachments();
}
```

An attacker could manipulate `attachableType` and `attachableId` to attach files to arbitrary assignments or submissions, or view attachments belonging to other records.

**Impact:** IDOR for file attachments — unauthorized file upload to arbitrary records and unauthorized viewing of attachment lists.

**Recommendation:** Validate that the authenticated user has access to the specified attachable entity. The parent component should enforce authorization before including `FileUpload`.

---

### H-5: `Student/Dashboard::selectCourse()` — Deferred Authorization Check

**File:** `app/Livewire/Student/Dashboard.php` (line 21)

The `selectCourse($courseId)` method loads a course by ID without checking enrollment:

```php
public function selectCourse($courseId)
{
    $this->selectedCourse = Course::with(['lessons.assignments', 'professors'])->findOrFail($courseId);
}
```

The enrollment check only happens later in `render()`. Between the Livewire method call and the render, the course data (including lessons, assignments, professor names) is loaded into the component's public state and could be exfiltrated via Livewire's wire protocol.

**Recommendation:** Add enrollment check directly in `selectCourse()`.

---

### H-6: `Admin/CourseUserAssignment::assignUsers()` — Destructive Detach-All Pattern

**File:** `app/Livewire/Admin/CourseUserAssignment.php` (line 123)

The `assignUsers()` method calls `$this->course->users()->detach()` before re-attaching selected users. If the operation fails mid-way (e.g., database error after detach but before attach), **all course enrollments are lost** with no way to recover.

```php
$this->course->users()->detach();
// If error occurs here, all users are detached with no rollback
```

**Impact:** Data loss of all course enrollments on partial failure. No `DB::transaction()` wrapper.

**Recommendation:** Wrap the entire operation in `DB::transaction()`, or use `sync()` instead of detach-then-attach.

---

### H-7: Session Encryption Disabled by Default

**File:** `.env.example` (line 38), `config/session.php` (line 55)

Session encryption is disabled by default (`SESSION_ENCRYPT=false`). With database-backed sessions, session data is stored in plaintext in the database. If the database is compromised, all session data (including authentication tokens) is exposed.

**Recommendation:** Set `SESSION_ENCRYPT=true` in production environments.

---

### H-8: Registration Creates Users Without a `role` Field — Defaults to NULL

**File:** `resources/views/livewire/auth/register.blade.php` (line 36)

The registration form creates users via `User::create($validated)` where `$validated` contains only `name`, `email`, and `password` — there is no `role` set:

```php
event(new Registered(($user = User::create($validated))));
```

Since `role` has no database default and is not set during registration, new users get a `NULL` role. This means `isAdmin()`, `isProfessor()`, and `isStudent()` all return `false`, and the user falls through to the generic dashboard. Depending on how middleware and authorization checks handle null roles, this could lead to unexpected access patterns.

**Recommendation:** Explicitly set `'role' => 'student'` during registration.

---

## Medium Severity

### M-1: Excessive Debug Logging of User Data

**Files:** `app/Models/User.php` (lines 119–140), `app/Http/Middleware/SetLocale.php`, `app/Livewire/Student/StudentDashboard.php`, `app/Livewire/Admin/CourseManagement.php`, and many others.

The codebase contains extensive `\Log::info()` calls that log:
- User IDs, avatar paths, locale preferences (User model)
- Session locale, user locale, Accept-Language headers (SetLocale middleware)
- Course IDs, lesson data, error stack traces (various Livewire components)

In `User::hasAvatar()` and `getAvatarDisplayAttribute()`, every call logs user_id and avatar field data — these are called on every page render for every displayed user.

**Impact:** Log files accumulate PII (user IDs, avatar URLs, locale preferences). If logs are accessible or shipped to a logging service, this constitutes a data leak.

**Recommendation:** Remove verbose debug logging from models and frequently-called methods. Use `\Log::debug()` instead of `\Log::info()` for development diagnostics, and ensure production log level is set appropriately.

---

### M-2: `Artisan::call('view:clear')` Called in Admin CourseManagement

**File:** `app/Livewire/Admin/CourseManagement.php` (line 435)

The `saveModule()` method calls `\Artisan::call('view:clear')` on every module save. This clears the compiled view cache for the **entire application**, affecting all concurrent users and degrading performance.

**Impact:** Denial of service via cache clearing. Any admin saving a module triggers a global view cache flush.

**Recommendation:** Remove this call. Livewire components re-render automatically.

---

### M-3: Error Messages Expose Internal Details

**Files:** Multiple Livewire components

Several components expose raw exception messages to users:

- `Professor/CourseManagement.php` line 477: `$this->errorMessage = $errorPrefix . ': ' . $e->getMessage();`
- `Admin/UserDataTable.php` line 120: `'An error occurred while creating the user: ' . $e->getMessage()`
- `Admin/CourseUserAssignment.php` line 157: `'Error assigning users: ' . $e->getMessage()`
- `Settings/AvatarUpload.php` line 130: `'Failed to upload avatar: ' . $e->getMessage()`
- `Professor/CourseManagement.php` lines 453-454: Logs SQL query and bindings

**Impact:** Exception messages can reveal database schema, query details, file paths, and other internal information.

**Recommendation:** Log the full error details server-side and show a generic error message to users.

---

### M-4: Database Query and Bindings Logged in Error Handlers

**File:** `app/Livewire/Professor/CourseManagement.php` (lines 453-454)

```php
\Log::error('Database error saving lesson', [
    'message' => $e->getMessage(),
    'sql' => $e->getSql(),
    'bindings' => $e->getBindings()
]);
```

SQL queries and their parameter bindings are logged, which may include sensitive data.

**Recommendation:** Log only the error message and a sanitized context. Avoid logging raw SQL and bindings.

---

### M-5: Files Stored on `public` Disk — Directly Accessible via Web

**Files:** `app/Livewire/Components/FileUpload.php`, `app/Livewire/Student/AssignmentDetail.php`, `app/Livewire/Settings/AvatarUpload.php`

All file uploads (avatars, course images, lesson images, module images, assignment attachments, submission attachments) are stored on the `public` disk. With `storage:link`, these files are directly accessible via URL at `/storage/{path}` — bypassing the signed-URL download mechanism.

For example, submission attachments stored at `attachments/Submission/{random}.pdf` are accessible at `https://domain.com/storage/attachments/Submission/{random}.pdf` without any authentication.

The `FileAttachment` model generates signed URLs for downloads, but the raw file is still accessible directly through the storage symlink.

**Impact:** Any uploaded file (including student submissions and private documents) can be accessed directly if the attacker can guess or enumerate the filename.

**Recommendation:** Store sensitive files on the `local` (private) disk and serve them through an authenticated controller. Use the `public` disk only for genuinely public assets like course images.

---

### M-6: No CSRF Protection on Logout Route

**File:** `routes/web.php` (line 77)

The logout route is defined as a POST route with the `Logout` action class, which is correct. However, it is defined **outside** the `auth` middleware group. While Laravel's CSRF protection is global, the route should explicitly require authentication.

```php
Route::post('logout', App\Livewire\Actions\Logout::class)->name('logout');
```

**Recommendation:** Move the logout route inside the `auth` middleware group.

---

### M-7: Password Confirmation Timeout is 3 Hours

**File:** `config/auth.php` (line 113)

The `password_timeout` is set to 10800 seconds (3 hours). This is excessively long for a sensitive action confirmation window.

**Recommendation:** Reduce to 900 seconds (15 minutes) or less.

---

### M-8: Seeder Contains Hardcoded Weak Passwords

**File:** `database/seeders/LmsSeeder.php` (lines 18, 23, 28)

The seeder creates admin, professor, and student accounts with the password `password`. If this seeder is accidentally run in production, it creates accounts with trivially guessable credentials.

```php
'password' => bcrypt('password'),
```

**Impact:** If seed data exists in production, critical accounts have the password "password".

**Recommendation:** Use environment-specific passwords or skip seeding in production. Add a production guard.

---

### M-9: `trustProxies(at: '*')` Trusts All Proxies

**File:** `bootstrap/app.php` (line 14)

```php
$middleware->trustProxies(at: '*');
```

This trusts **all** proxy headers from any IP address. An attacker can spoof `X-Forwarded-For`, `X-Forwarded-Host`, and `X-Forwarded-Proto` headers to manipulate URL generation, bypass IP-based rate limiting, and forge the apparent client IP in logs.

**Recommendation:** Restrict trusted proxies to known proxy IPs (e.g., load balancer IPs).

---

## Low Severity

### L-1: Registration Route Gated by Config at Boot Time

**File:** `routes/web.php` (line 51)

The registration route availability is determined by `config('app.registration_enabled')` at route-registration time. If the config value changes (e.g., via database config or cache), the route won't update until the routes are re-cached. The `RegistrationEnabled` middleware exists but is not applied to the route.

**Recommendation:** Apply the `RegistrationEnabled` middleware to the register route instead of conditionally defining it.

---

### L-2: `User::hasAvatar()` and Avatar Display Accessor Log on Every Call

**File:** `app/Models/User.php` (lines 117-140)

These methods contain `\Log::info()` calls that fire on every page render for every user avatar display. This generates excessive log entries and leaks user metadata to logs.

**Recommendation:** Remove logging from these frequently-called accessors.

---

### L-3: No Rate Limiting on Livewire Actions

**Files:** All Livewire components

Livewire methods like `createUser()`, `saveGrade()`, `submitAssignment()`, `createAnnouncement()`, etc. have no rate limiting. An attacker could rapidly invoke these methods to create spam data or overload the server.

**Recommendation:** Apply throttling to sensitive Livewire actions using Laravel's `RateLimiter`.

---

### L-4: `UserDataTable::sortBy` Accepts Arbitrary Column Names via URL

**File:** `app/Livewire/Admin/UserDataTable.php` (line 18)

The `$sortBy` property is URL-bound and used directly in `orderBy()`:

```php
#[Url]
public $sortBy = 'name';
// ...
->orderBy($this->sortBy, $this->sortDir)
```

While Eloquent's `orderBy` is parameterized and generally safe from SQL injection, an attacker could cause errors by providing non-existent column names, potentially revealing table structure in error messages.

**Recommendation:** Validate `$sortBy` against an allowlist of valid column names.

---

### L-5: `ManualController` Reads Markdown Files Without Path Validation

**File:** `app/Http/Controllers/ManualController.php` (line 38)

The controller uses `$page['file']` (from a hardcoded array) to build a file path. While the slug is validated against the `$pages` array keys (preventing path traversal), the hardcoded file names could theoretically be manipulated if the array were ever populated from a dynamic source.

**Impact:** Currently low risk due to hardcoded values. No path traversal possible with current implementation.

**Recommendation:** Add `realpath()` validation to ensure the resolved path stays within the expected directory.

---

### L-6: Notification Payloads Include Internal IDs

**Files:** All notification `toArray()` methods

Notification payloads stored in the `notifications` table include internal entity IDs (`submission_id`, `assignment_id`, `course_id`, `student_id`, `author_id`). These are visible to users through the notification bell and notification log admin page.

**Impact:** Minor information disclosure of internal database IDs.

**Recommendation:** This is generally acceptable for an internal LMS but be aware if switching to a public-facing API.

---

## Summary Table

| ID | Severity | Category | Component | Description |
|----|----------|----------|-----------|-------------|
| C-1 | Critical | Info Disclosure | routes/web.php | Debug routes expose filesystem paths, user data |
| C-2 | Critical | Broken Auth | FileAttachmentController | Downloads bypass authentication |
| C-3 | Critical | Privilege Escalation | User model | `role` in `$fillable` enables mass assignment |
| C-4 | Critical | IDOR | StudentTracking | Any professor can access any course |
| C-5 | Critical | IDOR | StudentDetail | No authorization in mount() |
| H-1 | High | Broken Auth | Prof/AnnouncementMgmt | No course access check in mount() |
| H-2 | High | IDOR | Admin/AnnouncementMgmt | No course ownership check on delete |
| H-3 | High | Broken Auth | Admin/CourseManagement | No admin check in mount() |
| H-4 | High | IDOR | FileUpload component | Arbitrary attachable type/id |
| H-5 | High | IDOR | Student/Dashboard | Deferred enrollment check |
| H-6 | High | Data Loss | CourseUserAssignment | No transaction on detach-all |
| H-7 | High | Config | Session | Encryption disabled by default |
| H-8 | High | Logic | Registration | Users created with NULL role |
| M-1 | Medium | Info Disclosure | Multiple | Excessive PII in logs |
| M-2 | Medium | Availability | Admin/CourseManagement | Artisan view:clear on save |
| M-3 | Medium | Info Disclosure | Multiple | Raw exception messages shown |
| M-4 | Medium | Info Disclosure | Prof/CourseManagement | SQL queries logged |
| M-5 | Medium | Broken Auth | File uploads | Public disk bypasses auth |
| M-6 | Medium | Auth | routes/web.php | Logout outside auth middleware |
| M-7 | Medium | Config | auth.php | 3-hour password timeout |
| M-8 | Medium | Credentials | LmsSeeder | Hardcoded weak passwords |
| M-9 | Medium | Config | bootstrap/app.php | Trusts all proxies |
| L-1 | Low | Config | routes/web.php | Registration gating at boot |
| L-2 | Low | Info Disclosure | User model | Excessive avatar logging |
| L-3 | Low | Availability | Livewire components | No rate limiting |
| L-4 | Low | Input Validation | UserDataTable | Unvalidated sort column |
| L-5 | Low | Input Validation | ManualController | File path construction |
| L-6 | Low | Info Disclosure | Notifications | Internal IDs in payloads |

---

## Positive Findings

The audit also identified several security best practices already in place:

1. **Password hashing** via Laravel's `hashed` cast on the User model
2. **Login rate limiting** with `RateLimiter` in the Volt login component
3. **Session regeneration** after login and invalidation on logout
4. **`$hidden`** array on User model correctly hides `password` and `remember_token`
5. **Email verification** flow is properly implemented with signed URLs
6. **Soft deletes** on User model prevent permanent accidental deletion
7. **CSRF protection** is globally applied via Laravel's middleware
8. **Input validation** is present on most Livewire component actions
9. **Authorization checks** are properly implemented in `Professor/CourseManagement`, `Professor/CourseStudents`, `Professor/GradeAssignment`, and most student components
10. **File upload validation** enforces MIME types and size limits
11. **Password reset** uses Laravel's built-in signed tokens with throttling
12. **Reset password token** is `#[Locked]` to prevent tampering in Livewire

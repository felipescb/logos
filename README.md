# Rede Logos - Learning Management System (LMS)

A full-stack, "Google Classroom-like" online course platform built with Laravel, Livewire 3, Tailwind CSS, and Flux UI. This Learning Management System is designed to manage courses, content, student progress, and assignments with role-based access control.

## 🚀 Features

### 🔐 Authentication & Authorization
- **Laravel Breeze** authentication scaffolding
- **Role-based access control** (Admin, Professor, Student)
- **Custom middleware** for role enforcement
- **Secure user management** with password hashing

### 👨‍💼 Admin Interface
- **User Management**: Create, edit, delete users with role assignment
- **Course Management**: Create, edit, delete courses
- **User Assignment**: Assign professors and students to courses
- **System Overview**: Monitor course statistics and user counts

### 👨‍🏫 Professor Interface
- **Course Dashboard**: View all assigned courses
- **Lesson Management**: Create, edit, delete lessons with content
- **Assignment Management**: Create, edit, delete assignments with due dates
- **Student Submissions**: View and grade student assignments
- **Feedback System**: Provide detailed feedback and numeric grades

### 👨‍🎓 Student Interface
- **Course Dashboard**: View enrolled courses
- **Lesson Access**: Browse course content and materials
- **Assignment Submission**: Submit answers with real-time validation
- **Grade Tracking**: View grades, feedback, and submission status
- **Progress Monitoring**: Track assignment completion and grades

### 🎨 User Interface
- **Modern Design**: Built with Tailwind CSS for responsive layouts
- **Flux UI Components**: Professional UI components (modals, forms, tables)
- **Real-time Updates**: Livewire 3 for dynamic, interactive interfaces
- **Mobile Responsive**: Optimized for all device sizes

## 🛠 Technical Stack

- **Backend**: Laravel 12.x (Latest)
- **Frontend Interactivity**: Livewire 3 (Full-page components, wire:model.live)
- **Database**: MySQL with migrations
- **Styling**: Tailwind CSS 4.x
- **UI Components**: Flux UI component library
- **Authentication**: Laravel Breeze
- **Validation**: Livewire attributes with real-time validation

## 📋 Requirements

- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL 8.0+
- Laravel 12.x

## 🚀 Installation & Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd logos
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
cp .env.example .env
```

Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=logos_lms
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Run Database Migrations
```bash
php artisan migrate
```

### 6. Seed the Database
```bash
php artisan db:seed --class=LmsSeeder
```

### 7. Build Frontend Assets
```bash
npm run build
```

### 8. Start the Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## 👥 Default Users

After running the seeder, you'll have these test accounts:

### Admin Account
- **Email**: `admin@logos.com`
- **Password**: `password`
- **Access**: Full system administration

### Professor Accounts
- **Email**: `maria.silva@logos.com`
- **Password**: `password`
- **Access**: Course management and grading

- **Email**: `joao.santos@logos.com`
- **Password**: `password`
- **Access**: Course management and grading

### Student Accounts
- **Email**: `ana.costa@logos.com`
- **Password**: `password`
- **Access**: Course enrollment and assignment submission

- **Email**: `pedro.oliveira@logos.com`
- **Password**: `password`
- **Access**: Course enrollment and assignment submission

- **Email**: `carla.ferreira@logos.com`
- **Password**: `password`
- **Access**: Course enrollment and assignment submission

## 🗄 Database Schema

### Core Tables
- **`users`**: User accounts with roles (admin, professor, student)
- **`courses`**: Course information and descriptions
- **`course_user`**: Many-to-many relationship between users and courses
- **`lessons`**: Course lessons with content and ordering
- **`assignments`**: Lesson assignments with due dates and grading
- **`submissions`**: Student assignment submissions with grades and feedback

### Key Relationships
- Users can be enrolled in multiple courses with specific roles
- Courses contain multiple lessons in sequential order
- Lessons have multiple assignments
- Students submit assignments that professors grade
- All relationships maintain referential integrity with cascade deletes

## 🔧 System Architecture

### Livewire Components
- **Admin Components**: User and course management
- **Professor Components**: Course management, lesson/assignment creation, grading
- **Student Components**: Course viewing, assignment submission
- **Shared Components**: Navigation, layouts, and common UI elements

### Middleware
- **AdminMiddleware**: Restricts access to admin-only routes
- **ProfessorMiddleware**: Restricts access to professor-only routes
- **StudentMiddleware**: Restricts access to student-only routes

### Models & Relationships
- **User Model**: Role checking methods and course relationships
- **Course Model**: User management and content organization
- **Lesson Model**: Content management and ordering
- **Assignment Model**: Submission tracking and grading
- **Submission Model**: Grade calculations and feedback

## 📱 Usage Guide

### For Administrators
1. **Login** with admin credentials
2. **Navigate** to Admin section in sidebar
3. **Manage Users**: Create, edit, delete users and assign roles
4. **Manage Courses**: Create courses and assign professors/students
5. **Monitor System**: View course statistics and user counts

### For Professors
1. **Login** with professor credentials
2. **View Dashboard**: See all assigned courses
3. **Manage Courses**: Click on a course to manage content
4. **Create Lessons**: Add lesson content with titles and descriptions
5. **Create Assignments**: Set assignments with due dates and max grades
6. **Grade Submissions**: Review and grade student submissions with feedback

### For Students
1. **Login** with student credentials
2. **View Dashboard**: See all enrolled courses
3. **Browse Courses**: Click on courses to view lessons and assignments
4. **Submit Assignments**: Complete and submit assignment answers
5. **Track Progress**: View grades, feedback, and submission status

## 🧰 CLI Tools

### Modules: Backfill Primary Professor
- Ensures each module has a `primary_professor_id` set and that this professor is attached to the module in `module_user` with role `professor`.
- Use when you add modular courses to an existing database or if modules were created before enforcing primary professor selection.

Usage:
```bash
php artisan modules:backfill-primary-professor
```

Notes:
- If a module has no `primary_professor_id`, the first professor assigned to its course will be used (if available).
- If the primary professor is not attached to the module pivot, it will be attached automatically.

### Courses: Convert Single Course To Modular
- Converts an existing single-structure course (Course → Lessons) into modular (Course → Modules → Lessons).
- Creates a default module “Module 1”, assigns all existing lessons to it in their current order, and sets the module’s primary professor.

Usage:
```bash
# Convert and auto-pick the first course professor as primary (if present)
php artisan courses:convert-to-modular {course_id}

# Convert and explicitly set primary professor by user ID
php artisan courses:convert-to-modular {course_id} --assign={professor_user_id}
```

Notes:
- Replace `{course_id}` with the numeric ID of the course to convert.
- If `--assign` is omitted, the first professor attached to the course will be set as the primary professor (if available).
- Existing lesson order is preserved; lessons are moved under the new default module and reindexed starting at 1.

## 🔒 Security Features

- **Role-based Access Control**: Users can only access features appropriate to their role
- **Input Validation**: All forms use Livewire validation with real-time feedback
- **SQL Injection Protection**: Laravel Eloquent ORM with prepared statements
- **CSRF Protection**: Built-in Laravel CSRF token validation
- **Password Security**: Secure password hashing with Laravel Hash facade
- **Route Protection**: Middleware-based route access control

## 🎨 Customization

### Styling
- **Tailwind CSS**: Customize colors, spacing, and components
- **Flux UI**: Modify component styles and behaviors
- **Responsive Design**: Adjust breakpoints and mobile layouts

### Functionality
- **Livewire Components**: Extend or modify component behavior
- **Database Schema**: Add new fields or tables as needed
- **Validation Rules**: Customize form validation requirements
- **Role Permissions**: Modify access control logic

## 🚀 Deployment

### Production Requirements
- **Web Server**: Nginx or Apache
- **PHP**: 8.2+ with required extensions
- **Database**: MySQL 8.0+ or PostgreSQL
- **Cache**: Redis or Memcached (recommended)
- **Queue**: Supervisor for background job processing

### Deployment Steps
1. **Set Environment**: Configure production environment variables
2. **Optimize**: Run `php artisan config:cache` and `php artisan route:cache`
3. **Assets**: Build and deploy frontend assets
4. **Database**: Run migrations on production database
5. **Permissions**: Set proper file and directory permissions
6. **SSL**: Configure HTTPS for security

## 🐛 Troubleshooting

### Common Issues
- **Migration Errors**: Ensure database credentials are correct
- **Permission Issues**: Check file permissions for storage and cache directories
- **Asset Loading**: Verify `npm run build` completed successfully
- **Livewire Issues**: Clear cache with `php artisan optimize:clear`

### Debug Mode
Enable debug mode in `.env` for detailed error messages:
```env
APP_DEBUG=true
APP_ENV=local
```

## 📚 API Documentation

The system is primarily built with Livewire components, but you can extend it with API endpoints for:
- **Mobile Applications**: RESTful API for mobile app integration
- **Third-party Integrations**: Webhook support for external systems
- **Data Export**: CSV/Excel export functionality
- **Bulk Operations**: API endpoints for bulk user/course management

## 🤝 Contributing

1. **Fork** the repository
2. **Create** a feature branch
3. **Make** your changes with proper documentation
4. **Test** thoroughly
5. **Submit** a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:
- **Documentation**: Check this README and code comments
- **Issues**: Report bugs via GitHub issues
- **Community**: Join Laravel and Livewire communities for help

## 🔮 Future Enhancements

Potential features for future versions:
- **File Uploads**: Support for document and media uploads
- **Video Integration**: Embedded video lessons and streaming
- **Discussion Forums**: Student-professor communication tools
- **Calendar Integration**: Due date reminders and scheduling
- **Analytics Dashboard**: Learning progress and performance metrics
- **Mobile App**: Native mobile applications for iOS/Android
- **API Integration**: Third-party LMS integrations
- **Multi-language Support**: Internationalization for global use

---

**Built with ❤️ using Laravel, Livewire 3, Tailwind CSS, and Flux UI**

*Rede Logos LMS - Empowering Education Through Technology*

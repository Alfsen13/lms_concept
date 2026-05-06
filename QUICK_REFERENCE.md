# LMS Quick Reference Guide

## ⚡ Quick Start (5 minutes)

```bash
cd c:\xampp\htdocs\lms
composer install && npm install
cp .env.example .env
php artisan key:generate
# Edit .env with database credentials
php artisan migrate:fresh --seed
npm run build
php artisan serve
# Open http://localhost:8000 in browser
```

## 🔑 Quick Login Credentials

```
Admin:    admin@lms.com / password123
Teacher:  budi.santoso@lms.com / password123
Student:  ahmad@lms.com / password123
```

## 📂 File Locations Reference

| Component   | Location                              |
| ----------- | ------------------------------------- |
| Models      | `app/Models/`                         |
| Controllers | `app/Http/Controllers/`               |
| Migrations  | `database/migrations/`                |
| Seeder      | `database/seeders/DatabaseSeeder.php` |
| Views       | `resources/views/`                    |
| Routes      | `routes/web.php`                      |
| Middleware  | `app/Http/Middleware/CheckRole.php`   |
| Styles      | `resources/css/app.css`               |
| Config      | `.env`                                |

## 🎯 Key Files to Know

```
Landing Page:        resources/views/landing.blade.php
Dashboard:           resources/views/dashboard.blade.php
Video Player:        resources/views/videos/show.blade.php
Admin Dashboard:     resources/views/admin_dashboard.blade.php
User Model:          app/Models/User.php (has role methods)
Material Model:      app/Models/Material.php (has canAccess())
Routes:              routes/web.php
Middleware:          app/Http/Middleware/CheckRole.php
```

## 🔑 Role Methods in User Model

```php
$user->isGeneral()    // true for general role
$user->isMurid()      // true for student role
$user->isGuru()       // true for teacher role
$user->isOperator()   // true for operator role
$user->isVerified()   // true if verified
```

## 🚀 Common Commands

```bash
# Serve the application
php artisan serve

# Run frontend dev server
npm run dev

# Build production assets
npm run build

# Fresh database
php artisan migrate:fresh --seed

# Clear cache
php artisan cache:clear

# Database shell
php artisan tinker

# Generate migration
php artisan make:migration create_table_name

# Create model
php artisan make:model ModelName

# Create controller
php artisan make:controller ControllerName
```

## 🛡️ Security Checklist

- [x] CSRF tokens on forms
- [x] Password hashing
- [x] Role-based middleware
- [x] Model authorization
- [x] Input validation
- [x] Verified flag requirement

## 🎨 Styling Tips

- Use Tailwind CSS classes
- Primary colors: blue-600, indigo-600
- Spacing: Use multiples of 4 (p-4, mt-6, gap-8)
- Responsive: sm: (640px), md: (768px), lg: (1024px)

## 📊 Database Quick Reference

```sql
-- Find user by email
SELECT * FROM users WHERE email = 'admin@lms.com';

-- Find classes by teacher
SELECT * FROM class_rooms WHERE teacher_id = 1;

-- Find students in class
SELECT u.* FROM users u
JOIN enrollments e ON u.id = e.user_id
WHERE e.class_id = 1;

-- Find public materials
SELECT * FROM materials WHERE access_level = 'public';

-- Find pending teachers
SELECT * FROM users WHERE role = 'guru' AND verified = false;
```

## 🎥 Interactive Video Setup Steps

1. **Create Video**
    - Go to Class → Videos → Create
    - Enter title and video URL
    - Save

2. **Create Questions**
    - Go to Quizzes → Create Quiz
    - Add questions (multiple choice or essay)
    - Save

3. **Assign to Timestamp**
    - View Video
    - Enter timestamp in seconds (e.g., 30)
    - Select question
    - Click "Add Interactive Moment"

4. **Test**
    - Login as student
    - Watch video
    - At timestamp, video pauses and quiz appears
    - Answer question
    - Video resumes

## 🧪 Testing User Flows

### Student Flow

```
Register → Login → Browse Classes → Join Class
→ View Materials → Take Quiz → Watch Video → Answer Questions
```

### Teacher Flow

```
Register as Guru → Await Approval → Login → Create Class
→ Add Materials → Create Quiz → Create Video → Assign Questions to Timeline
```

### Operator Flow

```
Login as Admin → Go to /admin → View Pending Teachers
→ Approve/Reject Teachers → Monitor System
```

## ⚙️ Configuration

### .env Critical Settings

```
APP_NAME=LMS
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64:...

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=lms
DB_USERNAME=root
DB_PASSWORD=
```

## 🔗 Important URLs

```
Landing:           http://localhost:8000/
Dashboard:         http://localhost:8000/dashboard
Classes:           http://localhost:8000/classes
Admin:             http://localhost:8000/admin
Profile:           http://localhost:8000/profile
Login:             http://localhost:8000/login
Register:          http://localhost:8000/register
```

## 💡 Quick Tips

1. **Migrations**: Always create migrations first, then models
2. **Relationships**: Use Eloquent relationships, not raw queries
3. **Validation**: Validate in controller, not in model
4. **Views**: Use Blade templates, not PHP
5. **CSS**: Tailwind first, custom CSS last
6. **Images**: Use semantic icons, not image files
7. **API**: All returns are JSON-compatible

## 🐛 Debug Helpers

```php
// In controller or tinker
dd($variable)                    // Dump and die
dump($variable)                  // Dump
Log::info('message')            // Log message
auth()->user()                  // Current user
auth()->id()                    // Current user ID
Gate::authorize('action')       // Check authorization
```

## 📦 Dependencies

```
PHP 8.0+
Laravel 11.x
Tailwind CSS 3.x
MySQL 5.7+
Node.js 14+
npm 6+
```

## ✅ Pre-Deployment Checklist

```
[ ] php artisan migrate:fresh --seed
[ ] npm run build
[ ] php artisan cache:clear
[ ] Test all user flows
[ ] Verify database backup
[ ] Check .env is not in git
[ ] Set APP_DEBUG=false for production
[ ] Configure mail service
[ ] Set up error logging
```

## 📞 Quick Help

**Issue**: Page shows blank  
**Fix**: `npm run build && php artisan cache:clear`

**Issue**: Database error  
**Fix**: Check .env, verify MySQL running, run migrations

**Issue**: 404 on route  
**Fix**: Check routes/web.php, verify controller exists

**Issue**: Permission denied  
**Fix**: `chmod -R 775 storage bootstrap/cache`

**Issue**: CSS not applying  
**Fix**: Rebuild assets: `npm run build`

---

**Keep this guide nearby while developing!**

Generated: April 22, 2026

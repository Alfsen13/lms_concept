# LMS (Learning Management System) - Complete Documentation

A modern, full-featured Learning Management System built with Laravel and Tailwind CSS.

## 🎯 Features

### User Roles

1. **General (Guest)** - Can view landing page and public materials
2. **Student (Murid)** - Can join classes, access class materials, take quizzes
3. **Teacher (Guru)** - Can create classes, manage materials, create quizzes (after verification)
4. **Operator (Admin)** - Can verify/reject teachers, manage system

### Core Features

- ✅ Role-based authentication and authorization
- ✅ Modern responsive landing page
- ✅ Class management (create, edit, delete, join)
- ✅ Material management (text, PDF, video, HTML5)
- ✅ Access level control (public, class-only, private)
- ✅ Quiz system with multiple choice and essay questions
- ✅ **Interactive video player** with timestamps
- ✅ Automatic pause at quiz moments
- ✅ Real-time quiz answer collection
- ✅ Progress tracking
- ✅ Dashboard for each role

## 🚀 Installation & Setup

### Prerequisites

- PHP 8.0+
- MySQL/MariaDB
- Composer
- Node.js & npm

### Step-by-Step Setup

1. **Clone or Extract Project**

```bash
cd c:\xampp\htdocs\lms
```

2. **Install Dependencies**

```bash
composer install
npm install
npm run build
```

3. **Environment Configuration**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Configuration**
   Edit `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run Migrations**

```bash
php artisan migrate
```

6. **Seed Database with Test Data**

```bash
php artisan db:seed
```

7. **Start Development Server**

```bash
php artisan serve
```

8. **Start Vite (for frontend)** (in another terminal)

```bash
npm run dev
```

Visit: `http://localhost:8000`

## 📋 Test Accounts

After running the seeder, use these accounts to test:

### Operator (Admin)

- Email: `admin@lms.com`
- Password: `password123`
- Role: Operator (can approve/reject teachers)

### Verified Teacher

- Email: `budi.santoso@lms.com`
- Password: `password123`
- Role: Teacher (can create classes)

### Unverified Teacher

- Email: `siti.nurhaliza@lms.com`
- Password: `password123`
- Role: Teacher (needs operator approval)

### Student

- Email: `ahmad@lms.com` or `nisa@lms.com`
- Password: `password123`
- Role: Student (can join classes)

### Guest

- Email: `guest@lms.com`
- Password: `password123`
- Role: General (can view public materials only)

## 📁 Project Structure

```
lms/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── ClassRoom.php
│   │   ├── Material.php
│   │   ├── Quiz.php
│   │   ├── Question.php
│   │   ├── Option.php
│   │   ├── Answer.php
│   │   ├── Video.php
│   │   └── VideoEvent.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── ClassRoomController.php
│   │   │   ├── MaterialController.php
│   │   │   ├── QuizController.php
│   │   │   ├── QuestionController.php
│   │   │   └── VideoController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Providers/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── views/
│   │   ├── landing.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── classes/
│   │   ├── materials/
│   │   ├── quizzes/
│   │   ├── questions/
│   │   └── videos/
│   └── css/
│       └── app.css
└── routes/
    └── web.php
```

## 🔑 Role-Based Access Control

### Public Routes

- `/` - Landing page (visible to everyone)

### Guest Routes (Authenticated, any role)

- `/dashboard` - Role-specific dashboard
- `/classes` - View all classes
- `/profile` - User profile management

### Teacher Routes (Verified `guru` role only)

- `/classes/create` - Create new class
- `/classes/{id}/materials/create` - Create material
- `/classes/{id}/quizzes/create` - Create quiz
- `/classes/{id}/videos/create` - Create video

### Student Routes (`murid` role)

- `/classes/{id}/join` - Join a class
- Can view materials they have access to
- Can take quizzes

### Operator Routes (`operator` role)

- `/admin` - View teacher management dashboard
- `/admin/teachers/{id}/approve` - Approve teacher
- `/admin/teachers/{id}/reject` - Reject teacher

## 🎓 Usage Guide

### For Guests

1. Visit the landing page at `/`
2. View public courses and materials
3. Register/Login to access more features

### For Teachers

1. Register as a teacher (role: guru)
2. Wait for operator approval
3. Once approved, create classes via dashboard
4. Add materials, quizzes, and videos to classes
5. Manage student enrollments

### For Students

1. Register as a student (role: murid)
2. Browse available classes on `/classes`
3. Join classes to access materials
4. Complete quizzes and watch videos
5. Track progress on dashboard

### For Operators

1. Login with operator account
2. Visit `/admin` dashboard
3. Review pending teacher applications
4. Approve or reject teacher accounts

## 🎬 Interactive Video Feature

The LMS includes an advanced interactive video player:

### For Teachers

1. Upload or link a video in class
2. Create quiz questions
3. Define timestamps where questions should appear
4. When students watch, video automatically pauses at timestamps
5. Students answer questions before continuing

### For Students

1. Watch videos in class
2. When a timestamp is reached, a quiz appears automatically
3. Answer the question (multiple choice or essay)
4. Video resumes after answering

### Technical Details

- Video events are defined with timestamps in seconds
- Questions are linked to video events
- JavaScript monitors video playback
- Automatic pause/resume functionality
- AJAX for submitting answers without page reload

## 📊 Database Schema

### Users

- id, name, email, password, role (enum), verified, email_verified_at, timestamps

### ClassRooms

- id, title, description, teacher_id (FK), timestamps

### Enrollments (pivot)

- id, user_id (FK), class_id (FK), timestamps

### Materials

- id, title, content, type (text/pdf/video/html5), access_level (public/class/private), class_id (FK), teacher_id (FK), timestamps

### Quizzes

- id, title, description, class_id (FK), teacher_id (FK), timestamps

### Questions

- id, question_text, type (multiple_choice/essay), quiz_id (FK), timestamps

### Options

- id, option_text, is_correct, question_id (FK), timestamps

### Answers

- id, answer_text, option_id (FK), question_id (FK), user_id (FK), timestamps

### Videos

- id, title, video_url, description, class_id (FK), teacher_id (FK), timestamps

### VideoEvents

- id, video_id (FK), timestamp, question_id (FK), timestamps

## 🔐 Security Features

- Password hashing with bcrypt
- CSRF protection on all forms
- Role-based access control middleware
- Model policies for authorization
- Input validation on all forms
- Soft deletes for auditing (can be implemented)

## 🎨 UI/UX Features

- Modern responsive design with Tailwind CSS
- Smooth animations and transitions
- Role-specific dashboards
- Intuitive navigation
- Progress indicators
- Modal popups for quizzes
- Sidebar navigation for authenticated users
- Professional color scheme (blue/indigo)

## 📱 Responsive Design

- Mobile-first approach
- Breakpoints: sm (640px), md (768px), lg (1024px), xl (1280px)
- Touch-friendly buttons and forms
- Optimized for all screen sizes

## 🛠️ Development Commands

```bash
# Start development server
php artisan serve

# Compile frontend assets
npm run dev
npm run build

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Clear cache
php artisan cache:clear

# Fresh migration and seed
php artisan migrate:fresh --seed
```

## 🐛 Troubleshooting

### Database Connection Issues

- Verify MySQL is running
- Check `.env` database credentials
- Ensure `lms` database exists

### Missing Dependencies

```bash
composer install
npm install
```

### Frontend Not Loading

```bash
npm run dev
# or
npm run build
```

### Permission Denied

```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

## 📝 API Endpoints

### Classes

- `GET /classes` - List all classes
- `POST /classes` - Create class (teacher only)
- `GET /classes/{id}` - View class details
- `PUT /classes/{id}` - Update class (teacher only)
- `DELETE /classes/{id}` - Delete class (teacher only)
- `POST /classes/{id}/join` - Join class (student only)

### Materials

- `GET /classes/{id}/materials` - List materials
- `POST /classes/{id}/materials` - Create material (teacher only)
- `GET /classes/{id}/materials/{mid}` - View material
- `PUT /classes/{id}/materials/{mid}` - Update material (teacher only)
- `DELETE /classes/{id}/materials/{mid}` - Delete material (teacher only)

### Quizzes

- `GET /classes/{id}/quizzes` - List quizzes
- `POST /classes/{id}/quizzes` - Create quiz (teacher only)
- `GET /classes/{id}/quizzes/{qid}` - View quiz
- `PUT /classes/{id}/quizzes/{qid}` - Update quiz (teacher only)
- `DELETE /classes/{id}/quizzes/{qid}` - Delete quiz (teacher only)
- `POST /classes/{id}/quizzes/{qid}/submit` - Submit quiz answers (student only)

### Videos

- `GET /classes/{id}/videos` - List videos
- `POST /classes/{id}/videos` - Upload video (teacher only)
- `GET /classes/{id}/videos/{vid}` - View video with player
- `POST /classes/{id}/videos/{vid}/assign` - Assign question to timestamp (teacher only)
- `POST /classes/{id}/videos/{vid}/answer` - Submit answer to video question (student only)

### Admin

- `GET /admin` - Admin dashboard (operator only)
- `POST /admin/teachers/{id}/approve` - Approve teacher (operator only)
- `POST /admin/teachers/{id}/reject` - Reject teacher (operator only)

## 🚀 Future Enhancements

- Progress percentage calculation
- Certificates/badges
- Assignment submissions
- Discussion forums
- Video recording
- Email notifications
- SMS alerts
- Mobile app
- Advanced analytics
- Social features

## 📄 License

This project is provided as-is for educational purposes.

## 👥 Support

For issues or questions, please check the code documentation and comments.

---

**Version**: 1.0.0  
**Last Updated**: April 22, 2026  
**Laravel Version**: 11.x  
**PHP Version**: 8.0+

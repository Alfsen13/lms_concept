# Laravel LMS UI System - Quick Reference Guide

## What Was Built

### 1. Landing Page (Public)

- **Route:** `GET /`
- **Controller:** `LandingController@index`
- **View:** `resources/views/landing.blade.php`
- **Features:**
    - Role-aware navbar
    - Hero section with CTA
    - Features showcase (3 cards)
    - Public materials grid
    - Latest classes grid
    - CTA section
    - Footer with links

### 2. Authentication Pages

#### Login Page

- **Route:** `GET /login`
- **View:** `resources/views/auth/login.blade.php`
- **Features:**
    - Centered card layout
    - Email & password fields
    - Remember me checkbox
    - Forgot password link
    - Beautiful gradient background

#### Register Page

- **Route:** `GET /register`
- **View:** `resources/views/auth/register.blade.php`
- **Features:**
    - Full name input
    - Email input
    - **Role selection** (murid/guru)
    - Password confirmation
    - Terms checkbox
    - Dynamic role info display
    - JavaScript for real-time feedback

### 3. Reusable Components

Located in `resources/views/components/`

#### Button Component

```blade
<x-button variant="primary" size="lg">Click Me</x-button>
```

Variants: primary, secondary, danger, success, outline
Sizes: sm, md, lg, full

#### Feature Card Component

```blade
<x-feature-card
    title="Feature"
    description="Description"
    icon="🎯"
    color="blue"
/>
```

#### Material Card Component

```blade
<x-material-card :material="$material" />
```

### 4. Core Logic

#### Role-Based User Registration

**File:** `app/Http/Controllers/Auth/RegisteredUserController.php`

```php
// Role Validation
'role' => ['required', 'in:murid,guru'],

// Verification Logic
$verified = $request->role === 'murid' ? true : false;

// Create User
$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => Hash::make($request->password),
    'role' => $request->role,
    'verified' => $verified,  // murid: true, guru: false
]);
```

#### Role-Based Dashboard Routing

```blade
@if(auth()->user()->role === 'guru')
    Dashboard Guru
@elseif(auth()->user()->role === 'murid')
    Dashboard Murid
@elseif(auth()->user()->role === 'operator')
    Dashboard Operator
@endif
```

### 5. JavaScript Features

#### Navbar Scroll Effect

```javascript
// Navbar background changes on scroll
window.addEventListener("scroll", function () {
    const navbar = document.querySelector("nav");
    if (window.scrollY > 50) {
        navbar.classList.add("bg-white", "shadow-lg");
        navbar.classList.remove("bg-white/95");
    }
});
```

#### Smooth Scrolling

```javascript
// Smooth scroll to sections
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        document
            .querySelector(this.getAttribute("href"))
            .scrollIntoView({ behavior: "smooth" });
    });
});
```

#### Dynamic Role Info

```javascript
// Shows role-specific information
roleSelect.addEventListener("change", function () {
    if (this.value === "murid") {
        roleInfo.textContent = "✓ Active immediately";
    } else if (this.value === "guru") {
        roleInfo.textContent = "⚠ Pending admin approval";
    }
});
```

### 6. Tailwind CSS Classes

**Responsive Grid:**

```blade
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
    {{-- 1 col on mobile, 2 on medium, 3 on large --}}
</div>
```

**Color Variants:**

```blade
{{-- Backgrounds --}}
bg-blue-600, bg-green-600, bg-purple-600, bg-red-600

{{-- Gradients --}}
bg-gradient-to-br from-blue-50 to-indigo-100

{{-- Shadows --}}
shadow-md, hover:shadow-lg

{{-- Rounded --}}
rounded-lg, rounded-xl
```

---

## File Checklist

✅ `app/Http/Controllers/LandingController.php` - Main landing controller
✅ `app/Http/Controllers/Auth/RegisteredUserController.php` - Updated with role logic
✅ `resources/views/landing.blade.php` - Complete landing page
✅ `resources/views/auth/login.blade.php` - Styled login form
✅ `resources/views/auth/register.blade.php` - Styled register with roles
✅ `resources/views/layouts/app.blade.php` - Updated with JS
✅ `resources/views/components/button.blade.php` - Button component
✅ `resources/views/components/feature-card.blade.php` - Feature card
✅ `resources/views/components/material-card.blade.php` - Material card
✅ `routes/web.php` - Landing route added
✅ `UI_SYSTEM_DOCUMENTATION.md` - Full documentation

---

## Database Requirements

User table must have:

```sql
ALTER TABLE users ADD COLUMN role VARCHAR(50) DEFAULT 'murid';
ALTER TABLE users ADD COLUMN verified BOOLEAN DEFAULT FALSE;
```

Or use the existing migration that adds these columns.

---

## How to Test

1. **Landing Page**

    ```
    Visit: http://localhost/
    Should see: Hero, features, materials, classes sections
    ```

2. **Register New Murid**

    ```
    Click Register → Fill form → Select "Siswa (Murid)" → Submit
    Should: Be logged in and verified immediately
    ```

3. **Register New Guru**

    ```
    Click Register → Fill form → Select "Guru (Pengajar)" → Submit
    Should: Be logged in but verified = false (needs admin approval)
    ```

4. **Login**

    ```
    Visit: http://localhost/login
    Test: Email/password validation, remember me, forgot password link
    ```

5. **Responsive Design**
    ```
    Test: Resize browser
    Mobile, Tablet, Desktop views should work properly
    ```

---

## Customization Tips

### Change Colors

Edit `tailwind.config.js`:

```javascript
theme: {
    colors: {
        primary: '#2563eb',  // Change primary color
    }
}
```

### Change Logo

In `landing.blade.php`:

```blade
<span class="text-white font-bold text-lg">YOUR LOGO</span>
```

### Add More Features

In `landing.blade.php`, duplicate the feature card section or use component:

```blade
<x-feature-card title="New Feature" description="..." icon="📱" color="red" />
```

### Modify Materials Grid

In `LandingController.php`:

```php
->limit(9)  // Change from 6 to 9 materials
->paginate(10)  // Add pagination
```

---

## Performance Notes

- ✅ Lazy loading components
- ✅ Optimized images (emojis instead)
- ✅ Minimal JavaScript
- ✅ CSS optimized by Tailwind
- ✅ Responsive design reduces load on mobile

---

## Security Notes

- ✅ CSRF token in all forms
- ✅ Password hashing with Hash::make()
- ✅ Input validation in controller
- ✅ Auth middleware on protected routes
- ✅ Role-based access control ready

---

## Browser Support

- Chrome/Edge: ✅ Full support
- Firefox: ✅ Full support
- Safari: ✅ Full support
- IE11: ❌ Not supported (Tailwind CSS)

---

## Support Files

- `UI_SYSTEM_DOCUMENTATION.md` - Complete documentation
- This file - Quick reference
- Blade files - Self-documented with comments
- Components - Reusable across project

---

Generated: April 26, 2026
Laravel: Latest
Tailwind CSS: Latest

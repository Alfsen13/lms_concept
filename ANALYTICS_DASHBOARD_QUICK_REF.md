# Analytics Dashboard - Quick Reference Guide

## 🚀 Quick Start

### Access Dashboard
```
URL: /analytics
Auth: Operator role required
```

### API Endpoints

| Endpoint | Method | Auth | Purpose |
|----------|--------|------|---------|
| `/api/analytics/stats` | GET | operator | Overall statistics |
| `/api/analytics/classes` | GET | operator | Students per class |
| `/api/analytics/scores` | GET | operator | Quiz scores + participation |
| `/api/analytics/users` | GET | operator | Users by role |
| `/api/analytics/enrollment-trend` | GET | operator | 30-day enrollment trend |
| `/api/analytics/teacher` | GET | guru | Teacher-specific data |
| `/api/analytics/operator` | GET | operator | Operator-specific data |

## 📊 Charts Overview

### 1. Students Per Class (Bar Chart)
```javascript
// Data structure
{
    labels: ['Class A', 'Class B', 'Class C'],
    data: [25, 18, 12]
}
```

### 2. Users by Role (Doughnut Chart)
```javascript
{
    labels: ['Teachers', 'Students', 'Operators', 'General'],
    data: [5, 35, 2, 3]
}
```

### 3. Enrollment Trend (Line Chart)
```javascript
{
    labels: ['Mar 24', 'Mar 25', '...', 'Apr 22'],
    data: [5, 3, 7, 2, ...]
}
```

### 4. Average Quiz Scores (Bar Chart)
```javascript
{
    labels: ['Class A', 'Class B', 'Class C'],
    data: [78.5, 82.1, 75.3]
}
```

### 5. Quiz Participation (Horizontal Bar)
```javascript
{
    labels: ['Quiz 1', 'Quiz 2', '...'],
    data: [45, 38, 32, ...]
}
```

## 💻 Code Examples

### Fetch Statistics
```javascript
async function getStats() {
    const res = await fetch('/api/analytics/stats');
    const data = await res.json();
    console.log(data.total_users);
    console.log(data.average_quiz_score);
}
```

### Fetch Class Data
```javascript
async function getClassesData() {
    const res = await fetch('/api/analytics/classes');
    const data = await res.json();
    // data.labels: class names
    // data.data: student counts
    // data.details: full details
}
```

### Fetch Enrollment Trends
```javascript
async function getTrends() {
    const res = await fetch('/api/analytics/enrollment-trend');
    const data = await res.json();
    // data.labels: dates
    // data.data: enrollment counts
}
```

## 🎨 Colors Used

```javascript
const colors = {
    blue: '#3B82F6',      // Students per class
    green: '#10B981',     // Quiz scores
    yellow: '#F59E0B',    // Participation
    purple: '#8B5CF6',    // Secondary
    red: '#EF4444',       // Alerts
};

// Role colors
const roleColors = {
    'guru': '#3B82F6',     // Teacher - Blue
    'murid': '#10B981',    // Student - Green
    'operator': '#F59E0B', // Operator - Yellow
    'general': '#EF4444'   // General - Red
};
```

## 📱 Responsive Breakpoints

```css
/* Mobile: Single column */
grid-cols-1

/* Tablet: 2 columns */
md:grid-cols-2

/* Desktop: 4 columns (cards) or 2 columns (charts) */
lg:grid-cols-4
lg:grid-cols-2
```

## 🔧 Common Customizations

### Change Auto-Refresh Interval
```javascript
// In resources/views/analytics/dashboard.blade.php
// Line: setInterval(() => {

// From: 5 * 60 * 1000 (5 minutes)
// To: 10 * 60 * 1000 (10 minutes)
setInterval(() => loadDashboardData(), 10 * 60 * 1000);
```

### Change Chart Colors
```javascript
// In createStudentsPerClassChart function
const colors = [
    '#YOUR_COLOR_1',
    '#YOUR_COLOR_2',
    '#YOUR_COLOR_3'
];
```

### Disable Auto-Refresh
```javascript
// Remove or comment out the setInterval block
// Around line 450 in dashboard.blade.php
```

### Change Chart Type
```javascript
// Change from 'bar' to other types
charts.classesChart = new Chart(ctx, {
    type: 'bar', // 'line', 'pie', 'doughnut', etc.
    ...
});
```

## 🐛 Debugging

### Check Chart Data
```javascript
// In browser console
console.log(charts);  // View all chart instances
console.log(charts.classesChart.data);  // Specific chart data
```

### Monitor API Calls
```javascript
// Browser DevTools → Network tab
// Filter: XHR
// Watch: /api/analytics/* calls
```

### View Database Queries
```php
// In Laravel tinker
php artisan tinker
> DB::enableQueryLog();
> App\Services\AnalyticsService::getDashboardStats();
> dd(DB::getQueryLog());
```

## 📈 Data Accuracy Tips

1. **Verify Data**: Check database directly
   ```sql
   SELECT COUNT(*) FROM users;
   SELECT COUNT(*) FROM classes;
   SELECT COUNT(*) FROM enrollments;
   ```

2. **Check Calculations**: Verify aggregate functions
   ```sql
   SELECT AVG(score) FROM quiz_results;
   SELECT role, COUNT(*) FROM users GROUP BY role;
   ```

3. **Monitor Joins**: Ensure proper LEFT JOIN usage
   ```sql
   SELECT * FROM classes
   LEFT JOIN enrollments ON classes.id = enrollments.class_id;
   ```

## 🔐 Security Checklist

- ✅ All endpoints require authentication
- ✅ Only operators can access dashboard
- ✅ CSRF tokens included automatically
- ✅ No sensitive user data exposed
- ✅ Aggregated data only

## ⚡ Performance Tips

1. **Database Indexing**
   ```sql
   CREATE INDEX idx_enrollments_class_id ON enrollments(class_id);
   CREATE INDEX idx_quiz_results_quiz_id ON quiz_results(quiz_id);
   CREATE INDEX idx_users_role ON users(role);
   ```

2. **Query Caching**
   ```php
   // Add to AnalyticsService methods
   cache()->remember('analytics:stats', now()->addHours(1), function () {
       return $this->getDashboardStats();
   });
   ```

3. **Lazy Loading**
   - Charts load only when needed
   - API calls only on dashboard access
   - No pre-rendering of unused charts

## 🧪 Testing Commands

### Test API Endpoints
```bash
# Get statistics
curl http://localhost:8000/api/analytics/stats \
  -H "Authorization: Bearer YOUR_TOKEN"

# Get class data
curl http://localhost:8000/api/analytics/classes \
  -H "Authorization: Bearer YOUR_TOKEN"

# Get enrollment trends
curl http://localhost:8000/api/analytics/enrollment-trend \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Create Test Data
```php
// Seed database with test data
php artisan tinker

// Create users
>>> for ($i = 1; $i <= 50; $i++) {
    App\Models\User::create([
        'name' => "User $i",
        'email' => "user$i@test.com",
        'password' => bcrypt('password'),
        'role' => ['guru', 'murid', 'operator'][rand(0, 2)],
        'verified' => true
    ]);
}

// Create classes
>>> for ($i = 1; $i <= 5; $i++) {
    App\Models\ClassRoom::create([
        'title' => "Class $i",
        'teacher_id' => 1,
        'description' => "Description $i"
    ]);
}
```

## 📞 Support Resources

### Documentation Files
- [ANALYTICS_DASHBOARD.md](ANALYTICS_DASHBOARD.md) - Full documentation
- [ANALYTICS_DASHBOARD_QUICK_REF.md](ANALYTICS_DASHBOARD_QUICK_REF.md) - This file

### Code Files
- `app/Services/AnalyticsService.php`
- `app/Http/Controllers/Api/AnalyticsController.php`
- `resources/views/analytics/dashboard.blade.php`

### External Resources
- Chart.js: https://www.chartjs.org/
- Laravel Eloquent: https://laravel.com/docs/eloquent
- Tailwind CSS: https://tailwindcss.com/

## ⚙️ Configuration

### Database Setup
```php
// Ensure migrations run
php artisan migrate

// Verify tables exist
php artisan tinker
>>> DB::getSchemaBuilder()->getTableListing();
```

### Environment Variables
No new environment variables needed. Uses existing:
- `APP_URL`
- `DB_HOST`, `DB_DATABASE`, etc.

### Cache Configuration
Optional: Update `.env` to use Redis for caching
```
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## 🎯 Best Practices

1. **Always use proper authorization checks**
2. **Optimize queries before caching**
3. **Test with real data volumes**
4. **Monitor performance in production**
5. **Keep Chart.js updated**
6. **Document custom modifications**
7. **Backup database before schema changes**

## 📋 Checklist Before Production

- [ ] All API endpoints tested
- [ ] Dashboard loads without errors
- [ ] Charts render correctly
- [ ] Data is accurate
- [ ] Authorization working
- [ ] Mobile responsive checked
- [ ] Performance acceptable
- [ ] Browser compatibility verified
- [ ] Auto-refresh working
- [ ] Error messages display correctly

---

**Last Updated**: April 23, 2026
**Status**: Production Ready ✅

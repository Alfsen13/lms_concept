# AI-Based Recommendation System for LMS

## Overview

This document describes the AI-based recommendation system implementation for the Learning Management System (LMS). The system recommends materials to students based on their learning behavior and quiz performance.

---

## Architecture

### Components

1. **RecommendationService** - Core service for calculating recommendations
2. **StudentDashboardController** - Controller that serves recommendations to student dashboard
3. **RecommendationController (API)** - REST API endpoint for recommendations
4. **UserActivity** - Tracks student interactions with materials
5. **QuizResult** - Stores quiz performance data

### Data Flow

```
User Accesses Material
        ↓
MaterialController logs UserActivity
        ↓
StudentDashboardController requests recommendations
        ↓
RecommendationService calculates scores
        ↓
Recommendations displayed in student_dashboard.blade.php
```

---

## Recommendation Algorithm

### Logic Rules

The system combines multiple signals to recommend materials:

#### 1. **High Interaction Score** (views_count × 2)
- For each material viewed/accessed by a student
- Frequently accessed materials get higher scores
- Formula: `score += view_count * 2`

#### 2. **Weak Performance Bonus** (+3 per low-score quiz)
- If student scores < 60 on a quiz in a class
- Materials from that class get +3 bonus
- Helps students improve weak areas
- Formula: `score += low_quiz_count * 3`

#### 3. **Combined Scoring**
- Total score = (views_count × 2) + (low_quiz_count × 3)
- Materials ranked by score (descending)
- Top 5 recommendations returned

### Example Calculation

```
Material: "Database Basics" (Material ID: 5, Class: SQL 101)

User Activity:
- Viewed 3 times → views_count = 3
- Quiz Score: 45/100 in SQL 101 → low_quiz_count = 1

Recommendation Score:
= (3 × 2) + (1 × 3)
= 6 + 3
= 9.0
```

---

## Implementation Details

### 1. RecommendationService

**File**: `app/Services/RecommendationService.php`

**Main Method**: `getRecommendations($userId, $limit = 5)`

```php
// Returns top 5 accessible materials for user
$recommendations = $recommendationService->getRecommendations(auth()->id(), 5);
```

**Key Methods**:

- `calculateMaterialScore($materialId, $userId)` - Computes recommendation score
- `getAccessibleMaterials($userId)` - Gets materials user can access (public + enrolled classes)

### 2. Database Schema

**user_activities Table**:
```sql
- id: Primary Key
- user_id: Foreign Key (users)
- material_id: Foreign Key (materials)
- action: String ('view', 'start', 'complete', etc.)
- created_at, updated_at: Timestamps
```

**quiz_results Table**:
```sql
- id: Primary Key
- user_id: Foreign Key (users)
- quiz_id: Foreign Key (quizzes)
- score: Unsigned Small Integer (0-100)
- created_at, updated_at: Timestamps
```

**materials Table**:
```sql
- id: Primary Key
- title, content: Material information
- type: String ('text', 'pdf', 'video', 'html5')
- access_level: String ('public', 'class', 'private')
- class_id, teacher_id: Foreign Keys
- created_at, updated_at: Timestamps
```

### 3. StudentDashboardController

**File**: `app/Http/Controllers/StudentDashboardController.php`

**Route**: `GET /student`

**Responsibilities**:
- Authenticate user is a student (role:murid)
- Call RecommendationService to get recommendations
- Pass data to student_dashboard view
- Calculate learning progress stats

### 4. User Activity Tracking

**File**: `app/Http/Controllers/MaterialController.php`

**Method**: `show(ClassRoom $class, Material $material)`

When a material is viewed:
1. Check access permissions
2. Log UserActivity record with action='view'
3. Each view creates a new record (enabling view count)
4. Timestamps are captured for activity analysis

### 5. Frontend Display

**File**: `resources/views/student_dashboard.blade.php`

Features:
- Shows top 5 recommended materials
- Displays recommendation score
- Material metadata (title, class, teacher, type)
- CTA button to access material
- Responsive card design
- Fallback message when no recommendations

---

## API Endpoints

### GET /api/recommendations

**Authentication**: Required (Sanctum)
**Role**: Student (murid)

**Response**:
```json
[
  {
    "id": 1,
    "title": "Advanced Database Design",
    "content": "...",
    "type": "video",
    "access_level": "class",
    "class_id": 5,
    "teacher_id": 2,
    "recommendation_score": 9.5,
    "classRoom": { ... },
    "teacher": { ... }
  }
]
```

---

## Access Control

The system respects the LMS access control model:

1. **Public Materials**: Accessible to all authenticated users
2. **Class Materials**: Only accessible to enrolled students and teacher
3. **Private Materials**: Only accessible to the teacher

Recommendations only include materials the student can access.

---

## Usage Examples

### Getting Recommendations in Controller

```php
$service = new RecommendationService();
$recommendations = $service->getRecommendations(auth()->id(), 5);

foreach ($recommendations as $material) {
    echo $material->title; // Material title
    echo $material->recommendation_score; // Calculated score
}
```

### Direct Database Queries

```php
// Get user's activities
$activities = UserActivity::where('user_id', $userId)->get();

// Get low quiz scores
$lowScores = QuizResult::where('user_id', $userId)
    ->where('score', '<', 60)
    ->get();
```

---

## Customization

### Adjust Score Weights

Edit `RecommendationService.calculateMaterialScore()`:

```php
// Change view multiplier (currently 2)
$score += $viewsCount * 2;  // Increase to 3 for more emphasis

// Change low-score bonus (currently 3)
$score += $lowQuizCount * 3;  // Increase to 5 for more emphasis
```

### Change Recommendation Limit

Default is 5. Pass different value:

```php
// Get top 10 recommendations
$recommendations = $service->getRecommendations($userId, 10);
```

### Adjust Quiz Score Threshold

Currently < 60. Edit in `calculateMaterialScore()`:

```php
->where('score', '<', 60)  // Change to 70 or other threshold
```

---

## Testing

### Test View Tracking

1. Log in as student
2. Visit a material
3. Check `user_activities` table - new record should exist

### Test Recommendations

```bash
# Terminal command to test
php artisan tinker

>>> $service = new \App\Services\RecommendationService();
>>> $recs = $service->getRecommendations(1);
>>> $recs->map(fn($m) => [$m->title, $m->recommendation_score]);
```

### Test Low Score Bonus

1. As student: Take quiz and score < 60
2. Go to dashboard
3. Materials from that class should appear in recommendations

---

## Performance Considerations

### Optimizations Implemented

1. **Eager Loading**: Uses `->with(['classRoom', 'teacher'])` to prevent N+1
2. **Accessible Materials Filter**: Limits query scope early
3. **View Count**: Counts existing records rather than expensive calculations
4. **Caching**: Can be added via Laravel's cache layer

### Potential Improvements

1. Add Redis caching for recommendation results
2. Batch process recommendations for multiple users
3. Add index on `user_id`, `material_id`, `action` columns
4. Implement background job for periodic recommendation updates

---

## Troubleshooting

### No Recommendations Shown

**Check**:
1. Student has viewed materials? → Check `user_activities` table
2. Student has quiz scores? → Check `quiz_results` table
3. Materials are accessible? → Check `access_level` column
4. Student is enrolled in classes? → Check `enrollments` table

### Recommendations Not Updating

**Solution**:
- Clear Laravel cache: `php artisan cache:clear`
- Ensure UserActivity is being logged (check MaterialController.show)

### API Returns 401

**Cause**: Not authenticated
**Solution**: 
- Ensure Sanctum is configured
- Include auth token in request header

---

## Files Modified/Created

| File | Type | Description |
|------|------|-------------|
| `app/Services/RecommendationService.php` | Modified | Updated with new scoring algorithm |
| `app/Http/Controllers/StudentDashboardController.php` | Created | New controller for student dashboard |
| `app/Http/Controllers/MaterialController.php` | Modified | Added UserActivity logging |
| `app/Models/User.php` | Modified | Added relationships |
| `routes/api.php` | Created | API routes for recommendations |
| `routes/web.php` | Modified | Updated /student route |
| `resources/views/student_dashboard.blade.php` | Modified | Updated recommendations display |

---

## Version History

- **v1.0** (2026-04-24): Initial implementation
  - Scoring algorithm: views × 2 + low_scores × 3
  - Student dashboard integration
  - API endpoints
  - View tracking

---

## Support & Questions

For issues or questions about the recommendation system:
1. Check the troubleshooting section above
2. Review the implementation checklist
3. Examine database records for data flow
4. Test individual components in Laravel Tinker

---

*Last Updated: April 24, 2026*

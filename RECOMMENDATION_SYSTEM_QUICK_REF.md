# Recommendation System - Quick Reference

## 🎯 What It Does
Recommends materials to students based on:
- **Frequency of access** (views_count × 2)
- **Quiz performance** (low_score_bonus +3 if score < 60)

## 📊 Scoring Formula
```
Score = (views_count × 2) + (low_quiz_count × 3)
```

## 🔧 Key Components

### RecommendationService
- **Location**: `app/Services/RecommendationService.php`
- **Method**: `getRecommendations($userId, $limit = 5)`
- **Returns**: Collection of top 5 materials with scores

### StudentDashboardController
- **Location**: `app/Http/Controllers/StudentDashboardController.php`
- **Route**: `GET /student`
- **Passes**: `$recommendedMaterials` to view

### API Endpoint
- **Route**: `GET /api/recommendations`
- **Auth**: Required (Sanctum)
- **Role**: Student (murid)
- **Returns**: JSON array of recommendations

## 📱 Frontend
- **View**: `resources/views/student_dashboard.blade.php`
- **Section**: "🎯 Recommended For You"
- **Display**: Material cards with score badge

## 📈 Activity Tracking
When material viewed:
1. `MaterialController@show()` is called
2. `UserActivity` record created with `action='view'`
3. Each view = new record (enables counting)

## 🗄️ Database Tables

### user_activities
- `user_id`, `material_id`, `action`, `timestamps`

### quiz_results
- `user_id`, `quiz_id`, `score`, `timestamps`

### materials
- `title`, `content`, `type`, `access_level`, `class_id`

## 🚀 Usage

### Get Recommendations
```php
$service = app(RecommendationService::class);
$materials = $service->getRecommendations(auth()->id(), 5);
```

### Test in Tinker
```bash
php artisan tinker
>>> $s = new \App\Services\RecommendationService();
>>> $s->getRecommendations(1)->map(fn($m) => [$m->title, $m->recommendation_score]);
```

## ⚙️ Configuration

| Setting | Location | Current Value |
|---------|----------|--------------|
| View weight | `calculateMaterialScore()` | ×2 |
| Low score bonus | `calculateMaterialScore()` | +3 |
| Low score threshold | `calculateMaterialScore()` | < 60 |
| Default limit | `getRecommendations()` | 5 |

## ✅ Verification Checklist

- [ ] `/student` route loads student dashboard
- [ ] Recommendations display with scores
- [ ] User activity logged when material accessed
- [ ] API endpoint `/api/recommendations` works
- [ ] Low quiz scores trigger recommendations
- [ ] Access control respected (public/class/private)

## 🐛 Debug Commands

```bash
# Clear cache
php artisan cache:clear

# Check user activities
php artisan tinker
>>> \App\Models\UserActivity::where('user_id', 1)->count();

# Check quiz results
>>> \App\Models\QuizResult::where('user_id', 1)->where('score', '<', 60)->count();

# Get recommendations
>>> app(\App\Services\RecommendationService::class)->getRecommendations(1);
```

## 📝 Notes

- Recommendations only include accessible materials
- View counts accumulate (each access = new record)
- API requires authentication
- Scores can exceed 100 (additive formula)
- Recommendations update in real-time

---

*For full documentation, see RECOMMENDATION_SYSTEM.md*

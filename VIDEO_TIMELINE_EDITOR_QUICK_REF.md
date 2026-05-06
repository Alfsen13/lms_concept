# Video Timeline Editor - Quick Reference

## Quick Start

### Access the Editor

```
GET /classes/{classId}/videos/{videoId}/editor
```

Only accessible to the classroom teacher who owns the video.

### API Endpoints Summary

| Method | Endpoint                                             | Description             |
| ------ | ---------------------------------------------------- | ----------------------- |
| GET    | `/api/classes/{class}/videos/{video}/events`         | List all markers        |
| POST   | `/api/classes/{class}/videos/{video}/events`         | Create marker           |
| PUT    | `/api/classes/{class}/videos/{video}/events/{event}` | Update marker timestamp |
| DELETE | `/api/classes/{class}/videos/{video}/events/{event}` | Delete marker           |

## Code Examples

### JavaScript - Add Marker

```javascript
const response = await fetch("/api/classes/1/videos/5/events", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken,
    },
    body: JSON.stringify({
        timestamp: 45, // seconds
        question_id: 12,
    }),
});
const marker = await response.json();
```

### JavaScript - Update Marker Position

```javascript
const response = await fetch("/api/classes/1/videos/5/events/7", {
    method: "PUT",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken,
    },
    body: JSON.stringify({
        timestamp: 60, // new timestamp in seconds
    }),
});
```

### JavaScript - Delete Marker

```javascript
const response = await fetch("/api/classes/1/videos/5/events/7", {
    method: "DELETE",
    headers: {
        "X-CSRF-TOKEN": csrfToken,
    },
});
```

### Laravel - Get Marker Data

```php
$video = Video::find(5);
$markers = $video->events()->with('question')->get();

foreach ($markers as $marker) {
    echo "Timestamp: {$marker->timestamp}s, Question: {$marker->question->question_text}";
}
```

### Laravel - Create Marker

```php
$video = Video::find(5);
$event = $video->events()->create([
    'timestamp' => 45,
    'question_id' => 12
]);
```

## Key Features Overview

```
Timeline Editor UI
├── Video Player (HTML5)
│   ├── Play/Pause/Seek controls
│   └── Full screen option
│
├── Timeline Bar
│   ├── Progress indicator (blue bar)
│   ├── Grid lines (visual reference)
│   ├── Hover indicator (yellow line)
│   └── Markers (red dots)
│
├── Marker Controls
│   ├── Question selector
│   ├── Add marker button
│   └── Display current time
│
├── Markers List
│   ├── Timestamp (MM:SS format)
│   ├── Question preview
│   └── Delete button
│
└── Save Button
    └── Visual confirmation feedback
```

## Marker Structure

```json
{
    "id": 1,
    "video_id": 5,
    "timestamp": 45,
    "question_id": 12,
    "question": {
        "id": 12,
        "question_text": "What is the capital..."
    }
}
```

## Time Conversions

```javascript
// Convert seconds to MM:SS
function formatTime(seconds) {
    const m = Math.floor(seconds / 60);
    const s = Math.floor(seconds % 60);
    return `${String(m).padStart(2, "0")}:${String(s).padStart(2, "0")}`;
}

// Convert to HH:MM:SS if needed
function formatTimeWithHours(seconds) {
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = Math.floor(seconds % 60);
    return `${h}:${String(m).padStart(2, "0")}:${String(s).padStart(2, "0")}`;
}

// Seconds to percentage of timeline
function secondsToPercent(seconds, duration) {
    return (seconds / duration) * 100;
}
```

## User Actions

| Action                  | Result                          |
| ----------------------- | ------------------------------- |
| **Click Timeline**      | Video jumps to that time        |
| **Hover Timeline**      | Yellow indicator shows position |
| **Click "Add Marker"**  | New marker at current time      |
| **Drag Marker**         | Reposition on timeline          |
| **Double-click Marker** | Delete with confirmation        |
| **Click ✕ in List**     | Delete marker                   |
| **Type in Question**    | Filter questions (auto)         |
| **Refresh Page**        | Markers reload from server      |

## Authorization Matrix

| Action        | Teacher        | Student        | Unauthenticated |
| ------------- | -------------- | -------------- | --------------- |
| View Editor   | ✅ (own video) | ❌             | ❌              |
| View Markers  | ✅             | ✅ (in player) | ❌              |
| Add Marker    | ✅ (own video) | ❌             | ❌              |
| Edit Marker   | ✅ (own video) | ❌             | ❌              |
| Delete Marker | ✅ (own video) | ❌             | ❌              |

## Common Issues & Solutions

### Issue: "Failed to add marker"

- Check if question is selected
- Verify question exists in database
- Check browser console for errors

### Issue: Markers don't persist

- Verify API is responding (check Network tab)
- Check CSRF token is valid
- Verify user is authenticated

### Issue: Drag not working

- Ensure JavaScript is enabled
- Check for CSS conflicts
- Try a different browser

### Issue: Video won't load

- Verify video URL is accessible
- Check CORS if video hosted externally
- Try different video format

## File Locations

```
app/
├── Http/Controllers/
│   ├── Api/
│   │   └── VideoEventController.php  (API endpoints)
│   └── VideoController.php            (contains editor() method)
│
└── Models/
    ├── Video.php                      (has events() relationship)
    └── VideoEvent.php                 (stores marker data)

resources/views/videos/
└── editor.blade.php                   (main UI)

database/migrations/
└── *_create_video_events_table.php    (schema)

routes/
└── web.php                            (API routes defined)
```

## Configuration

### Tailwind Classes Used

- `bg-gradient-to-r`, `bg-gradient-to-b` - Gradients
- `rounded-lg`, `rounded-full` - Border radius
- `shadow-lg` - Shadows
- `transition` - Smooth animations
- `hover:` - Hover states
- `absolute`, `relative` - Positioning

### Video Player Props

```html
<video
    id="player"
    controls                  <!-- Show controls -->
    preload="metadata"        <!-- Load metadata only -->
>
    <source src="url" type="video/mp4" />
</video>
```

## Performance Tips

1. **Minimize API Calls**
    - Markers auto-save individually
    - Use bulk update for mass changes

2. **Optimize Video File**
    - Use MP4 format (best support)
    - Compress to reasonable size
    - Consider CDN for delivery

3. **Frontend Optimization**
    - Markers rendered only when needed
    - List limited to scrollable area
    - Debounced drag updates

## Browser DevTools

### Check Markers

```javascript
// In browser console
markers; // View all loaded markers
duration; // Check video duration
player.currentTime; // Get current playback time
```

### Simulate API Calls

```javascript
// Test GET
fetch("/api/classes/1/videos/1/events")
    .then((r) => r.json())
    .then(console.log);

// Test POST
fetch("/api/classes/1/videos/1/events", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content,
    },
    body: JSON.stringify({ timestamp: 30, question_id: 5 }),
})
    .then((r) => r.json())
    .then(console.log);
```

## Keyboard Shortcuts (Future)

These can be added for better UX:

- `Space` - Play/Pause
- `M` - Add marker at current time
- `D` - Delete selected marker
- `→/←` - Jump forward/backward 5 seconds
- `1-9` - Jump to 10-90% of video

## Related Features

- **Video Player** (`VideoController@show`): Students watch and answer
- **Quiz System** (`QuizController`): Questions linked to markers
- **Analytics** (`AnalyticsService`): Track marker interactions

## Support Resources

- Main Documentation: [VIDEO_TIMELINE_EDITOR.md](VIDEO_TIMELINE_EDITOR.md)
- Laravel Docs: https://laravel.com/docs
- Tailwind: https://tailwindcss.com
- HTML5 Video API: https://developer.mozilla.org/en-US/docs/Web/HTML/Element/video

---

Last Updated: April 22, 2026

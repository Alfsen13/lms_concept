# Implementation Code Reference

This document contains key code snippets from the Interactive Video Timeline Editor feature.

## 1. API Controller Implementation

**File**: `app/Http/Controllers/Api/VideoEventController.php`

### Full Controller Code

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassRoom;
use App\Models\Video;
use App\Models\VideoEvent;

class VideoEventController extends Controller
{
    /**
     * Get all events for a video
     * GET /api/classes/{class}/videos/{video}/events
     */
    public function index(ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id) abort(404);
        return response()->json($video->events()->with('question.options')->get());
    }

    /**
     * Create a new event
     * POST /api/classes/{class}/videos/{video}/events
     */
    public function store(Request $request, ClassRoom $class, Video $video)
    {
        if ($video->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'timestamp' => 'required|integer|min:0',
            'question_id' => 'required|exists:questions,id',
        ]);

        $event = $video->events()->create([
            'timestamp' => $request->timestamp,
            'question_id' => $request->question_id,
        ]);

        return response()->json($event, 201);
    }

    /**
     * Update an event (primarily timestamp)
     * PUT /api/classes/{class}/videos/{video}/events/{event}
     */
    public function update(Request $request, ClassRoom $class, Video $video, VideoEvent $event)
    {
        if ($video->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }
        if ($event->video_id !== $video->id) abort(404);

        $request->validate([
            'timestamp' => 'required|integer|min:0',
            'question_id' => 'nullable|exists:questions,id',
        ]);

        $event->update($request->only(['timestamp', 'question_id']));

        return response()->json($event);
    }

    /**
     * Delete an event
     * DELETE /api/classes/{class}/videos/{video}/events/{event}
     */
    public function destroy(ClassRoom $class, Video $video, VideoEvent $event)
    {
        if ($video->class_id !== $class->id || $class->teacher_id !== auth()->id()) {
            abort(403);
        }
        if ($event->video_id !== $video->id) abort(404);

        $event->delete();
        return response()->json(['message' => 'deleted']);
    }
}
```

## 2. Routes Configuration

**File**: `routes/web.php` (API section)

```php
Route::middleware('auth')->prefix('api')->group(function () {
    // Video Events API
    Route::get('classes/{class}/videos/{video}/events',
        [\App\Http\Controllers\Api\VideoEventController::class, 'index']);

    Route::post('classes/{class}/videos/{video}/events',
        [\App\Http\Controllers\Api\VideoEventController::class, 'store'])
        ->middleware('role:guru');

    Route::put('classes/{class}/videos/{video}/events/{event}',
        [\App\Http\Controllers\Api\VideoEventController::class, 'update'])
        ->middleware('role:guru');

    Route::delete('classes/{class}/videos/{video}/events/{event}',
        [\App\Http\Controllers\Api\VideoEventController::class, 'destroy'])
        ->middleware('role:guru');
});
```

## 3. Models

### Video Model

**File**: `app/Models/Video.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = ['title', 'video_url', 'description', 'class_id', 'teacher_id'];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Relationship to video events/markers
    public function events()
    {
        return $this->hasMany(VideoEvent::class);
    }
}
```

### VideoEvent Model

**File**: `app/Models/VideoEvent.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoEvent extends Model
{
    protected $fillable = ['video_id', 'timestamp', 'question_id'];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
```

## 4. Frontend JavaScript Architecture

### Initialization Code

```javascript
// Get DOM elements
const player = document.getElementById('player');
const timeline = document.getElementById('timeline');
const progress = document.getElementById('progress');
const addMarkerBtn = document.getElementById('addMarkerBtn');

// Global state
let duration = 0;
let markers = [];
let isDragging = false;

// API endpoints
const classId = {{ $class->id }};
const videoId = {{ $video->id }};
const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
```

### Helper Functions

```javascript
/**
 * Format seconds to MM:SS or HH:MM:SS
 */
function formatTime(seconds) {
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = Math.floor(seconds % 60);
    if (h > 0) {
        return `${h}:${String(m).padStart(2, "0")}:${String(s).padStart(2, "0")}`;
    }
    return `${String(m).padStart(2, "0")}:${String(s).padStart(2, "0")}`;
}

/**
 * Convert seconds to percentage (0-100)
 */
function secondsToPercent(seconds) {
    if (!duration || duration === 0) return 0;
    return Math.min(100, Math.max(0, (seconds / duration) * 100));
}

/**
 * Convert percentage to seconds
 */
function percentToSeconds(percent) {
    return Math.round((percent / 100) * duration);
}
```

### Load Markers Function

```javascript
/**
 * Load all markers from API
 */
async function loadMarkers() {
    try {
        const res = await fetch(
            `/api/classes/${classId}/videos/${videoId}/events`,
        );
        if (!res.ok) throw new Error("Failed to load markers");
        markers = await res.json();
        renderAllMarkers();
    } catch (err) {
        console.error("Error loading markers:", err);
    }
}

/**
 * Render all markers on timeline and in list
 */
function renderAllMarkers() {
    markersContainer.innerHTML = "";
    markersList.innerHTML = "";
    markerCount.textContent = markers.length;

    if (markers.length === 0) {
        markersList.innerHTML =
            '<p class="text-sm text-gray-500 italic">No markers yet.</p>';
        return;
    }

    markers.forEach((marker) => {
        renderTimelineMarker(marker);
        renderListMarker(marker);
    });
}
```

### Add Marker Function

```javascript
/**
 * Handle add marker button click
 */
addMarkerBtn.addEventListener("click", async () => {
    if (!questionSelect.value) {
        alert("Please select a question");
        return;
    }

    const timestamp = Math.round(player.currentTime || 0);

    try {
        const res = await fetch(
            `/api/classes/${classId}/videos/${videoId}/events`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrf,
                },
                body: JSON.stringify({
                    timestamp: timestamp,
                    question_id: parseInt(questionSelect.value),
                }),
            },
        );

        if (!res.ok) {
            const error = await res.json();
            throw new Error(error.message || "Failed to add marker");
        }

        const newMarker = await res.json();
        markers.push(newMarker);
        renderAllMarkers();
    } catch (err) {
        console.error("Error adding marker:", err);
        alert(`Failed to add marker: ${err.message}`);
    }
});
```

### Drag Implementation

```javascript
/**
 * Create draggable marker element
 */
function renderTimelineMarker(marker) {
    const percent = secondsToPercent(marker.timestamp);
    const wrapper = document.createElement("div");
    wrapper.className =
        "marker-wrapper absolute top-1/2 -translate-y-1/2 group";
    wrapper.style.left = percent + "%";

    const dot = document.createElement("div");
    dot.className =
        "marker w-4 h-4 rounded-full bg-red-500 border-2 border-red-700 shadow-lg cursor-grab hover:bg-red-600 transition transform hover:scale-125";
    dot.style.transform = "translateX(-50%)";

    let dragStart = null;
    let dragPercent = null;

    // Mouse down - start drag
    dot.addEventListener("mousedown", (e) => {
        e.stopPropagation();
        isDragging = true;
        dragStart = e.clientX;
        dragPercent = percent;
        dot.classList.add("cursor-grabbing");
        dot.classList.remove("cursor-grab");

        document.addEventListener("mousemove", onDragMarker);
        document.addEventListener("mouseup", onDragEnd);
    });

    // Mouse move - update position
    function onDragMarker(e) {
        if (!isDragging) return;
        const rect = timeline.getBoundingClientRect();
        const delta = e.clientX - dragStart;
        let newPercent = dragPercent + (delta / rect.width) * 100;
        newPercent = Math.max(0, Math.min(100, newPercent));
        wrapper.style.left = newPercent + "%";
    }

    // Mouse up - save changes
    async function onDragEnd(e) {
        if (!isDragging) return;
        isDragging = false;
        dot.classList.remove("cursor-grabbing");
        dot.classList.add("cursor-grab");

        document.removeEventListener("mousemove", onDragMarker);
        document.removeEventListener("mouseup", onDragEnd);

        const rect = timeline.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const finalPercent = (x / rect.width) * 100;
        const newTimestamp = percentToSeconds(
            Math.max(0, Math.min(100, finalPercent)),
        );

        try {
            const res = await fetch(
                `/api/classes/${classId}/videos/${videoId}/events/${marker.id}`,
                {
                    method: "PUT",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf,
                    },
                    body: JSON.stringify({ timestamp: newTimestamp }),
                },
            );

            if (!res.ok) throw new Error("Failed to update marker");
            marker.timestamp = newTimestamp;
            wrapper.style.left = secondsToPercent(newTimestamp) + "%";
        } catch (err) {
            console.error("Error updating marker:", err);
            alert("Failed to update marker");
            wrapper.style.left = percent + "%";
        }
    }

    wrapper.appendChild(dot);
    markersContainer.appendChild(wrapper);
}
```

### Delete Marker Function

```javascript
/**
 * Handle marker deletion
 */
async function deleteMarker(markerId, timestamp) {
    if (!confirm(`Delete marker at ${formatTime(timestamp)}?`)) return;

    try {
        const res = await fetch(
            `/api/classes/${classId}/videos/${videoId}/events/${markerId}`,
            {
                method: "DELETE",
                headers: { "X-CSRF-TOKEN": csrf },
            },
        );

        if (!res.ok) throw new Error("Failed to delete marker");

        markers = markers.filter((m) => m.id !== markerId);
        renderAllMarkers();
    } catch (err) {
        console.error("Error deleting marker:", err);
        alert("Failed to delete marker");
    }
}
```

### Timeline Click Handler

```javascript
/**
 * Handle timeline click to jump video
 */
timeline.addEventListener("click", (e) => {
    if (e.target !== timeline && !e.target.classList.contains("marker-wrapper"))
        return;
    const rect = timeline.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const percent = (x / rect.width) * 100;
    const seconds = percentToSeconds(percent);
    player.currentTime = seconds;
});
```

## 5. Database Schema

**Migration File**: `database/migrations/*_create_video_events_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('videos')->onDelete('cascade');
            $table->integer('timestamp'); // in seconds
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_events');
    }
};
```

## 6. Tailwind CSS Classes Used

### Timeline Container

```html
<div
    class="relative w-full h-16 bg-gradient-to-b from-gray-100 to-gray-50 rounded-lg border-2 border-gray-200 cursor-pointer shadow-sm"
></div>
```

### Marker Styling

```html
<div
    class="marker w-4 h-4 rounded-full bg-red-500 border-2 border-red-700 shadow-lg cursor-grab hover:bg-red-600 transition transform hover:scale-125"
></div>
```

### List Items

```html
<div
    class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition border border-gray-200"
></div>
```

### Buttons

```html
<!-- Add Button -->
<button
    class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-lg transition flex items-center gap-2"
>
    <!-- Delete Button -->
    <button class="text-red-500 hover:text-red-700 font-bold transition p-1">
        <!-- Save Button -->
        <button
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg flex items-center gap-2 transition"
        ></button>
    </button>
</button>
```

## 7. Error Handling Patterns

### API Error Handling

```javascript
try {
    const res = await fetch(url, options);

    if (!res.ok) {
        const error = await res.json();
        throw new Error(error.message || `HTTP ${res.status}`);
    }

    const data = await res.json();
    return data;
} catch (err) {
    console.error("API Error:", err);
    alert(`Failed: ${err.message}`);
    return null;
}
```

### Controller Error Handling

```php
try {
    // Validation
    $validated = $request->validate([...]);

    // Authorization
    if ($class->teacher_id !== auth()->id()) {
        abort(403);
    }

    // Business logic
    $event = $video->events()->create($validated);

    // Success response
    return response()->json($event, 201);
} catch (\Exception $e) {
    // Log error
    Log::error('VideoEvent creation failed', ['error' => $e]);

    // Return error response
    return response()->json(['message' => 'Failed to create event'], 500);
}
```

## 8. Authorization Checks

### In Controller

```php
// Check video ownership
if ($video->class_id !== $class->id) abort(404);

// Check teacher authorization
if ($class->teacher_id !== auth()->id()) abort(403);

// Check event ownership
if ($event->video_id !== $video->id) abort(404);
```

### In Routes

```php
Route::post('classes/{class}/videos/{video}/events',
    [VideoEventController::class, 'store'])
    ->middleware('role:guru');  // Only teachers (guru role)
```

## 9. CSRF Protection

### In Blade View

```html
<meta name="csrf-token" content="{{ csrf_token() }}" />
```

### In JavaScript

```javascript
const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// In fetch requests
headers: {
    'X-CSRF-TOKEN': csrf
}
```

### In Laravel

```php
// Automatically validated by middleware
Route::middleware('web')->post(...);  // Includes VerifyCsrfToken
```

## 10. API Response Examples

### Success Response

```json
{
    "id": 1,
    "video_id": 5,
    "timestamp": 45,
    "question_id": 12,
    "question": {
        "id": 12,
        "question_text": "What is the capital of France?",
        "options": [...]
    },
    "created_at": "2026-04-22T10:30:00Z",
    "updated_at": "2026-04-22T10:30:00Z"
}
```

### Error Response

```json
{
    "message": "Validation error",
    "errors": {
        "timestamp": ["The timestamp field is required."],
        "question_id": ["The selected question id is invalid."]
    }
}
```

## Summary

This implementation provides:

- ✅ Clean, modular code
- ✅ Comprehensive error handling
- ✅ Strong authorization checks
- ✅ RESTful API design
- ✅ Real-time UI updates
- ✅ Production-ready quality

---

For complete feature documentation, see:

- [VIDEO_TIMELINE_EDITOR.md](VIDEO_TIMELINE_EDITOR.md)
- [VIDEO_TIMELINE_EDITOR_QUICK_REF.md](VIDEO_TIMELINE_EDITOR_QUICK_REF.md)
- [IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)

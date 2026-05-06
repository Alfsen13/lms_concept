# Interactive Video Timeline Editor Feature

## Overview

The Interactive Video Timeline Editor is a comprehensive feature that allows teachers to add, edit, and manage interactive markers on videos within the LMS. These markers can be associated with quiz questions, allowing students to answer questions at specific points during video playback.

## Architecture

### Backend Components

#### Models

- **Video**: Represents a video resource with relationship to `VideoEvent`
- **VideoEvent**: Represents an interactive marker on a video with:
    - `video_id`: Foreign key to Video
    - `timestamp`: Timestamp in seconds where the marker appears
    - `question_id`: Foreign key to Question being asked
    - `timestamps`: Created/updated timestamps

#### API Controller

**Location**: `app/Http/Controllers/Api/VideoEventController.php`

Methods:

- `index(ClassRoom $class, Video $video)`: Retrieves all events for a video
- `store(Request $request, ClassRoom $class, Video $video)`: Creates a new event
- `update(Request $request, ClassRoom $class, Video $video, VideoEvent $event)`: Updates an event's timestamp
- `destroy(ClassRoom $class, Video $video, VideoEvent $event)`: Deletes an event

All methods include proper authorization checks:

- Video must belong to the classroom
- Only the classroom teacher can modify events
- Proper HTTP status codes (404, 403)

### Frontend Components

#### Routes

```
GET    /api/classes/{class}/videos/{video}/events
POST   /api/classes/{class}/videos/{video}/events
PUT    /api/classes/{class}/videos/{video}/events/{event}
DELETE /api/classes/{class}/videos/{video}/events/{event}
GET    /classes/{class}/videos/{video}/editor
```

#### Blade View

**Location**: `resources/views/videos/editor.blade.php`

Features:

- **Video Player**: HTML5 video player with full controls
- **Timeline Bar**: Interactive timeline with:
    - Progress indicator
    - Grid background for visual reference
    - Hover indicator showing cursor position
- **Marker System**: Visual markers on the timeline with:
    - Click to jump to timestamp
    - Drag to reposition
    - Double-click to delete
    - Hover tooltip showing timestamp and question
- **Markers List**: Table view of all markers with quick delete buttons
- **Add Marker Controls**: Quick access form to add new markers at current video time
- **Save Button**: Provides visual feedback for confirmation

## Features

### 1. **Add Markers at Current Time**

- Select a question from dropdown
- Click "Add Marker" button
- Marker automatically placed at current video timestamp
- Visual feedback with success/error handling

### 2. **Drag to Reposition**

- Click and hold any marker
- Drag horizontally to new position
- Released position becomes new timestamp
- Automatic AJAX update
- Visual feedback during drag

### 3. **Delete Markers**

- Double-click on timeline marker, OR
- Click ✕ button in markers list
- Confirmation dialog to prevent accidents
- Automatic refresh of UI

### 4. **Timeline Navigation**

- Click anywhere on timeline to jump video to that timestamp
- Hover shows where you'll jump to
- Progress bar updates in real-time

### 5. **Visual Feedback**

- Progress bar shows video playback progress
- Grid lines for visual reference
- Timestamp display updates continuously
- Marker list updates in real-time
- Save confirmation message

## Frontend JavaScript Architecture

### Data Structure

```javascript
let markers = [
    {
        id: 1,
        video_id: 1,
        timestamp: 45,
        question_id: 5,
        question: {
            id: 5,
            question_text: "What is...",
        },
    },
    // ...
];
```

### Key Functions

#### `formatTime(seconds)`

Converts seconds to MM:SS or HH:MM:SS format

#### `secondsToPercent(seconds)`

Converts timestamp to percentage for positioning on timeline

#### `percentToSeconds(percent)`

Converts percentage to timestamp in seconds

#### `loadMarkers()`

Fetches all events from API and renders them

#### `renderTimelineMarker(marker)`

Creates a draggable marker element on the timeline

#### `renderListMarker(marker, index)`

Creates a list item in the markers list

### Event Handlers

**Video Events**:

- `loadedmetadata`: Initialize timeline with video duration
- `timeupdate`: Update progress bar and time displays

**Timeline Events**:

- `click`: Jump to clicked position
- `mousemove`: Show hover indicator
- `mouseleave`: Hide hover indicator

**Marker Events**:

- `mousedown`: Start drag operation
- `dblclick`: Delete marker
- Drag handlers manage real-time repositioning

**Button Events**:

- Add Marker: Create new event via API
- Save: Provide visual confirmation (markers auto-save individually)
- Delete: Remove via API

## API Responses

### GET /api/classes/{class}/videos/{video}/events

```json
[
    {
        "id": 1,
        "video_id": 1,
        "timestamp": 45,
        "question_id": 5,
        "question": {
            "id": 5,
            "question_text": "What is..."
        }
    }
]
```

### POST /api/classes/{class}/videos/{video}/events

**Request**:

```json
{
    "timestamp": 45,
    "question_id": 5
}
```

**Response** (201 Created):

```json
{
    "id": 1,
    "video_id": 1,
    "timestamp": 45,
    "question_id": 5,
    "question": {
        "id": 5,
        "question_text": "What is..."
    }
}
```

### PUT /api/classes/{class}/videos/{video}/events/{event}

**Request**:

```json
{
    "timestamp": 60
}
```

**Response** (200 OK):

```json
{
    "id": 1,
    "video_id": 1,
    "timestamp": 60,
    "question_id": 5,
    "question": {
        "id": 5,
        "question_text": "What is..."
    }
}
```

### DELETE /api/classes/{class}/videos/{video}/events/{event}

**Response** (200 OK):

```json
{
    "message": "deleted"
}
```

## Security

### Authorization

- Only authenticated users can access
- Only classroom teachers can edit markers
- Proper route model binding prevents access to unrelated videos
- All destructive operations require CSRF tokens

### Validation

- Timestamp must be non-negative integer
- Question must exist in database
- Video must belong to classroom
- Event must belong to video

## Usage

### For Teachers

1. Navigate to video editor: `/classes/{class}/videos/{video}/editor`
2. Video will load with existing markers
3. Use controls to:
    - Add new markers at desired timestamps
    - Drag existing markers to adjust timing
    - Delete markers by double-clicking or using list buttons
4. All changes are saved automatically
5. Click "Save All Changes" for confirmation

### For Students

Students can answer questions attached to markers through the video player view (separate feature).

## Styling

All UI uses **Tailwind CSS** with:

- Gradient backgrounds
- Smooth transitions
- Hover effects
- Responsive design
- Accessibility-friendly colors
- Shadow effects for depth

### Color Scheme

- **Primary**: Blue (editor controls)
- **Success**: Green (add button)
- **Danger**: Red (delete, markers)
- **Neutral**: Gray (backgrounds, text)

## Performance Considerations

1. **Lazy Loading**: Markers loaded after video metadata is available
2. **Debounced Updates**: Drag operations update API only on mouse up
3. **Efficient Rendering**: List view limited to 380px height with scroll
4. **Minimal Requests**: Only necessary API calls made
5. **Client-side Caching**: Markers array maintained in memory

## Browser Compatibility

- Modern browsers with HTML5 video support
- Chrome, Firefox, Safari, Edge (latest versions)
- Requires JavaScript enabled
- CSS Grid and Flexbox support required

## Error Handling

- Network errors display user-friendly alerts
- Validation errors shown to user
- Drag operations restore position on failure
- Failed deletions prevent removal
- CSRF tokens prevent unauthorized requests

## Future Enhancements

1. **Bulk Operations**
    - Import markers from CSV
    - Export markers with timestamps
    - Copy markers between videos

2. **Advanced Features**
    - Time range markers (not just single point)
    - Marker categories/types
    - Marker descriptions/notes
    - Keyboard shortcuts

3. **Analytics**
    - Track which markers students interact with most
    - Average pause duration per marker
    - Question difficulty by marker

4. **UX Improvements**
    - Undo/redo functionality
    - Marker search/filter
    - Drag multi-select
    - Marker groups

## Troubleshooting

### Markers Not Loading

- Check browser console for errors
- Verify video has finished loading
- Ensure API endpoints are accessible
- Check authorization permissions

### Drag Not Working

- Verify mouse events not blocked by CSS
- Check for JavaScript conflicts
- Ensure timeline element is properly rendered

### Save Failures

- Check CSRF token in page source
- Verify authentication token validity
- Check server error logs
- Confirm question exists

## Files Modified/Created

- ✅ `app/Http/Controllers/Api/VideoEventController.php` - API endpoints
- ✅ `resources/views/videos/editor.blade.php` - Editor UI
- ✅ `app/Models/Video.php` - Already has relationship
- ✅ `app/Models/VideoEvent.php` - Already exists
- ✅ `database/migrations/*_create_video_events_table.php` - Already exists
- ✅ `routes/web.php` - API routes already defined

## Testing

### Manual Testing Checklist

- [ ] Load editor page - markers display correctly
- [ ] Click timeline - video jumps to correct time
- [ ] Add marker - appears on timeline and in list
- [ ] Drag marker - updates timestamp in real-time
- [ ] Double-click marker - deletes with confirmation
- [ ] Delete from list - removes from timeline and list
- [ ] Refresh page - markers persist
- [ ] Multiple markers - all work independently
- [ ] Edge cases: timestamp 0, near end of video

### API Testing

```bash
# Get events
curl http://localhost:8000/api/classes/1/videos/1/events

# Create event
curl -X POST http://localhost:8000/api/classes/1/videos/1/events \
  -H "Content-Type: application/json" \
  -d '{"timestamp":45,"question_id":5}'

# Update event
curl -X PUT http://localhost:8000/api/classes/1/videos/1/events/1 \
  -H "Content-Type: application/json" \
  -d '{"timestamp":60}'

# Delete event
curl -X DELETE http://localhost:8000/api/classes/1/videos/1/events/1
```

## Support

For issues or questions, refer to:

- Laravel Documentation: https://laravel.com
- Tailwind CSS: https://tailwindcss.com
- HTML5 Video: https://developer.mozilla.org/en-US/docs/Web/HTML/Element/video

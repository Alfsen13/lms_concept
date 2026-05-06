<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-3xl text-gray-900">Video Timeline Editor</h2>
                <p class="text-sm text-gray-600 mt-1">{{ $video->title }}</p>
            </div>
            <button id="saveBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg flex items-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Save All Changes
            </button>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        <!-- Video Player Section -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="p-6 bg-black">
                <video id="player" class="w-full max-h-96 bg-black rounded" controls preload="metadata">
                    <source src="{{ $video->video_url }}" type="video/mp4" />
                    Your browser does not support the video tag.
                </video>
            </div>

            <!-- Timeline Section -->
            <div class="p-6 border-t border-gray-200">
                <div class="mb-4">
                    <div class="flex justify-between text-xs text-gray-600 mb-2">
                        <span>Timeline</span>
                        <span id="currentTime">00:00</span>
                    </div>

                    <!-- Timeline Bar -->
                    <div id="timeline" class="relative w-full h-16 bg-gradient-to-b from-gray-100 to-gray-50 rounded-lg border-2 border-gray-200 cursor-pointer shadow-sm overflow-hidden group"
                         style="user-select: none;">
                        <!-- Progress bar -->
                        <div id="progress" class="absolute left-0 top-0 h-full bg-gradient-to-r from-blue-400 to-blue-500 transition-all duration-75"
                             style="width:0%; opacity:0.8;"></div>

                        <!-- Grid lines -->
                        <div class="absolute inset-0 flex" style="opacity: 0.3;">
                            <div class="flex-1 border-r border-gray-300"></div>
                            <div class="flex-1 border-r border-gray-300"></div>
                            <div class="flex-1 border-r border-gray-300"></div>
                            <div class="flex-1 border-r border-gray-300"></div>
                            <div class="flex-1"></div>
                        </div>

                        <!-- Markers container -->
                        <div id="markersContainer" class="absolute inset-0"></div>

                        <!-- Hover indicator -->
                        <div id="hoverIndicator" class="absolute top-0 w-0.5 h-full bg-yellow-400 opacity-0 transition-opacity"
                             style="pointer-events: none;"></div>
                    </div>
                </div>

                <!-- Timeline Keyboard Shortcuts -->
                <div class="flex justify-between items-center text-xs text-gray-500 mt-2 p-3 bg-gray-50 rounded">
                    <span>📌 Click timeline to jump | 🖱️ Drag marker to move | 🗑️ Double-click marker to delete</span>
                </div>
            </div>
        </div>

        <!-- Controls Section -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="font-semibold text-lg text-gray-900 mb-4">Add New Marker</h3>
            <div class="flex flex-col sm:flex-row gap-4 items-end">
                <div class="flex-1">
                    <label for="questionSelect" class="block text-sm font-medium text-gray-700 mb-2">Select Question:</label>
                    <select id="questionSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Choose a question --</option>
                        @foreach($questions as $q)
                            <option value="{{ $q->id }}">{{ \Str::limit($q->question_text, 80) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Time:</label>
                    <div class="px-4 py-2 bg-gray-100 rounded-lg font-mono text-sm font-bold" id="displayTime">00:00</div>
                </div>
                <button id="addMarkerBtn" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-lg transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Marker
                </button>
            </div>
        </div>

        <!-- Markers List Section -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="font-semibold text-lg text-gray-900 mb-4">Timeline Markers (<span id="markerCount">0</span>)</h3>
            <div id="markersList" class="space-y-2 max-h-80 overflow-y-auto">
                <p class="text-sm text-gray-500 italic">No markers yet. Add one above!</p>
            </div>
        </div>
    </div>

    <script>
        // ============ INITIALIZATION ============
        const player = document.getElementById('player');
        const timeline = document.getElementById('timeline');
        const progress = document.getElementById('progress');
        const questionSelect = document.getElementById('questionSelect');
        const addMarkerBtn = document.getElementById('addMarkerBtn');
        const saveBtn = document.getElementById('saveBtn');
        const currentTimeDisplay = document.getElementById('currentTime');
        const displayTime = document.getElementById('displayTime');
        const markersContainer = document.getElementById('markersContainer');
        const markersList = document.getElementById('markersList');
        const markerCount = document.getElementById('markerCount');
        const hoverIndicator = document.getElementById('hoverIndicator');

        const classId = {{ $class->id }};
        const videoId = {{ $video->id }};
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let duration = 0;
        let markers = [];
        let isDragging = false;

        // ============ HELPER FUNCTIONS ============
        function formatTime(seconds) {
            const h = Math.floor(seconds / 3600);
            const m = Math.floor((seconds % 3600) / 60);
            const s = Math.floor(seconds % 60);
            if (h > 0) {
                return `${h}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
            }
            return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
        }

        function secondsToPercent(seconds) {
            if (!duration || duration === 0) return 0;
            return Math.min(100, Math.max(0, (seconds / duration) * 100));
        }

        function percentToSeconds(percent) {
            return Math.round((percent / 100) * duration);
        }

        // ============ VIDEO EVENTS ============
        player.addEventListener('loadedmetadata', () => {
            duration = player.duration;
            loadMarkers();
        });

        player.addEventListener('timeupdate', () => {
            if (!duration || duration === Infinity) return;
            const pct = secondsToPercent(player.currentTime);
            progress.style.width = pct + '%';
            currentTimeDisplay.textContent = formatTime(player.currentTime);
            displayTime.textContent = formatTime(Math.round(player.currentTime));
        });

        // ============ TIMELINE CLICK ============
        timeline.addEventListener('click', (e) => {
            if (e.target !== timeline && !e.target.classList.contains('marker-wrapper')) return;
            const rect = timeline.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const percent = (x / rect.width) * 100;
            const seconds = percentToSeconds(percent);
            player.currentTime = seconds;
        });

        // ============ HOVER INDICATOR ============
        timeline.addEventListener('mousemove', (e) => {
            const rect = timeline.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const percent = (x / rect.width) * 100;
            hoverIndicator.style.left = percent + '%';
            hoverIndicator.style.opacity = '1';
        });

        timeline.addEventListener('mouseleave', () => {
            hoverIndicator.style.opacity = '0';
        });

        // ============ LOAD MARKERS ============
        async function loadMarkers() {
            try {
                const res = await fetch(`/api/classes/${classId}/videos/${videoId}/events`);
                if (!res.ok) throw new Error('Failed to load markers');
                markers = await res.json();
                renderAllMarkers();
            } catch (err) {
                console.error('Error loading markers:', err);
            }
        }

        function renderAllMarkers() {
            markersContainer.innerHTML = '';
            markersList.innerHTML = '';
            markerCount.textContent = markers.length;

            if (markers.length === 0) {
                markersList.innerHTML = '<p class="text-sm text-gray-500 italic">No markers yet. Add one above!</p>';
                return;
            }

            markers.forEach((marker, index) => {
                renderTimelineMarker(marker);
                renderListMarker(marker, index);
            });
        }

        function renderTimelineMarker(marker) {
            const percent = secondsToPercent(marker.timestamp);

            const wrapper = document.createElement('div');
            wrapper.className = 'marker-wrapper absolute top-1/2 -translate-y-1/2 group';
            wrapper.style.left = percent + '%';

            const dot = document.createElement('div');
            dot.className = 'marker w-4 h-4 rounded-full bg-red-500 border-2 border-red-700 shadow-lg cursor-grab hover:bg-red-600 transition transform hover:scale-125';
            dot.style.transform = 'translateX(-50%)';
            dot.title = `${formatTime(marker.timestamp)} - ${marker.question?.question_text || 'Marker'}`;

            const label = document.createElement('div');
            label.className = 'absolute bottom-full mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition pointer-events-none';
            label.style.left = '-50%';
            label.textContent = formatTime(marker.timestamp);

            wrapper.appendChild(dot);
            wrapper.appendChild(label);

            let dragStart = null;
            let dragPercent = null;

            dot.addEventListener('mousedown', (e) => {
                e.stopPropagation();
                isDragging = true;
                dragStart = e.clientX;
                dragPercent = percent;
                dot.classList.add('cursor-grabbing');
                dot.classList.remove('cursor-grab');

                document.addEventListener('mousemove', onDragMarker);
                document.addEventListener('mouseup', onDragEnd);
            });

            function onDragMarker(e) {
                if (!isDragging) return;
                const rect = timeline.getBoundingClientRect();
                const delta = e.clientX - dragStart;
                let newPercent = dragPercent + (delta / rect.width) * 100;
                newPercent = Math.max(0, Math.min(100, newPercent));

                wrapper.style.left = newPercent + '%';
            }

            async function onDragEnd(e) {
                if (!isDragging) return;
                isDragging = false;
                dot.classList.remove('cursor-grabbing');
                dot.classList.add('cursor-grab');

                document.removeEventListener('mousemove', onDragMarker);
                document.removeEventListener('mouseup', onDragEnd);

                const rect = timeline.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const finalPercent = (x / rect.width) * 100;
                const newTimestamp = percentToSeconds(Math.max(0, Math.min(100, finalPercent)));

                try {
                    const res = await fetch(`/api/classes/${classId}/videos/${videoId}/events/${marker.id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ timestamp: newTimestamp })
                    });

                    if (!res.ok) throw new Error('Failed to update marker');
                    marker.timestamp = newTimestamp;
                    wrapper.style.left = secondsToPercent(newTimestamp) + '%';
                    label.textContent = formatTime(newTimestamp);
                    renderListMarker(marker);
                } catch (err) {
                    console.error('Error updating marker:', err);
                    alert('Failed to update marker');
                    wrapper.style.left = percent + '%';
                }
            }

            // Double-click to delete
            dot.addEventListener('dblclick', async (e) => {
                e.stopPropagation();
                if (!confirm(`Delete marker at ${formatTime(marker.timestamp)}?`)) return;

                try {
                    const res = await fetch(`/api/classes/${classId}/videos/${videoId}/events/${marker.id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrf }
                    });

                    if (!res.ok) throw new Error('Failed to delete marker');
                    markers = markers.filter(m => m.id !== marker.id);
                    renderAllMarkers();
                } catch (err) {
                    console.error('Error deleting marker:', err);
                    alert('Failed to delete marker');
                }
            });

            markersContainer.appendChild(wrapper);
        }

        function renderListMarker(marker, index) {
            const item = document.createElement('div');
            item.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition border border-gray-200';

            const info = document.createElement('div');
            info.className = 'flex-1';
            info.innerHTML = `
                <div class="text-sm font-medium text-gray-900">${formatTime(marker.timestamp)}</div>
                <div class="text-xs text-gray-600 truncate">${marker.question?.question_text || 'No question'}</div>
            `;

            const actions = document.createElement('div');
            actions.className = 'flex items-center gap-2';

            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'text-red-500 hover:text-red-700 font-bold transition p-1';
            deleteBtn.textContent = '✕';
            deleteBtn.addEventListener('click', async () => {
                if (!confirm(`Delete marker at ${formatTime(marker.timestamp)}?`)) return;

                try {
                    const res = await fetch(`/api/classes/${classId}/videos/${videoId}/events/${marker.id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrf }
                    });

                    if (!res.ok) throw new Error('Failed to delete marker');
                    markers = markers.filter(m => m.id !== marker.id);
                    renderAllMarkers();
                } catch (err) {
                    console.error('Error deleting marker:', err);
                    alert('Failed to delete marker');
                }
            });

            actions.appendChild(deleteBtn);
            item.appendChild(info);
            item.appendChild(actions);
            markersList.appendChild(item);
        }

        // ============ ADD MARKER ============
        addMarkerBtn.addEventListener('click', async () => {
            if (!questionSelect.value) {
                alert('Please select a question');
                return;
            }

            const timestamp = Math.round(player.currentTime || 0);

            try {
                const res = await fetch(`/api/classes/${classId}/videos/${videoId}/events`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        timestamp: timestamp,
                        question_id: parseInt(questionSelect.value)
                    })
                });

                if (!res.ok) {
                    const error = await res.json();
                    throw new Error(error.message || 'Failed to add marker');
                }

                const newMarker = await res.json();
                markers.push(newMarker);
                renderAllMarkers();
                player.currentTime = timestamp;
            } catch (err) {
                console.error('Error adding marker:', err);
                alert(`Failed to add marker: ${err.message}`);
            }
        });

        // ============ SAVE ALL CHANGES ============
        saveBtn.addEventListener('click', async () => {
            if (markers.length === 0) {
                alert('No markers to save');
                return;
            }

            try {
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span>Saving...</span>';

                // The markers are already saved individually, so we just confirm
                // If you want to implement bulk update, uncomment the code below:
                /*
                const res = await fetch(`/api/classes/${classId}/videos/${videoId}/events/bulk`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        events: markers.map(m => ({
                            timestamp: m.timestamp,
                            question_id: m.question_id
                        }))
                    })
                });

                if (!res.ok) throw new Error('Failed to save');
                */

                // Show success message
                const originalText = saveBtn.innerHTML;
                saveBtn.innerHTML = '<span class="text-green-300">✓ All changes saved!</span>';
                setTimeout(() => {
                    saveBtn.innerHTML = originalText;
                    saveBtn.disabled = false;
                }, 2000);
            } catch (err) {
                console.error('Error saving:', err);
                alert(`Failed to save: ${err.message}`);
                saveBtn.innerHTML = '<span>Save All Changes</span>';
                saveBtn.disabled = false;
            }
        });

        // Load markers on page load
        window.addEventListener('load', () => {
            setTimeout(loadMarkers, 500);
        });
    </script>
</x-app-layout>
                const rect = timeline.getBoundingClientRect();
                const x = Math.min(rect.width, Math.max(0, e.clientX - rect.left));
                const seconds = Math.round((x / rect.width) * duration);
                el.style.left = (x / rect.width * 100) + '%';
            }

            async function onMouseUp(e) {
                if (!dragging) return;
                dragging = false;
                document.removeEventListener('mousemove', onMouseMove);
                document.removeEventListener('mouseup', onMouseUp);
                const rect = timeline.getBoundingClientRect();
                const x = Math.min(rect.width, Math.max(0, e.clientX - rect.left));
                const seconds = Math.round((x / rect.width) * duration);
                // persist
                await fetch(`/api/classes/${classId}/videos/${videoId}/events/${ev.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ timestamp: seconds })
                });
            }

            el.addEventListener('mousedown', onMouseDown);
            el.appendChild(remove);
            timeline.appendChild(el);
        }

        addMarkerBtn.addEventListener('click', async () => {
            const qid = questionSelect.value;
            const ts = Math.round(player.currentTime || 0);
            const res = await fetch(`/api/classes/${classId}/videos/${videoId}/events`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ timestamp: ts, question_id: qid })
            });
            if (res.ok) {
                const ev = await res.json();
                renderMarker(ev);
            } else {
                alert('Failed to add marker');
            }
        });
    </script>
</x-app-layout>

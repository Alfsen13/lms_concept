<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $video->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div id="video-player" class="mb-6">
                        <video id="player" controls width="100%">
                            <source src="{{ $video->video_url }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="mb-6">
                        <h3 class="font-semibold">Events</h3>
                        <ul>
                            @foreach($video->events as $event)
                                <li>At {{ $event->timestamp }}s: {{ $event->question->question_text }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @if($class->teacher_id == auth()->id())
                        <div class="mt-6 p-4 bg-gray-50 rounded">
                            <h4 class="font-semibold mb-2">Assign Question at Timestamp</h4>
                            <form action="{{ route('classes.videos.assign', [$class, $video]) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Timestamp (seconds)</label>
                                    <input type="number" name="timestamp" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Question</label>
                                    <select name="question_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                        @foreach($questions as $q)
                                            <option value="{{ $q->id }}">{{ $q->question_text }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="bg-green-500 text-white px-4 py-2 rounded">Assign</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const player = document.getElementById('player');
            const events = @json($video->events->map(function($e){
                return [
                    'timestamp' => $e->timestamp,
                    'id' => $e->id,
                    'question_id' => $e->question_id,
                    'question' => $e->question ? [
                        'id' => $e->question->id,
                        'text' => $e->question->question_text,
                        'type' => $e->question->type,
                        'options' => $e->question->options->map(function($o){ return ['id' => $o->id, 'text' => $o->option_text]; })->toArray()
                    ] : null
                ];
            })->toArray());

            let handled = {};

            function escapeHtml(str) {
                if (!str) return '';
                return str.replace(/[&<>"']/g, function(m) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; });
            }

            function createPopupContent(ev) {
                let html = '<div class="bg-white p-6 rounded shadow-lg max-w-2xl w-full">';
                html += '<h3 class="text-lg font-semibold mb-3">Quiz Question</h3>';
                html += '<p class="mb-4">' + escapeHtml(ev.question ? ev.question.text : 'Question not found') + '</p>';
                if (ev.question && ev.question.type === 'multiple_choice' && ev.question.options.length) {
                    html += '<form id="quiz-form-' + ev.id + '">';
                    ev.question.options.forEach(function(opt) {
                        html += '<div class="mb-2"><label class="flex items-center gap-2"><input type="radio" name="option_id" value="' + opt.id + '"> <span>' + escapeHtml(opt.text) + '</span></label></div>';
                    });
                    html += '<input type="hidden" name="question_id" value="' + (ev.question.id || ev.question_id) + '">';
                    html += '</form>';
                } else {
                    html += '<textarea id="essay-' + ev.id + '" class="w-full border-gray-300 rounded p-2 mb-4" rows="4" placeholder="Write your answer here..."></textarea>';
                }
                html += '<div class="flex gap-2 justify-end">';
                html += '<button id="submit-' + ev.id + '" class="bg-green-500 text-white px-4 py-2 rounded">Submit</button>';
                html += '</div></div>';
                return html;
            }

            function showQuestionPopup(ev) {
                player.pause();
                const popup = document.createElement('div');
                popup.className = 'fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50';
                popup.id = 'quiz-popup-' + ev.id;
                popup.innerHTML = createPopupContent(ev);
                document.body.appendChild(popup);

                function submitAnswer() {
                    const submitBtn = document.getElementById('submit-' + ev.id);
                    submitBtn.disabled = true;
                    let data = { question_id: ev.question ? ev.question.id : ev.question_id };
                    const form = document.getElementById('quiz-form-' + ev.id);
                    if (form) {
                        const formData = new FormData(form);
                        for (const pair of formData.entries()) {
                            data[pair[0]] = pair[1];
                        }
                    } else {
                        const essay = document.getElementById('essay-' + ev.id);
                        if (essay) data.answer_text = essay.value;
                    }

                    fetch("{{ url('classes/'.$class->id.'/videos/'.$video->id.'/answer') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(data)
                    }).then(resp => {
                        if (!resp.ok) throw resp;
                        return resp.json();
                    }).then(json => {
                        const popupEl = document.getElementById('quiz-popup-' + ev.id);
                        if (popupEl) popupEl.remove();
                        player.play();
                    }).catch(err => {
                        alert('Failed to save answer.');
                        const popupEl = document.getElementById('quiz-popup-' + ev.id);
                        if (popupEl) popupEl.remove();
                        player.play();
                    });
                }

                document.getElementById('submit-' + ev.id).addEventListener('click', submitAnswer);
            }

            player.addEventListener('timeupdate', function() {
                const current = Math.floor(player.currentTime);
                events.forEach(function(ev) {
                    if (current >= ev.timestamp && !handled[ev.id]) {
                        handled[ev.id] = true;
                        showQuestionPopup(ev);
                    }
                });
            });
        });
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">Teacher Dashboard</h2>
            <a href="{{ route('classes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Class
            </a>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Verification Status Alert -->
        @if(!auth()->user()->isVerified())
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-yellow-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="text-yellow-700 font-medium">Account Pending Verification</p>
                        <p class="text-yellow-600 text-sm">Your account is awaiting administrator approval. You'll be able to create classes and upload materials once verified.</p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-green-50 border-l-4 border-green-400 p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="text-green-700 font-medium">Account Verified ✓</p>
                        <p class="text-green-600 text-sm">You can create classes and upload materials to your students.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-500">
                <p class="text-gray-600 text-sm mb-2">Total Classes</p>
                <p class="text-3xl font-bold text-gray-900">{{ auth()->user()->taughtClasses->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-500">
                <p class="text-gray-600 text-sm mb-2">Total Students</p>
                <p class="text-3xl font-bold text-gray-900">{{ auth()->user()->taughtClasses->sum(function($c) { return $c->students->count(); }) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-purple-500">
                <p class="text-gray-600 text-sm mb-2">Materials Uploaded</p>
                <p class="text-3xl font-bold text-gray-900">{{ auth()->user()->materials->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-orange-500">
                <p class="text-gray-600 text-sm mb-2">Active Quizzes</p>
                <p class="text-3xl font-bold text-gray-900">{{ auth()->user()->taughtClasses->sum(function($c) { return $c->quizzes->count(); }) }}</p>
            </div>
        </div>

        <!-- Analytics -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">Class Analytics</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 bg-gray-50 rounded">
                    <canvas id="enrollmentChart"></canvas>
                </div>
                <div class="p-4 bg-gray-50 rounded">
                    <canvas id="quizChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Your Classes -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Your Classes</h3>
            @if(auth()->user()->taughtClasses->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747 0-5.002-4.5-10.747-10-10.747z" />
                    </svg>
                    <p class="text-gray-600 mb-4">You haven't created any classes yet</p>
                    <a href="{{ route('classes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-block">Create Your First Class</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach(auth()->user()->taughtClasses as $class)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                            <div class="h-2 bg-gradient-to-r from-blue-500 to-purple-500"></div>
                            <div class="p-6">
                                <h4 class="text-lg font-bold text-gray-900 mb-2">{{ $class->title }}</h4>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $class->description }}</p>
                                <div class="space-y-2 mb-4 text-sm text-gray-600">
                                    <p>📚 <span class="font-medium">{{ $class->students->count() }}</span> Students</p>
                                    <p>📝 <span class="font-medium">{{ $class->materials->count() }}</span> Materials</p>
                                    <p>✅ <span class="font-medium">{{ $class->quizzes->count() }}</span> Quizzes</p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('classes.show', $class) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded text-sm text-center">View</a>
                                    <a href="{{ route('classes.edit', $class) }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 px-3 py-2 rounded text-sm text-center">Edit</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        async function renderTeacherAnalytics() {
            try {
                const res = await fetch('/api/analytics/teacher');
                if (!res.ok) return;
                const data = await res.json();

                const trend = data.enrollment_trend || [];
                const labels = trend.map(r => r.date);
                const counts = trend.map(r => r.count);

                const ctx = document.getElementById('enrollmentChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{ label: 'Enrollments', data: counts, borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.1)' }]
                    }
                });

                const quizLabels = data.quiz_data.map(q => q.title);
                const participation = data.quiz_data.map(q => q.participation_rate);
                const ctx2 = document.getElementById('quizChart').getContext('2d');
                new Chart(ctx2, {
                    type: 'bar',
                    data: {
                        labels: quizLabels,
                        datasets: [{ label: 'Participation %', data: participation, backgroundColor: '#f97316' }]
                    },
                    options: { scales: { y: { beginAtZero: true, max: 100 } } }
                });
            } catch (e) {
                console.error(e);
            }
        }
        document.addEventListener('DOMContentLoaded', renderTeacherAnalytics);
    </script>
</x-app-layout>

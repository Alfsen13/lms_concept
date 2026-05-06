<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">Operator Dashboard</h2>
    </x-slot>

    <div class="space-y-8">
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-500">
                <p class="text-gray-600 text-sm mb-2">Total Teachers</p>
                <p class="text-3xl font-bold text-gray-900">{{ $teachers->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-yellow-500">
                <p class="text-gray-600 text-sm mb-2">Pending Verification</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $pending->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-500">
                <p class="text-gray-600 text-sm mb-2">Verified Teachers</p>
                <p class="text-3xl font-bold text-green-600">{{ $verified->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-purple-500">
                <p class="text-gray-600 text-sm mb-2">Total Classes</p>
                <p class="text-3xl font-bold text-purple-600">{{ \App\Models\ClassRoom::count() }}</p>
            </div>
        </div>

        <!-- Operator Analytics -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">Operator Analytics</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 bg-gray-50 rounded">
                    <canvas id="userRolesChart"></canvas>
                </div>
                <div class="p-4 bg-gray-50 rounded">
                    <canvas id="classesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Pending Teachers -->
        @if ($pending->count() > 0)
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">⏳ Pending Verification ({{ $pending->count() }})</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($pending as $teacher)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden border-l-4 border-yellow-500">
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-900">{{ $teacher->name }}</h4>
                                        <p class="text-gray-600 text-sm">{{ $teacher->email }}</p>
                                    </div>
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">Pending</span>
                                </div>
                                <p class="text-gray-600 text-sm mb-4">Joined: {{ $teacher->created_at->format('M d, Y') }}</p>
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.approve', $teacher) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded text-sm font-medium">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.reject', $teacher) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm font-medium" onclick="return confirm('Are you sure?')">Reject</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-lg">
                <p class="text-blue-800 font-medium">✓ All teacher applications have been reviewed</p>
            </div>
        @endif

        <!-- Verified Teachers -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">✓ Verified Teachers ({{ $verified->count() }})</h3>
            @if ($verified->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($verified as $teacher)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden border-l-4 border-green-500">
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-900">{{ $teacher->name }}</h4>
                                        <p class="text-gray-600 text-sm">{{ $teacher->email }}</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Verified</span>
                                </div>
                                <div class="space-y-2 mb-4 text-sm text-gray-600">
                                    <p>📚 {{ $teacher->taughtClasses->count() }} Classes</p>
                                    <p>👥 {{ $teacher->taughtClasses->sum(function($c) { return $c->students->count(); }) }} Students</p>
                                </div>
                                <form action="{{ route('admin.reject', $teacher) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm font-medium" onclick="return confirm('Revoke verification?')">Revoke Verification</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-gray-50 border border-gray-200 p-6 rounded-lg text-center">
                    <p class="text-gray-600">No verified teachers yet</p>
                </div>
            @endif
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        async function renderOperatorAnalytics() {
            try {
                const res = await fetch('/api/analytics/operator');
                if (!res.ok) return;
                const data = await res.json();

                const roles = data.user_roles || [];
                const labels = roles.map(r => r.role);
                const counts = roles.map(r => r.count);

                const ctx = document.getElementById('userRolesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'pie',
                    data: { labels, datasets: [{ data: counts, backgroundColor: ['#3b82f6','#10b981','#f97316','#ef4444'] }] }
                });

                const ctx2 = document.getElementById('classesChart').getContext('2d');
                new Chart(ctx2, {
                    type: 'bar',
                    data: {
                        labels: ['Active Classes','Pending Teachers'],
                        datasets: [{ label: 'Count', data: [data.active_classes || 0, data.pending_teachers || 0], backgroundColor: ['#8b5cf6','#f59e0b'] }]
                    },
                    options: { scales: { y: { beginAtZero: true } } }
                });
            } catch (e) {
                console.error(e);
            }
        }
        document.addEventListener('DOMContentLoaded', renderOperatorAnalytics);
    </script>
</x-app-layout>

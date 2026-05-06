<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-gray-900">Analytics Dashboard</h2>
    </x-slot>

    <div class="py-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Users</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2" id="totalUsers">-</p>
                    </div>
                    <svg class="w-12 h-12 text-blue-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 12a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Total Classes Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Classes</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2" id="totalClasses">-</p>
                    </div>
                    <svg class="w-12 h-12 text-green-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM2 6h16v1H2V6zm0 4h16v3H2v-3z"></path>
                    </svg>
                </div>
            </div>

            <!-- Total Enrollments Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Enrollments</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2" id="totalEnrollments">-</p>
                    </div>
                    <svg class="w-12 h-12 text-purple-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>

            <!-- Average Quiz Score Card -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Avg Quiz Score</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2" id="avgQuizScore">-</p>
                    </div>
                    <svg class="w-12 h-12 text-yellow-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Students Per Class Bar Chart -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Students Per Class</h3>
                <canvas id="classesChart" height="300"></canvas>
                <p class="text-sm text-gray-500 mt-2 text-center">Distribution of students across classes</p>
            </div>

            <!-- User Roles Pie Chart -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Users by Role</h3>
                <canvas id="rolesChart" height="300"></canvas>
                <p class="text-sm text-gray-500 mt-2 text-center">System users breakdown by role</p>
            </div>
        </div>

        <!-- Enrollment Trend Line Chart -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Enrollment Trend (Last 30 Days)</h3>
            <canvas id="trendChart" height="100"></canvas>
            <p class="text-sm text-gray-500 mt-2 text-center">Daily enrollment growth over the past month</p>
        </div>

        <!-- Average Quiz Scores Chart -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Average Quiz Scores by Class</h3>
            <canvas id="scoresChart" height="100"></canvas>
            <p class="text-sm text-gray-500 mt-2 text-center">Student performance across classes</p>
        </div>

        <!-- Quiz Participation Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 10 Most Participated Quizzes</h3>
            <canvas id="participationChart" height="100"></canvas>
            <p class="text-sm text-gray-500 mt-2 text-center">Quiz participation count</p>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    <script>
        // Store chart instances globally
        let charts = {};

        // ============ INITIALIZATION ============
        document.addEventListener('DOMContentLoaded', () => {
            loadDashboardData();
        });

        // ============ HELPER FUNCTIONS ============
        function showLoadingState() {
            document.getElementById('totalUsers').textContent = 'Loading...';
            document.getElementById('totalClasses').textContent = 'Loading...';
            document.getElementById('totalEnrollments').textContent = 'Loading...';
            document.getElementById('avgQuizScore').textContent = 'Loading...';
        }

        function destroyChart(chartName) {
            if (charts[chartName]) {
                charts[chartName].destroy();
                charts[chartName] = null;
            }
        }

        // ============ MAIN DATA LOADING ============
        async function loadDashboardData() {
            showLoadingState();

            try {
                // Load stats
                const statsRes = await fetch('/api/analytics/stats');
                if (!statsRes.ok) throw new Error('Failed to load stats');
                const stats = await statsRes.json();
                updateStatCards(stats);

                // Load classes data (bar chart)
                const classesRes = await fetch('/api/analytics/classes');
                if (!classesRes.ok) throw new Error('Failed to load classes data');
                const classesData = await classesRes.json();
                createStudentsPerClassChart(classesData);

                // Load user roles data (pie chart)
                const usersRes = await fetch('/api/analytics/users');
                if (!usersRes.ok) throw new Error('Failed to load users data');
                const usersData = await usersRes.json();
                createUserRolesChart(usersData);

                // Load enrollment trend data (line chart)
                const trendRes = await fetch('/api/analytics/enrollment-trend');
                if (!trendRes.ok) throw new Error('Failed to load trend data');
                const trendData = await trendRes.json();
                createEnrollmentTrendChart(trendData);

                // Load quiz scores and participation
                const scoresRes = await fetch('/api/analytics/scores');
                if (!scoresRes.ok) throw new Error('Failed to load scores data');
                const scoresData = await scoresRes.json();
                createAverageScoresChart(scoresData.average_scores);
                createParticipationChart(scoresData.participation);

            } catch (error) {
                console.error('Error loading dashboard data:', error);
                alert('Failed to load analytics data. Please refresh the page.');
            }
        }

        // ============ UPDATE STAT CARDS ============
        function updateStatCards(stats) {
            document.getElementById('totalUsers').textContent = stats.total_users || 0;
            document.getElementById('totalClasses').textContent = stats.total_classes || 0;
            document.getElementById('totalEnrollments').textContent = stats.total_enrollments || 0;
            document.getElementById('avgQuizScore').textContent = stats.average_quiz_score || '0.0';
        }

        // ============ STUDENTS PER CLASS BAR CHART ============
        function createStudentsPerClassChart(data) {
            destroyChart('classesChart');

            const ctx = document.getElementById('classesChart').getContext('2d');
            const colors = [
                '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                '#EC4899', '#14B8A6', '#F97316', '#06B6D4', '#6366F1'
            ];

            charts.classesChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: 'Number of Students',
                        data: data.data || [],
                        backgroundColor: colors.slice(0, (data.data || []).length),
                        borderColor: colors.slice(0, (data.data || []).length),
                        borderWidth: 1,
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'x',
                    plugins: {
                        legend: {
                            display: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // ============ USER ROLES PIE CHART ============
        function createUserRolesChart(data) {
            destroyChart('rolesChart');

            const ctx = document.getElementById('rolesChart').getContext('2d');
            const colors = {
                'guru': '#3B82F6',
                'murid': '#10B981',
                'operator': '#F59E0B',
                'general': '#EF4444'
            };

            const labels = data.by_role.labels || [];
            const chartColors = labels.map(label => colors[label] || '#9CA3AF');

            charts.rolesChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels.map(label => {
                        const roleNames = {
                            'guru': 'Teachers (Guru)',
                            'murid': 'Students (Murid)',
                            'operator': 'Operators',
                            'general': 'General Users'
                        };
                        return roleNames[label] || label;
                    }),
                    datasets: [{
                        data: data.by_role.data || [],
                        backgroundColor: chartColors,
                        borderColor: '#FFFFFF',
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });
        }

        // ============ ENROLLMENT TREND LINE CHART ============
        function createEnrollmentTrendChart(data) {
            destroyChart('trendChart');

            const ctx = document.getElementById('trendChart').getContext('2d');

            charts.trendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: 'Enrollments',
                        data: data.data || [],
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#3B82F6',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // ============ AVERAGE SCORES BAR CHART ============
        function createAverageScoresChart(data) {
            destroyChart('scoresChart');

            const ctx = document.getElementById('scoresChart').getContext('2d');

            charts.scoresChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: 'Average Score',
                        data: data.data || [],
                        backgroundColor: '#10B981',
                        borderColor: '#059669',
                        borderWidth: 1,
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'x',
                    plugins: {
                        legend: {
                            display: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value;
                                }
                            }
                        }
                    }
                }
            });
        }

        // ============ QUIZ PARTICIPATION CHART ============
        function createParticipationChart(data) {
            destroyChart('participationChart');

            const ctx = document.getElementById('participationChart').getContext('2d');

            charts.participationChart = new Chart(ctx, {
                type: 'horizontalBar',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: 'Participants',
                        data: data.data || [],
                        backgroundColor: '#F59E0B',
                        borderColor: '#D97706',
                        borderWidth: 1,
                        borderRadius: 4,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // ============ AUTO-REFRESH ============
        // Refresh data every 5 minutes
        setInterval(() => {
            console.log('Auto-refreshing analytics data...');
            loadDashboardData();
        }, 5 * 60 * 1000);
    </script>
</x-app-layout>
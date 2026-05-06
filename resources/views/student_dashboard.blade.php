<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">Student Dashboard</h2>
    </x-slot>

    <div class="space-y-8">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-500">
                <p class="text-gray-600 text-sm mb-2">Enrolled Classes</p>
                <p class="text-3xl font-bold text-gray-900">{{ $enrolledClassesCount ?? auth()->user()->enrolledClasses->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-500">
                <p class="text-gray-600 text-sm mb-2">Quizzes Attempted</p>
                <p class="text-3xl font-bold text-gray-900">{{ $quizzesAttempted ?? auth()->user()->answers->groupBy('question_id')->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-t-4 border-purple-500">
                <p class="text-gray-600 text-sm mb-2">Learning Progress</p>
                <p class="text-3xl font-bold text-gray-900">{{ $learningProgress ?? min(100, (auth()->user()->answers->groupBy('question_id')->count() ?? 0) * 5) }}%</p>
            </div>
        </div>

        <!-- Recommended For You -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">🎯 Recommended For You</h3>
                <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-medium">AI-Powered</span>
            </div>
            
            @if($recommendedMaterials && $recommendedMaterials->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($recommendedMaterials as $material)
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg border border-blue-200 hover:shadow-lg transition overflow-hidden group">
                            <div class="p-5">
                                <!-- Score Badge -->
                                <div class="flex items-start justify-between mb-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        ⭐ Score: {{ number_format($material->recommendation_score, 1) }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ ucfirst($material->type) }}</span>
                                </div>
                                
                                <!-- Title -->
                                <h4 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition line-clamp-2">{{ $material->title }}</h4>
                                
                                <!-- Meta Info -->
                                <div class="space-y-1 mb-4 text-sm text-gray-600">
                                    @if($material->classRoom)
                                        <p>📚 {{ $material->classRoom->title }}</p>
                                    @endif
                                    @if($material->teacher)
                                        <p>👨‍🏫 {{ $material->teacher->name }}</p>
                                    @endif
                                    <p>🔒 {{ ucfirst($material->access_level) }}</p>
                                </div>
                                
                                <!-- Content Preview -->
                                <p class="text-sm text-gray-700 mb-4 line-clamp-3 bg-white/50 p-2 rounded">{{ strip_tags($material->content) ?? 'No description' }}</p>
                                
                                <!-- CTA Button -->
                                @if($material->classRoom)
                                    <a href="{{ route('classes.show', $material->classRoom) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium text-center block transition">
                                        View Material
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-gray-50 rounded-lg p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    <p class="text-gray-600 mb-3">No recommendations yet</p>
                    <p class="text-sm text-gray-500">Start learning and taking quizzes to get personalized recommendations!</p>
                </div>
            @endif
        </div>

        <!-- My Enrollments -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">My Classes</h3>
            @if(auth()->user()->enrolledClasses->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747 0-5.002-4.5-10.747-10-10.747z" />
                    </svg>
                    <p class="text-gray-600 mb-4">You're not enrolled in any classes yet</p>
                    <a href="{{ route('classes.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-block">Browse Available Classes</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach(auth()->user()->enrolledClasses as $class)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                            <div class="h-2 bg-gradient-to-r from-green-500 to-teal-500"></div>
                            <div class="p-6">
                                <h4 class="text-lg font-bold text-gray-900 mb-2">{{ $class->title }}</h4>
                                <p class="text-gray-600 text-sm mb-3">👨‍🏫 {{ $class->teacher->name }}</p>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $class->description }}</p>
                                <div class="space-y-2 mb-4 text-sm text-gray-600">
                                    <p>📚 <span class="font-medium">{{ $class->materials->count() }}</span> Materials</p>
                                    <p>✅ <span class="font-medium">{{ $class->quizzes->count() }}</span> Quizzes Available</p>
                                    <p>👥 <span class="font-medium">{{ $class->students->count() }}</span> Classmates</p>
                                </div>
                                <a href="{{ route('classes.show', $class) }}" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded text-center block">Access Class</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Available Classes to Join -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Browse More Classes</h3>
            @php
                $availableClasses = \App\Models\ClassRoom::whereNotIn('id', auth()->user()->enrolledClasses->pluck('id'))->get();
            @endphp
            @if($availableClasses->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <p class="text-gray-600">No other classes available at the moment</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($availableClasses as $class)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                            <div class="h-2 bg-gradient-to-r from-orange-500 to-red-500"></div>
                            <div class="p-6">
                                <h4 class="text-lg font-bold text-gray-900 mb-2">{{ $class->title }}</h4>
                                <p class="text-gray-600 text-sm mb-3">👨‍🏫 {{ $class->teacher->name }}</p>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $class->description }}</p>
                                <div class="space-y-2 mb-4 text-sm text-gray-600">
                                    <p>📚 <span class="font-medium">{{ $class->materials->count() }}</span> Materials</p>
                                    <p>✅ <span class="font-medium">{{ $class->quizzes->count() }}</span> Quizzes</p>
                                    <p>👥 <span class="font-medium">{{ $class->students->count() }}</span> Students</p>
                                </div>
                                <form action="{{ route('classes.join', $class) }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded text-center">Join Class</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <script>
        // Smooth animations and interactions
        document.addEventListener('DOMContentLoaded', () => {
            // Add fade-in animations to cards
            const cards = document.querySelectorAll('.bg-gradient-to-br');
            cards.forEach((card, index) => {
                card.style.animation = `fadeIn 0.5s ease-in-out ${index * 0.1}s`;
            });
        });
    </script>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</x-app-layout>

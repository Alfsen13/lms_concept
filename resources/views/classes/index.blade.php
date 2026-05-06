<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">Classes</h2>
            @if(auth()->user()->isGuru() && auth()->user()->isVerified())
                <a href="{{ route('classes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Class
                </a>
            @endif
        </div>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    @if($classes->isEmpty())
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747 0-5.002-4.5-10.747-10-10.747z" />
            </svg>
            <p class="text-gray-600 mb-4 text-lg">No classes available</p>
            @if(auth()->user()->isGuru() && !auth()->user()->isVerified())
                <p class="text-gray-500 text-sm mb-4">Your account is pending verification. Once approved, you can create classes.</p>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($classes as $class)
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden group">
                    <!-- Color Header -->
                    <div class="h-3 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500"></div>
                    
                    <div class="p-6">
                        <!-- Title & Badge -->
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="text-lg font-bold text-gray-900 flex-1">{{ $class->title }}</h3>
                            @if(auth()->user()->isGuru() && $class->teacher_id == auth()->id())
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Yours</span>
                            @endif
                        </div>
                        
                        <!-- Teacher -->
                        <p class="text-gray-600 text-sm mb-3">👨‍🏫 <span class="font-medium">{{ $class->teacher->name }}</span></p>
                        
                        <!-- Description -->
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $class->description ?? 'No description' }}</p>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-3 mb-4 pt-4 border-t border-gray-200 text-center">
                            <div>
                                <p class="text-2xl font-bold text-blue-600">{{ $class->students->count() }}</p>
                                <p class="text-xs text-gray-600">Students</p>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-green-600">{{ $class->materials->count() }}</p>
                                <p class="text-xs text-gray-600">Materials</p>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-purple-600">{{ $class->quizzes->count() }}</p>
                                <p class="text-xs text-gray-600">Quizzes</p>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex gap-2">
                            <a href="{{ route('classes.show', $class) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded text-sm text-center font-medium">View</a>
                            
                            @if(auth()->user()->isMurid() && !auth()->user()->enrolledClasses->contains($class))
                                <form action="{{ route('classes.join', $class) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded text-sm font-medium">Join</button>
                                </form>
                            @elseif(auth()->user()->isGuru() && $class->teacher_id == auth()->id())
                                <a href="{{ route('classes.edit', $class) }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 px-3 py-2 rounded text-sm text-center font-medium">Edit</a>
                            @endif
                        </div>
                        
                        <!-- Delete for owner -->
                        @if(auth()->user()->isGuru() && $class->teacher_id == auth()->id())
                            <form action="{{ route('classes.destroy', $class) }}" method="POST" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-red-600 hover:text-red-700 text-xs font-medium py-1" onclick="return confirm('Are you sure?')">Delete Class</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
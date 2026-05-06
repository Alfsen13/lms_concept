<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">Welcome, {{ auth()->user()->name }}!</h2>
    </x-slot>

    <div class="space-y-8">
        @if(auth()->user()->isGuru())
            @include('teacher_dashboard')
        @elseif(auth()->user()->isMurid())
            @include('student_dashboard')
        @elseif(auth()->user()->isOperator())
            <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-lg mb-6">
                <p class="text-blue-800 font-medium">📊 View <a href="{{ route('admin') }}" class="underline">Operator Dashboard</a> to manage teacher verifications</p>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-600">Welcome to LMS! Please complete your profile to get started.</p>
            </div>
        @endif
    </div>
</x-app-layout>

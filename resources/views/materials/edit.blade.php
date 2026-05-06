<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Material for ') . $class->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('classes.materials.update', [$class, $material]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $material->title) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                        </div>
                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                            <textarea name="content" id="content" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('content', $material->content) }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                            <select name="type" id="type" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                <option value="text" {{ old('type', $material->type) == 'text' ? 'selected' : '' }}>Text</option>
                                <option value="pdf" {{ old('type', $material->type) == 'pdf' ? 'selected' : '' }}>PDF</option>
                                <option value="video" {{ old('type', $material->type) == 'video' ? 'selected' : '' }}>Video</option>
                                <option value="html5" {{ old('type', $material->type) == 'html5' ? 'selected' : '' }}>HTML5</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="access_level" class="block text-sm font-medium text-gray-700">Access Level</label>
                            <select name="access_level" id="access_level" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                <option value="public" {{ old('access_level', $material->access_level) == 'public' ? 'selected' : '' }}>Public</option>
                                <option value="class" {{ old('access_level', $material->access_level) == 'class' ? 'selected' : '' }}>Class</option>
                                <option value="private" {{ old('access_level', $material->access_level) == 'private' ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update Material</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
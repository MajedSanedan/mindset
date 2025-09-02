<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Posts') }}
        </h2>
    </x-slot>



    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-2xl font-bold mb-4">Posts</h1>
                    <!-- رسائل التنبيه -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    <a href="{{ route('posts.create') }}"
                        class="inline-block mb-6 px-4 py-2 bg-red-600 text-black rounded hover:bg-blue-700">
                        Create New Post
                    </a>
                    @foreach ($posts as $post)
                        <div class="mb-6 p-4 border rounded-lg">
                            <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
                            <p class="text-gray-600">{{ $post->content }}</p>
                            <p class="text-sm text-gray-500 mt-2">Category: {{ $post->category->name }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

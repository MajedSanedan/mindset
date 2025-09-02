<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Post') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <form action="{{route('posts.store')}}" method="POST" class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md">
            @csrf
            @method('POST')

            <input type="text" name="title" placeholder="Post Title" class="w-full mb-4 p-2 border border-gray-300 rounded">
            @error('title')
               {{ $message }} 
            @enderror
            <textarea name="content" placeholder="Post Content" class="w-full mb-4 p-2 border border-gray-300 rounded h-32"></textarea>
            @error('content')
               {{ $message }}
            @enderror
            <label for="category_id">Category</label>
            <select name="category_id" class="w-full mb-4 p-2 border border-gray-300 rounded">
                @foreach($categories as $category)
                    <option value="{{$category->id}}">{{$category->name}}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-blue-700">Create Post</button>

        </form>
    </div>


    

</x-guest-layout>
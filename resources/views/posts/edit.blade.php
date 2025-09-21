<x-layout>
    <a href="{{ route('dashboard') }}" class="block mb-2 text-xs text-blue-500">&larr; Go Back to Dashboard</a>
    <div class="mb-4 card">
        <h2 class="mb-4 font-bold">Update the Post</h2>
        <form action="{{ route('posts.update', $post) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            {{-- post title --}}
            <div class="mb-4">
                <label for="title">Post Title</label>

                <input type="text" name="title" class="input ring-red-500" id=""
                    value="{{ $post->title }}">
            </div>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
            <div class="mb-4">
                <label for="body">Post Content</label>

                <textarea name="body" rows="5" class="input @error('body') ring-red-500 @enderror">{{ $post->body }}</textarea>
            </div>
            @error('body')
                <p class="error">{{ $message }}</p>
            @enderror

            @if ($post->image)
                {{-- image --}}
                <div class="object-cover w-full mb-4 overflow-hidden">

                    <img src="{{ asset('storage/' . $post->image) }}" alt="">
                </div>
            @endif
            <div class = "mb-4">
                <label for="image">Cover Photo</label>
                <input type="file" name="image" id="image">
            </div>
            @error('image')
                <p class="error">{{ $message }}</p>
            @enderror
            <button class="btn">Update</button>
        </form>
</x-layout>

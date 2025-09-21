<x-layout>
    <h1 class="title">
        Welcome {{ auth()->user()->username }}, You have {{ $posts->total() }} Posts
    </h1>
    {{-- Create Post Form --}}
    <div class="mb-4 card">
        <h2 class="mb-4 font-bold">Create new Post</h2>
        {{-- session mes --}}
        @if (session('success'))
            <x-flashMsg msg="{{ session('success') }}" />
        @elseif (session('delete'))
            <x-flashMsg msg="{{ session('delete') }}" bg="bg-red-500" />
        @endif

        <form action="{{ route('posts.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            {{-- post title --}}
            <div class="mb-4">
                <label for="title">Post Title</label>

                <input type="text" name="title" class="input ring-red-500" id=""
                    value="{{ old('title') }}">
            </div>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
            <div class="mb-4">
                <label for="body">Post Content</label>

                <textarea name="body" rows="5" class="input @error('body') ring-red-500 @enderror">{{ old('body') }}</textarea>
            </div>
            @error('body')
                <p class="error">{{ $message }}</p>
            @enderror

            <div class = "mb-4">
                <label for="image">Cover Photo</label>
                <input type="file" name="image" id="image">
            </div>
            @error('image')
                <p class="error">{{ $message }}</p>
            @enderror


            <button class="btn">Create</button>
        </form>

    </div>

    <h2 class="mb-4 font-bold">Your Latest Posts</h2>
    <div class= "grid grid-cols-2 gap-6">
        @foreach ($posts as $post)
            <x-postCard :post="$post">
                {{-- UPdate post --}}
                <a href="{{ route('posts.edit', $post) }}"
                    class="px-2 py-1 text-xs text-white bg-green-500 rounded-md">Update</a>

                {{-- delete post --}}
                <form action="{{ route('posts.destroy', $post) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="px-2 py-1 text-xs text-white bg-red-500 rounded-md">Delete</button>
                </form>
            </x-postCard>
        @endforeach
    </div>
    <div>{{ $posts->links() }}</div>

</x-layout>

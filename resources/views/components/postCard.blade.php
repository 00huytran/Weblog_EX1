@props(['post', 'full' => false])

<div class="card">

    <img src="{{ asset('storage/' . $post->image) }}" alt="">

    {{-- title --}}
    <h2 class="text-xl font-bold">{{ $post->title }}</h2>

    {{-- Author and date --}}
    <div class="mb-4 text-xs font-light">
        <span>Posted {{ $post->created_at->diffForHumans() }} by</span>
        <a href="{{ route('posts.user', $post->user) }}" class="font-medium text-blue-500">{{ $post->user->username }}</a>
    </div>
    {{-- Body --}}
    @if ($full)
        <div class="text-sm">
            <span>{{ $post->body }}</span>

        </div>
    @else
        <div class="text-sm">
            <span>{{ Str::words($post->body, 20) }}</span>
            <a href="{{ route('posts.show', $post) }}" class="ml-2 text-blue-500"> read more &rarr;</a>
        </div>
    @endif

    <div class="flex items-center justify-end gap-4 mt-6">
        {{ $slot }}
    </div>
</div>

<x-layout>
    <h1>{{ $user->username }}'s Post: {{ $posts->total() }}</h1>
    <div class= "grid grid-cols-2 gap-6">
        @foreach ($posts as $post)
            <x-postCard :post="$post" />
        @endforeach
    </div>
    <div>{{ $posts->links() }}</div>

</x-layout>

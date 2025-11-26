<x-layout  :title="$pageTitle">
    <h1>BLOG</h1>

    @foreach ($posts as $post)
    <h1 class="text-2xl">{{ $post->title }}</h1>
    <p lass="text-1xl">{{ $post->author }}</p>
    <p>{{ $post->body }}</p>
    
    @endforeach

    {{ $posts->links() }}

</x-layout>
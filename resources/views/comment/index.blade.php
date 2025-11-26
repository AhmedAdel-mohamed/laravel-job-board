<x-layout  :title="$pageTitle">
    <h1>comment Exploring (testing)</h1>

    @foreach ($comments as $comment)
    <h1 class="text-2xl">{{ $comment->content }}</h1>
    <p>{{ $comment->author }}</p>
    <a href="/blog/{{ $comment->post->id }}">{{ $comment->post->title }}</a>
    @endforeach

</x-layout>
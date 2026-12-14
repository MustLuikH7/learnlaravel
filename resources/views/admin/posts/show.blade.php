@extends('partials.layout')
@section('title', $post->title)

@section('content')
    <main lang="et" class="mx-auto max-w-2xl space-y-4 p-4">
        <h1 class="text-2xl font-bold">{{ $post->title }}</h1>
        <p class="whitespace-pre-wrap break-words">{{ $post->body }}</p>
        <div class="flex gap-2">
            <a class="btn btn-primary" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
            <a class="btn" href="{{ route('admin.posts.index') }}">Tagasi</a>
        </div>
    </main>
@endsection

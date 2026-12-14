@extends('partials.layout')
@section('title', $post->title)

@section('content')
    <main lang="et" class="mx-auto max-w-2xl space-y-4 p-4">
        <h1 class="text-2xl font-bold">{{ $post->title }}</h1>
        <p class="whitespace-pre-wrap break-words">{{ $post->body }}</p>
        <a class="btn" href="{{ route('home') }}">Tagasi avalehele</a>
    </main>
@endsection

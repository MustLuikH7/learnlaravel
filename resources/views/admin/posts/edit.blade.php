@extends('partials.layout')
@section('title', 'Muuda postitust')

@section('content')
    <main lang="et" class="mx-auto max-w-2xl space-y-4 p-4">
        <h1 class="text-2xl font-bold">Muuda postitust</h1>
        <form class="space-y-4" method="POST" action="{{ route('admin.posts.update', $post) }}">
            @method('PUT')
            @include('admin.posts._form')
        </form>
    </main>
@endsection

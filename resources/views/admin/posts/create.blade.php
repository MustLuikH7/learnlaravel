@extends('partials.layout')
@section('title', 'Uus postitus')

@section('content')
    <main lang="et" class="mx-auto max-w-2xl space-y-4 p-4">
        <h1 class="text-2xl font-bold">Uus postitus</h1>
        <form class="space-y-4" method="POST" action="{{ route('admin.posts.store') }}">
            @include('admin.posts._form')
        </form>
    </main>
@endsection

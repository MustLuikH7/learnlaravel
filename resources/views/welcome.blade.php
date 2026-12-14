@extends('partials.layout')
@section('content')
    {{ $posts->links() }}

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($posts as $post)
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p>{{ $post->body }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection

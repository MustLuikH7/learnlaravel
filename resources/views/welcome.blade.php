@extends('partials.layout')

@section('content')
    <main lang="et" class="space-y-4 p-4">
        <h1 class="text-2xl font-bold">Postitused</h1>
        {{ $posts->links() }}

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($posts as $post)
                @include('partials.post-card')
            @empty
                <p>Postitusi veel pole.</p>
            @endforelse
        </div>
    </main>
@endsection

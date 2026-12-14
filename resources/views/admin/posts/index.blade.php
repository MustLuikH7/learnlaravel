@extends('partials.layout')
@section('title', 'Postitused')

@section('content')
    <main lang="et" class="space-y-4 p-4">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold">Postitused</h1>
            <a class="btn btn-primary" href="{{ route('admin.posts.create') }}">Uus postitus</a>
        </header>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pealkiri</th>
                        <th>Loodud</th>
                        <th>Tegevused</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->created_at?->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <a class="btn btn-sm" href="{{ route('admin.posts.show', $post) }}">Vaata</a>
                                    <a class="btn btn-sm" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Kustutan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-error btn-sm" type="submit">Kustuta</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Postitusi veel pole.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $posts->links() }}
    </main>
@endsection

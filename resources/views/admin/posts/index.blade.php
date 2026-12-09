@extends('partials.layout')
@section('content')
    <div class="flex items-center justify-between my-6">
        <h1 class="text-3xl font-bold">Postitused</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Uus postitus</a>
    </div>

    <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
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
                    <tr class="hover:bg-base-300">
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.posts.show', $post) }}" class="btn btn-sm">Vaata</a>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-secondary">Muuda</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Kustutan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-error btn-sm">Kustuta</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Postitusi pole veel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="my-6">
        {{ $posts->links() }}
    </div>
@endsection

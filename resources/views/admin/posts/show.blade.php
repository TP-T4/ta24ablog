@extends('partials.layout')
@section('content')
    <article class="bg-base-100 rounded-box shadow-sm p-6 my-6 max-w-3xl">
        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
        <p class="text-sm opacity-70 mt-1">Loodud {{ $post->created_at->format('d.m.Y H:i') }}</p>
        <div class="mt-4 whitespace-pre-line">{{ $post->body }}</div>

        <div class="flex gap-2 mt-6">
            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-secondary">Muuda</a>
            <a href="{{ route('admin.posts.index') }}" class="btn">Tagasi</a>
        </div>
    </article>
@endsection

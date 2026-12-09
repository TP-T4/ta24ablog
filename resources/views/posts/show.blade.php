@extends('partials.layout')
@section('content')
    <article class="bg-base-100 rounded-box shadow-sm p-6 my-6 max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
        <p class="text-sm opacity-70 mt-1">{{ $post->created_at->format('d.m.Y') }}</p>
        <div class="mt-4 whitespace-pre-line">{{ $post->body }}</div>

        <div class="mt-6">
            <a href="{{ route('home') }}" class="btn">Tagasi avalehele</a>
        </div>
    </article>
@endsection

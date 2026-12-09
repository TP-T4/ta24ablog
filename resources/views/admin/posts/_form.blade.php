@csrf

<fieldset class="fieldset">
    <legend class="fieldset-legend">Pealkiri</legend>
    <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}"
        class="input w-full @error('title') input-error @enderror" />
    @error('title')
        <p class="label text-error">{{ $message }}</p>
    @enderror
</fieldset>

<fieldset class="fieldset">
    <legend class="fieldset-legend">Sisu</legend>
    <textarea name="body" rows="10"
        class="textarea w-full @error('body') textarea-error @enderror">{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')
        <p class="label text-error">{{ $message }}</p>
    @enderror
</fieldset>

<div class="flex gap-2 mt-4">
    <button class="btn btn-primary">Salvesta</button>
    <a href="{{ route('admin.posts.index') }}" class="btn">Tagasi</a>
</div>

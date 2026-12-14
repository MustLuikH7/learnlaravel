@csrf
<div>
    <label class="block font-medium" for="title">Pealkiri</label>
    <input class="input w-full @error('title') input-error @enderror" id="title" name="title" type="text"
        value="{{ old('title', $post->title ?? '') }}" maxlength="255" required
        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
    @error('title')
        <p id="title-error" class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>
<div>
    <label class="block font-medium" for="body">Sisu</label>
    <textarea class="textarea w-full @error('body') textarea-error @enderror" id="body" name="body" rows="8" required
        @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')
        <p id="body-error" class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>
<div class="flex gap-2">
    <button class="btn btn-primary" type="submit">Salvesta</button>
    <a class="btn" href="{{ route('admin.posts.index') }}">Tagasi</a>
</div>

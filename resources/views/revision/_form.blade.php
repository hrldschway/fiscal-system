<!-- BEGIN: Form Layout -->

<div class="mt-3">
    <label class="text-small text-gray-700">Title</label>
    <input id="title" type="text" class="input w-full border mt-1 @error('title') is-invalid @enderror" name="title" placeholder="Enter title" value="{{ old('title', $revision->title ?? null) }}" required autofocus>
    @error('title')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Year</label>
    <input id="year" type="number" class="input w-full border mt-1 @error('year') is-invalid @enderror" name="year" placeholder="Enter year" value="{{ old('year', $revision->year ?? null) }}" required autofocus>
    @error('year')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<!-- END: Form Layout -->
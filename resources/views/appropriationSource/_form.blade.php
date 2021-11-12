<!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-700">Title</label>
    <input id="title" type="text" class="input w-full border mt-2 @error('title') is-invalid @enderror" name="title" value="{{ old('title', $appropriationSource->title ?? null) }}" required autofocus>
    @error('title')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Description</label>
    <input id="description" type="text" class="input w-full border mt-2 @error('description') is-invalid @enderror" name="description" value="{{ old('description', $appropriationSource->description ?? null) }}"  autofocus>
    @error('description')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<!-- END: Form Layout -->

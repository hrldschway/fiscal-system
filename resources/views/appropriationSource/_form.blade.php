<!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-800">Title</label>
    <input id="title" type="text" class="input w-full border mt-1 @error('title') is-invalid @enderror" name="title" placeholder="Enter title" value="{{ old('title', $appropriationSource->title ?? null) }}" required autofocus>
    @error('title')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Description</label>
    <input id="description" type="text" class="input w-full border mt-1 @error('description') is-invalid @enderror" name="description" placeholder="Enter description" value="{{ old('description', $appropriationSource->description ?? null) }}"  autofocus>
    @error('description')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<!-- END: Form Layout -->

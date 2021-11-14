<!-- Code -->
<div class="px-5 py-2 mt-2">
    <label class="text-small text-gray-700">
        Code
    </label>
    <input id="code" type="text" class="input w-full border mt-2 @error('code') is-invalid @enderror" name="code"
        value="{{ old('code', $checklist->code ?? null) }}" placeholder="Enter code." autofocus>
    @error('code')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>
<!-- Code -->

<!-- Description -->
<div class="px-5 py-2 mt-2">
    <label for="description" class="text-small text-gray-700">Description:</label>

    <div class="mt-2">
        <textarea id="description" placeholder="Enter description."
            class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none @error('description') is-invalid @enderror"
            rows="4" name="description" autofocus>{{ old('description', $checklist->description ?? null) }}</textarea>

        @error('description')
            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
        @enderror
    </div>
</div>
<!-- Description -->

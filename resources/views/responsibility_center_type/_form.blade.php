<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $responsibilityCenterType->name ?? null) }}" name="name" class="input w-full border mt-2" placeholder="Enter responsibility center type name" required>
    </div>

    @error('name')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>
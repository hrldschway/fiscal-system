<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $responsibilityCenterType->name ?? null) }}" name="name" class="input w-full border mt-2" placeholder="Enter responsibility center type name" required>
    </div>

    @error('name')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>
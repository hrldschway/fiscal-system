<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Code</label>
        <input type="text" id="code" value="{{ old('code', $fundAccount->code ?? null) }}" name="code" class="input w-full border mt-1" placeholder="Enter fund account code" required>
    </div>

    @error('code')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $fundAccount->name ?? null) }}" name="name" class="input w-full border mt-1" placeholder="Enter chart of account name" required>
    </div>

    @error('name')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

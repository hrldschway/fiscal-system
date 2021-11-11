<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Code</label>
        <input type="text" id="code" value="{{ old('code', $chartOfAccount->code ?? null) }}" name="code" class="input w-full border mt-2" placeholder="Enter chart of account code" required>
    </div>

    @error('code')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $chartOfAccount->name ?? null) }}" name="name" class="input w-full border mt-2" placeholder="Enter chart of account name" required>
    </div>

    @error('name')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>
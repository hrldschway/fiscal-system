<!-- Name -->
<div class="p-5 mt-2">
    <label class="text-small text-gray-700">Acceptance Criteria</label>
    <input id="name" type="text" class="input w-full border mt-2 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $checklist->name ?? null) }}" placeholder="Enter acceptance criteria..." autofocus>
    @error('name')
        <div class="mr-2 mt-2 text-theme-6">{{ $message }}</div>
    @enderror
</div>
<!-- Name -->
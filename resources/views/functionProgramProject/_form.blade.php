 <!-- BEGIN: Form Layout -->
 <div class="intro-y box p-5">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $functionProgramProject->name ?? null) }}" name="name" class="input w-full border mt-2" placeholder="Enter Function Program Project">
    </div>
    @error('name')
    <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="intro-y box p-5">
    <div>
        <label class="text-small text-gray-700">Code</label>
        <input type="text" id="code" value="{{ old('code', $functionProgramProject->code ?? null) }}" name="code" class="input w-full border mt-2" placeholder="Enter Function Program Project">
    </div>
    @error('code')
    <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="intro-y box p-5">
    <div>
        <label class="text-small text-gray-700">Description</label>
        <input type="text" id="description" value="{{ old('description', $functionProgramProject->description ?? null) }}" name="description" class="input w-full border mt-2" placeholder="Enter Function Program Project">
    </div>
    @error('description')
    <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>
<!-- END: Form Layout -->

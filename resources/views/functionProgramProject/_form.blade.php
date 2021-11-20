 <!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-700">Name</label>
    <input type="text" id="name" value="{{ old('name', $functionProgramProject->name ?? null) }}" name="name" class="input w-full border mt-1" placeholder="Enter Function Program Project name">
    @error('name')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Code</label>
    {{-- <input type="text" id="code" value="{{ old('code', $functionProgramProject->code ?? null) }}" name="code" class="input w-full border mt-1" placeholder="Enter Function Program Project code"> --}}
    
    <input id="code" type="text" class="input w-full border mt-1 @error('code') is-invalid @enderror" name="code" value="{{ old('code', $functionProgramProject->code ?? null) }}" @if ($functionProgramProject->code != null) readonly @endif required autofocus>

    @error('code')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Description</label>
    <input type="text" id="description" value="{{ old('description', $functionProgramProject->description ?? null) }}" name="description" class="input w-full border mt-1" placeholder="Enter Function Program Project description">
    @error('description')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>
<!-- END: Form Layout -->

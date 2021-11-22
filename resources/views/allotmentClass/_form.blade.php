<!-- BEGIN: Form Layout -->

<div class="mt-3">
    <label class="text-small text-gray-700">Code</label>
    <input id="code" type="text" class="input w-full border mt-1 @error('code') is-invalid @enderror" name="code" value="{{ old('code', $allotmentClass->code ?? null) }}" @if ($allotmentClass->code != null) readonly @endif required autofocus>
    @error('code')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Acronym</label>
    <input id="acronym" type="text" class="input w-full border mt-1 @error('acronym') is-invalid @enderror" name="acronym" value="{{ old('acronym', $allotmentClass->acronym ?? null) }}" required autofocus>
    @error('acronym')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Class</label>
    <input id="class" type="text" class="input w-full border mt-1 @error('class') is-invalid @enderror" name="class" value="{{ old('class', $allotmentClass->class ?? null) }}" required autofocus>
    @error('class')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<!-- END: Form Layout -->
<!-- BEGIN: Form Layout -->
<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-800">This Release</label>
    <input id="present_release" type="text"
        class="input w-full border mt-1 text-right @error('description') is-invalid @enderror" name="present_release"
        placeholder="Enter this release amount"
        value="{{ old('present_release', (float) $allotmentReleaseOrderItem->present_release ?? null) }}" autofocus>
    <div class="mt-2 text-s italic flex justify-end w-full">Available Appropriation Amount: {{ number_format($availableAppropriationAmount, 2) }}</div>
    @error('present_release')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>
<!-- END: Form Layout -->

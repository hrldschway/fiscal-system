<!-- BEGIN: Form Layout -->
<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-800">This Release</label>
    <input id="present_release" type="text" class="input w-full border mt-1 @error('description') is-invalid @enderror" name="present_release" placeholder="Enter this release amount" value="{{ old('present_release', $allotmentReleaseOrderItem->present_release ?? null) }}"  autofocus>
    @error('present_release')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>
<!-- END: Form Layout -->
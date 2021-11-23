<!-- BEGIN: Form Layout -->
<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-700">Object of Expenditures</label>
    <span class="input w-full border mt-1">{{ $allotmentReleaseOrderItem->chartOfAccount->code }} - {{ $allotmentReleaseOrderItem->chartOfAccount->name }}</span>
</div>

<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-700">Reserved</label>
    <span class="input w-full border mt-1">N/A</span>
</div>

<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-700">Prior Release</label>
    <span class="input w-full border mt-1">N/A</span>
</div>

<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-700">This Release</label>
    <input id="description" type="text" class="input w-full border mt-1 @error('description') is-invalid @enderror" name="description" placeholder="Enter description" value="{{ old('description', $allotmentReleaseOrderItem->this_release ?? null) }}"  autofocus>
    @error('description')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-700">Total Release</label>
    <span class="input w-full border mt-1">N/A</span>
</div>

<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-700">Balance Appropriation</label>
    <span class="input w-full border mt-1">N/A</span>
</div>

<div class="mt-3 flex flex-col items-start">
    <label class="text-small text-gray-700">State</label>
    <span class="input w-full border mt-1">{{ $allotmentReleaseOrderItem->state }}</span>
</div>
<!-- END: Form Layout -->
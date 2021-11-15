 <!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-700">Name</label>
    <input type="text" id="name" value="{{ old('name', $creditor->name ?? null) }}" name="name" class="input w-full border mt-1" placeholder="Enter company name">
    @error('name')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Office</label>
    <input type="text" id="office" value="{{ old('office', $creditor->office ?? null) }}" name="office" class="input w-full border mt-1" placeholder="Enter office">
    @error('office')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Address</label>
    <input type="text" id="address" value="{{ old('address', $creditor->address ?? null) }}" name="address" class="input w-full border mt-1" placeholder="Enter address">
    @error('address')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">TIN</label>
    <input type="text" id="tin" value="{{ old('tin', $creditor->tin ?? null) }}" name="tin" class="input w-full border mt-1" placeholder="Enter TIN">
    @error('tin')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Contact Number</label>
    <input type="tel" id="contact_number" value="{{ old('contact_number', $creditor->contact_number ?? null) }}" name="contact_number" class="input w-full border mt-1" placeholder="Enter contact number">
    @error('contact_number')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>
<!-- END: Form Layout -->

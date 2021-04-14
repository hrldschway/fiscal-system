 <!-- BEGIN: Form Layout -->
        {{-- <div class="intro-y box p-5"> --}}
            <div>
                <label class="text-small text-gray-700">Name</label>
                <input type="text" id="name" value="{{ old('name', $creditor->name ?? null) }}" name="name" class="input w-full border mt-2" placeholder="Enter company name">
            </div>
            @error('name')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-3">
                <label class="text-small text-gray-700">Office</label>
                <input type="text" id="office" value="{{ old('office', $creditor->office ?? null) }}" name="office" class="input w-full border mt-2" placeholder="Enter office">
            </div>
            @error('office')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-3">
                <label class="text-small text-gray-700">Address</label>
                <input type="text" id="address" value="{{ old('address', $creditor->address ?? null) }}" name="address" class="input w-full border mt-2" placeholder="Enter address">
            </div>
            @error('address')
            <div style="color: red;">{{ $message }}</div>
            @enderror
            
            <div class="mt-3">
                <label class="text-small text-gray-700">TIN</label>
                <input type="text" id="tin" value="{{ old('tin', $creditor->tin ?? null) }}" name="tin" class="input w-full border mt-2" placeholder="Enter TIN">
            </div>
            @error('tin')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-3">
                <label class="text-small text-gray-700">Contact Number</label>
                <input type="tel" id="contact_number" value="{{ old('contact_number', $creditor->contact_number ?? null) }}" name="contact_number" class="input w-full border mt-2" placeholder="Enter contact number">
            </div>
            @error('contact_number')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        {{-- </div> --}}
        <!-- END: Form Layout -->

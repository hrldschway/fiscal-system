<div class="mt-3">
    <label class="text-small text-gray-800">Appropriation Source</label>
    <div class="mt-1">
        <input type="text" class="input w-full border mt-1" name="appropriation_source_id" 
            value="{{ $appropriationAdjustment->appropriationSource->title }}" readonly>
        <input type="hidden" name="appropriation_source_id" value="{{ $appropriationAdjustment->appropriation_source_id }}">
    </div>
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Date of Entry</label>
    <input id="date_of_entry" type="date" class="input w-full border mt-1 @error('date_of_entry') is-invalid @enderror"
        name="date_of_entry" required autofocus>
    @error('date_of_entry')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Responsibility Center</label>
    <div class="mt-1">
        <input type="text" class="input w-full border mt-1" name="responsibility_center_id" 
            value="{{ $appropriationAdjustment->responsibilityCenter->code .
            ' (' . $appropriationAdjustment->responsibilityCenter->title . ')' }}" readonly>
        <input type="hidden" name="responsibility_center_id" value="{{ $appropriationAdjustment->responsibility_center_id }}">
    </div>
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Chart of Account</label>
    <div class="mt-1">
        <input type="text" class="input w-full border mt-1" name="chart_of_account_id" 
            value="{{ $appropriationAdjustment->chartOfAccount->code .
            ' (' . $appropriationAdjustment->chartOfAccount->name . ')' }}" readonly>
        <input type="hidden" name="chart_of_account_id" value="{{ $appropriationAdjustment->chart_of_account_id }}">
    </div>
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Amount</label>
    <input id="amount" type="text" class="input w-full border mt-1 @error('amount') is-invalid @enderror"
        name="amount" placeholder="Enter amount" required autofocus>
    @error('amount')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Reference</label>
    <input id="reference" type="text" class="input w-full border mt-1 @error('reference') is-invalid @enderror"
        name="reference" placeholder="Enter reference" required autofocus>
    @error('reference')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

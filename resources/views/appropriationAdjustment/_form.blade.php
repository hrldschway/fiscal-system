<!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-700">Appropriation Source</label>
    <div class="mt-1">
        <select data-placeholder="Select grade" id="appropriation_source_id" name="appropriation_source_id"
         class="tail-select w-full @error('appropriation_source_id') is-invalid @enderror" value="{{ old('appropriation_source_id', $appropriationAdjustment ?? null) }}">
           @foreach ($appropriationSources as $appropriationSource)
                <option value="{{ $appropriationSource->id }}" 
                {{ (isset($appropriationAdjustment) && $appropriationAdjustment->appropriation_source_id == $appropriationSource->id ? 'selected' : null) }}>
                {{ ucwords($appropriationSource->title) }}
            </option>
           @endforeach
        </select>
    </div>
    @error('appropriation_source_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Particulars</label>
    <input id="particulars" type="text" class="input w-full border mt-1 @error('particulars') is-invalid @enderror" name="particulars" placeholder="Enter particulars" value="{{ old('particulars', $appropriationAdjustment->particulars ?? null) }}" autofocus>
    @error('particulars')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Date of Entry</label>
    <input id="date_of_entry" type="date" class="input w-full border mt-1 @error('date_of_entry') is-invalid @enderror" name="date_of_entry" value="{{ old('date_of_entry', $appropriationAdjustment->date_of_entry ?? null) }}" required autofocus>
    @error('date_of_entry')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Reference</label>
    <input id="reference" type="text" class="input w-full border mt-1 @error('reference') is-invalid @enderror" name="reference" placeholder="Enter reference" value="{{ old('reference', $appropriationAdjustment->reference ?? null) }}" autofocus>
    @error('reference')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Account Code</label>
    <div class="mt-1">
        <select data-placeholder="Select grade" id="chart_of_account_id" name="chart_of_account_id"
         class="tom-select tail-select w-full @error('chart_of_account_id') is-invalid @enderror" value="{{ old('chart_of_account_id', $appropriationAdjustment ?? null) }}">
           @foreach ($chartOfAccounts as $chartOfAccount)
                <option value="{{ $chartOfAccount->id }}" 
                {{ (isset($appropriationAdjustment) && $appropriationAdjustment->chart_of_account_id == $chartOfAccount->id ? 'selected' : null) }}>
                {{  $chartOfAccount->code . ' | '. ucwords($chartOfAccount->name) }}
            </option>
           @endforeach
        </select>
    </div>
    @error('chart_of_account_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Amount</label>
    <input id="amount" type="text" class="input w-full border mt-1 @error('amount') is-invalid @enderror" name="amount" placeholder="Enter amount" value="{{ old('amount', $appropriationAdjustment->amount ?? null) }}" required autofocus>
    @error('amount')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<!-- END: Form Layout -->

<!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-700">Appropriation Source</label>
    <div class="mt-2">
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
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Particulars</label>
    <input id="particulars" type="text" class="input w-full border mt-2 @error('particulars') is-invalid @enderror" name="particulars" value="{{ old('particulars', $appropriationAdjustment->particulars ?? null) }}" autofocus>
    @error('particulars')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Date of Entry</label>
    <input id="date_of_entry" type="date" class="input w-full border mt-2 @error('date_of_entry') is-invalid @enderror" name="date_of_entry" value="{{ old('date_of_entry', $appropriationAdjustment->date_of_entry ?? null) }}" required autofocus>
    @error('date_of_entry')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Reference</label>
    <input id="reference" type="text" class="input w-full border mt-2 @error('reference') is-invalid @enderror" name="reference" value="{{ old('reference', $appropriationAdjustment->reference ?? null) }}" autofocus>
    @error('reference')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Account Code</label>
    <div class="mt-2">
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
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Object of Expenditures</label>
    <input id="object_of_expenditures" type="text" class="input w-full border mt-2 @error('object_of_expenditures') is-invalid @enderror" name="object_of_expenditures" value="{{ old('object_of_expenditures', $appropriationAdjustment->object_of_expenditures ?? null) }}" required autofocus>
    @error('object_of_expenditures')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Amount</label>
    <input id="amount" type="text" class="input w-full border mt-2 @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $appropriationAdjustment->amount ?? null) }}" required autofocus>
    @error('amount')
        <div class="text-red-700">{{ $message }}</div>
    @enderror
</div>

<!-- END: Form Layout -->

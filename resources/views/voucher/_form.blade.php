<div class="mt-3">
    <label class="text-small text-gray-700">Reference Number</label>
    <input id="reference_number" type="text" class="input w-full border mt-1 @error('reference_number') border-theme-6 focus:ring-none @enderror" name="reference_number" placeholder="Enter reference number" value="{{ old('reference_number', $voucher->reference_number ?? null) }}" autofocus>

    @error('reference_number')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Amount</label>
    <input type="text" id="amount" name="amount" value="{{ old('amount', $voucher->amount ?? null) }}" class="input w-full border mt-1" placeholder="Enter amount">
    @error('amount')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>
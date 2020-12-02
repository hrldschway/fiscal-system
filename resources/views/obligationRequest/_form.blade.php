        <!-- BEGIN: Form Layout -->
        <div class="intro-y box p-5">
            <div class="mt-3">
                <label class="text-small text-gray-700">Payee</label>
                <div class="mt-2">
                    <select data-placeholder="Select grade" id="payable" name="payable"
                     class="tail-select w-full @error('payable') is-invalid @enderror"
                      value="{{ old('payee', $obligationRequest->payable ?? null) }}">
                        @foreach ($payees as $payeeType => $values)
                            <optgroup label="{{ Str::ucfirst($payeeType) }}">
                                @foreach($values as $payee)
                                    <option value="{{ Str::ucfirst(Str::singular($payeeType)) . ' - ' . $payee->id }}" {{ (isset($obligationRequest) && $obligationRequest->payable_id == $payee->id ? 'selected' : null) }}>
                                        {{ ucwords($payee->name) }}
                                    </option>
                                @endforeach
                            </optgroup>
                       @endforeach
                    </select>
                </div>
            </div>
            @error('payable')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-4">
                <label class="text-small text-gray-700">Office</label>
                <input type="text" id="office" name="office" class="input w-full border mt-2" 
                value="{{ old('office', $obligationRequest->office ?? null) }}" placeholder="Enter office">
            </div>
            @error('office')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-4">
                <label class="text-small text-gray-700">Address</label>
                <input type="text" id="address" name="address" class="input w-full border mt-2" 
                value="{{ old('address', $obligationRequest->address ?? null) }}" placeholder="Enter address">
            </div>
            @error('address')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-4">
                <label class="text-small text-gray-700">Total Amount</label>
                <input type="text" id="total_amount" name="total_amount" class="input w-full border mt-2" 
                value="{{ old('total_amount', $obligationRequest->total_amount ?? null) }}" placeholder="Enter total amount">
            </div>
            @error('total_amount')
            <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <!-- END: Form Layout -->


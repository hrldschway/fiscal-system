<!-- BEGIN: Form Layout -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Obligation Number</label>

        <input id="obligation_number" type="text" class="input w-full border mt-2 @error('obligation_number') is-invalid @enderror" name="obligation_number" value="{{ old('obligation_number', $card->obligation_number ?? null) }}" placeholder="Enter obligation number..." required autofocus>
    </div>

    @error('obligation_number')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <!-- Payee -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Payee</label>
        <div class="mt-2 flex items-center">
            <select data-placeholder="Select payee..." id="payeeable" name="payeeable" class="tail-select w-full @error('payeeable') is-invalid @enderror" value="{{ old('payeeable', $card->payeeable ?? null) }}">
                @foreach ($payees as $payeeType => $values)
                    <optgroup label="{{ Str::ucfirst($payeeType) }}">
                        @foreach($values as $payee)
                            <option value="{{ Str::ucfirst(Str::singular($payeeType)) . ' - ' . $payee->id }}" {{ (isset($card) && $card->payeeable_id == $payee->id ? 'selected' : null) }}>
                                {{ ucwords($payee->name) }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <a href="{{ route('creditors.create') }}" data-toggle="tab" title="Add Creditor" class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
            </a>
        </div>
    </div>
    @error('account_code_id')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <!-- Payee -->

    <!-- Office -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Office</label>

        <input id="office" type="text" class="input w-full border mt-2 @error('office') is-invalid @enderror" name="office" value="{{ old('office', $card->office ?? null) }}" placeholder="Enter office..." autofocus>
    </div>

    @error('office')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <!-- Office -->

    <!-- Address -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Address</label>

        <input id="address" type="text" class="input w-full border mt-2 @error('address') is-invalid @enderror" name="address" value="{{ old('address', $card->address ?? null) }}" placeholder="Enter address..." autofocus>
    </div>

    @error('address')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <!-- Address -->

    <!-- Responsibility Center -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Responsibility Center</label>
        <div class="mt-2 flex items-center">
            <select data-placeholder="Select grade" id="responsibility_center_id" name="responsibility_center_id"
                class="tail-select w-full @error('responsibility_center_id') is-invalid @enderror">
                @foreach ($responsibilityCenters as $responsibilityCenter)
                    <option value="{{ $responsibilityCenter->id }}" 
                        {{ (isset($card) && $card->responsibilityCenter_id == $responsibilityCenter->id ? 'selected' : null) }}>
                        {{ ucwords($responsibilityCenter->code) }}
                    </option>
                @endforeach
            </select>
            <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab" title="Add Creditor" class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
            </a>
        </div>
    </div>
    <!-- Responsibility Center -->

    <!-- Function Program Project -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Function Program Project</label>

        <div class="mt-2 flex items-center">
            <select id="function_program_project_id" name="function_program_project_id" class="tail-select w-full @error ('function_program_project_id') @enderror" value="{{ old('function_program_project_id', $card ?? null) }}">
                @foreach ($functionProgramProjects as $functionProgramProject)
                    <option value="{{ $functionProgramProject->id }}" {{ isset($card) && $card->function_program_project_id == $functionProgramProject->id ? 'selected' : null }}>{{ ucwords($functionProgramProject->name) }}</option>
                @endforeach
            </select>
            
            <a href="{{ route('functionProgramProjects.create') }}" data-toggle="tab" title="Add Creditor" class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
            </a>
    
            @error('function_program_project_id')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <!-- Function Program Project --> 

    <!-- Account Code -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Account Code</label>
            <div class="mt-2">
                <select data-placeholder="Select Account Code" id="account_code_id" name="account_code_id" class="tail-select w-full @error ('account_code_id') is-invalid @enderror" value="{{ old('account_code_id', $card ?? null) }}">
                    @foreach ($accountGroups as $accountGroup => $accountCodes)
                        <optgroup label="{{ Str::ucfirst($accountGroup) }}">
                            @foreach($accountCodes as $accountCode)
                                <option value="{{ $accountCode->id }}" {{ (isset($card) && $card->account_code_id == $accountCode ? 'selected' : null) }}>
                                    {{ ucwords($accountCode->code) }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
        </div>
        @error('account_code_id')
            <div style="color: red;">{{ $message }}</div>
        @enderror
    <!-- Account Code -->

    <!-- Amount -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Amount</label>

        <input id="amount" type="text" class="input w-full border mt-2 @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $card->amount ?? null) }}" placeholder="Enter amount..." required autofocus>
    </div>

    @error('amount')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <!-- Amount -->

    <!-- Remarks -->
    <div class="mt-3">
        <label for="remarks" class="text-small text-gray-700">Remarks:</label>

        <div class="mt-2">
            <textarea id="remarks" placeholder="Enter remarks..." class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none @error('remarks') is-invalid @enderror" rows="4" name="remarks" autofocus>{{ old('remarks') }}</textarea>

            @error('remarks')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    <!-- Remarks -->
<!-- END: Form Layout -->

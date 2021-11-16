<!-- BEGIN: Form Layout -->
    <!-- Chart of Account -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Chart of Account</label>
        <div class="mt-1">
            <select id="chart_of_account_id" name="chart_of_account_id" class="w-full"
                value="{{ old('chart_of_account_id', $card->chart_of_account_id ?? null) }}">
            </select>
        </div>
        @error('chart_of_account_id')
            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
        @enderror
    </div>
    <!-- Chart of Account -->

    <!-- Payee -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Payee</label>
        <div class="mt-1 flex items-center">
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
        @error('payee')
            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
        @enderror
    </div>
    <!-- Payee -->

    <!-- Responsibility Center -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Responsibility Center</label>
        <div class="mt-1 flex items-center">
            <select id="responsibility_center_id" name="responsibility_center_id" class="w-full"
                value="{{ old('responsibility_center_id', $card->responsibility_center_id ?? null) }}">
            </select>
            <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab" title="Add Creditor" class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
            </a>

            @error('responsibility_center_id')
                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
            @enderror

        </div>
    </div>
    <!-- Responsibility Center -->

    <!-- Function Program Project -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Function Program Project</label>

        <div class="mt-1 flex items-center">
            <select id="function_program_project_id" name="function_program_project_id" class="w-full"
                value="{{ old('function_program_project_id', $card->function_program_project_id ?? null) }}">
            </select>
            
            <a href="{{ route('functionProgramProjects.create') }}" data-toggle="tab" title="Add Creditor" class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
            </a>
    
            @error('function_program_project_id')
                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <!-- Function Program Project --> 

    <!-- Account Code -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Account Code</label>
            <div class="mt-1">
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
            @error('account_code_id')
            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
            @enderror
        </div>
    <!-- Account Code -->

    <!-- Amount -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Amount</label>
        <input id="amount" type="text" class="input w-full border mt-1 @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $card->amount ?? null) }}" placeholder="Enter amount..." required autofocus>
        @error('amount')
            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
        @enderror
    </div>

    <!-- Amount -->

    <!-- Remarks -->
    <div class="mt-3">
        <label for="remarks" class="text-small text-gray-700">Remarks:</label>

        <div class="mt-1">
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

@push('scripts')
<script>
    $(document).ready(function() {
        renderChartOfAccountsSelect();
        renderResponsibilityCentersSelect();
        renderFunctionProgramProjectsSelect();
    });
</script>
<script>
    function renderChartOfAccountsSelect() {
        $('#chart_of_account_id').select2({
            placeholder: 'Select a chart of account.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('cards.chartOfAccounts') }}",
                data: function(params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1
                    }

                    return query;
                },
                processResults: function(data) {
                    console.log(data.results);
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });
    }
</script>
<script>
    function renderResponsibilityCentersSelect() {
        $('#responsibility_center_id').select2({
            placeholder: 'Select a responsibility center.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('cards.responsibilityCenters') }}",
                data: function(params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1
                    }

                    return query;
                },
                processResults: function(data) {
                    console.log(data.results);
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });
    }
</script>
<script>
    function renderFunctionProgramProjectsSelect() {
        $('#function_program_project_id').select2({
            placeholder: 'Select a function program project.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('cards.functionProgramProjects') }}",
                data: function(params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1
                    }

                    return query;
                },
                processResults: function(data) {
                    console.log(data.results);
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });
    }
</script>
@endpush

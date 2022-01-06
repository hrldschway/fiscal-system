<div>
    <form method="POST" wire:submit.prevent="saveCard">
        <div class="intro-y flex items-center mt-8">
            <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                Card Create Form
            </h2>
        </div>
        <div class="grid grid-cols-12 gap-6 mt-5">
            <div class="intro-y col-span-12 lg:col-span-6">
                @csrf

                <div class="intro-y box p-5">
                    <!-- BEGIN: Form Layout -->
                        <!-- Payee -->
                        <div class="mt-3">
                            <label class="text-small text-gray-700">Payee</label>
                            <div class="mt-1 flex items-center">
                                <div wire:ignore class="w-full">
                                    <select id="payeeable" name="payeeable" required autofocus></select>
                                </div>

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
                                <div wire:ignore class="w-full">
                                    <select id="responsibility_center_id" 
                                        name="responsibility_center_id" required autofocus>
                                    </select>
                                </div>

                                <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab" title="Add Creditor" class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </a>
                            </div>

                            @error('responsibilityCenterId')
                                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Responsibility Center -->

                        <!-- Chart of Account -->
                        <div class="mt-3">
                            <label class="text-small text-gray-700">Chart of Account</label>
                            <div class="mt-1">
                                <div wire:ignore class="w-full">
                                    <select id="chart_of_account_id" 
                                        name="chart_of_account_id" required autofocus>
                                    </select>
                                </div>
                            </div>

                            @error('chartOfAccountId')
                                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Chart of Account -->

                        <!-- Function Program Project -->
                        <div class="mt-3">
                            <label class="text-small text-gray-700">Function Program Project</label>

                            <div class="mt-1 flex items-center">
                                <div wire:ignore class="w-full">
                                    <select id="function_program_project_id" 
                                        name="function_program_project_id" required autofocus>
                                    </select>
                                </div>
                                
                                <a href="{{ route('functionProgramProjects.create') }}" data-toggle="tab" title="Add Creditor" class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </a>
                            </div>

                            @error('functionProgramProjectId')
                                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Function Program Project --> 

                        <!-- Amount -->
                        <div class="mt-3">
                            <label class="text-small text-gray-700">Amount</label>
                            <input wire:model.lazy="amount" id="amount" type="text" 
                                class="input w-full border mt-1 @error('amount') is-invalid @enderror" name="amount" required autofocus required>

                            @error('amount')
                                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Amount -->

                        <!-- Remarks -->
                        <div class="mt-3">
                            <label for="remarks" class="text-small text-gray-700">Remarks:</label>

                            <div class="mt-1">
                                <textarea wire:model.lazy="remarks" id="remarks" placeholder="Enter remarks" 
                                    class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none 
                                        @error('remarks') is-invalid @enderror" rows="4" name="remarks" autofocus>
                                </textarea>

                                @error('remarks')
                                    <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Remarks -->
                    <!-- END: Form Layout -->
                    
                    <div class="text-right mt-5">
                        <button type="submit" class="button w-24 bg-theme-1 text-white">Create</button>
                    </div>
                </div>
            </div>

            @if ($appropriationDetails)
                <div class="intro-y col-span-12 md:col-span-6">
                    <div class="intro-y box p-5">
                        <h3 class="text-lg font-medium text-gray-700 whitespace-no-wrap mt-2">
                            Appropriation
                        </h2>
                
                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Total Appropriation
                            </label>
                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['total_appropriation'] }}" readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Reserved
                            </label>
                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['reserved'] }}" readonly>
                        </div>
                        
                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Net Program
                            </label>
                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['net_program'] }}" readonly>
                        </div>
                        
                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Prior Release
                            </label>
                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['prior_release'] }}" readonly>
                        </div>
                        
                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Present Release
                            </label>
                            <input class="input w-full border mt-1" name="amount" value="{{ $presentRelease }}" readonly>
                        </div>
                        
                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Total Release
                            </label>
                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['total_release'] }}" readonly>
                        </div>
                        
                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Balance Appropriation
                            </label>
                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['balance_appropriation'] }}" readonly>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderPayeesSelect();
            renderResponsibilityCentersSelect();
            renderChartOfAccountsSelect();
            renderFunctionProgramProjectsSelect();

            $('#payeeable').on('change', function(e) {
                @this.set('payee', e.target.value);
            });

            $('#responsibility_center_id').on('change', function(e) {
                @this.set('responsibilityCenterId', e.target.value);
                $('#chart_of_account_id').empty();
                $('#function_program_project_id').empty();
                renderChartOfAccountsSelect(e.target.value);
                renderFunctionProgramProjectsSelect(e.target.value);
            });
            
            $('#chart_of_account_id').on('change', function(e) {
                @this.set('chartOfAccountId', e.target.value);
                $('#function_program_project_id').empty();
            });
            
            $('#function_program_project_id').on('change', function(e) {
                @this.set('functionProgramProjectId', e.target.value);
            });
        });
    </script>

    <script>
        function renderPayeesSelect() {
            $('#payeeable').select2({
                placeholder: 'Select a payee.',
                width: "100%",
                ajax: {
                    url: "{{ route('cards.payees') }}",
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
        
        function renderResponsibilityCentersSelect() {
            $('#responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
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
        
        function renderChartOfAccountsSelect(responsibilityCenterId = null) {
            $('#chart_of_account_id').select2({
                placeholder: 'Select a chart of account.',
                width: "100%",
                ajax: {
                    url: "{{ route('cards.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            selectedResponsibilityCenter: responsibilityCenterId,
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
        
        function renderFunctionProgramProjectsSelect(responsibilityCenterId = null) {
            $('#function_program_project_id').select2({
                placeholder: 'Select a function program project.',
                width: "100%",
                ajax: {
                    url: "{{ route('cards.functionProgramProjects') }}",
                    data: function(params) {
                        var query = {
                            selectedResponsibilityCenter: responsibilityCenterId,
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
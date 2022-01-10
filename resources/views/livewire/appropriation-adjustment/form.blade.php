<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" wire:submit.prevent="save">
                        <div class="intro-y flex items-center justify-between mt-8">
                            <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">
                                Appropriation Adjustment {{ $appropriationAdjustmentId ? 'Edit' : 'Create' }} Form
                            </h2>
                            @if ($appropriationAdjustment->responsibility_center_id)
                                <span class="font-semibold text-lg text-blue-600">
                                    <span class="font-medium text-gray-700">Department/Office Total Amount:</span> 
                                    @money($totalAppropriation ?? 0, 'PHP')
                                </span>
                            @endif
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-5">
                            <div class="intro-y col-span-12 lg:col-span-6">
                                @csrf

                                <div class="intro-y box p-5">
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Appropriation Source</label>
                                        <div wire:ignore class="mt-1">
                                            <select id="appropriation_source_id"
                                                name="appropriation_source_id" class="w-full">
                                            </select>
                                        </div>

                                        @error('appropriationAdjustment.appropriation_source_id')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Date of Entry</label>
                                        <input wire:model="appropriationAdjustment.date_of_entry" id="date_of_entry" type="date" name="date_of_entry"
                                            class="input w-full border mt-1 @error('date_of_entry') is-invalid @enderror" required>

                                        @error('appropriationAdjustment.date_of_entry')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Responsibility Center - (Department/Office)</label>
                                        <div wire:ignore class="mt-1">
                                            <select id="responsibility_center_id"
                                                name="responsibility_center_id" class="w-full" required>
                                            </select>
                                        </div>

                                        @error('appropriationAdjustment.responsibility_center_id')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Chart of Account</label>
                                        <div wire:ignore class="mt-1">
                                            <select id="chart_of_account_id" 
                                                name="chart_of_account_id" class="w-full">
                                            </select>
                                        </div>

                                        @error('appropriationAdjustment.chart_of_account_id')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Amount</label>
                                        <input wire:model="appropriationAdjustment.amount" id="amount" type="text" name="amount"
                                            class="input w-full border mt-1 @error('amount') is-invalid @enderror" 
                                            placeholder="Enter amount" required>
                                            <small class="text-theme-7">
                                                Total Appropriation: @money($totalAppropriation ?? 0, 'PHP')
                                            </small><br>

                                        @error('appropriationAdjustment.amount')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Reference</label>
                                        <input wire:model="appropriationAdjustment.reference" id="reference" type="text" name="reference"
                                            class="input w-full border mt-1 @error('reference') is-invalid @enderror"
                                            placeholder="Enter reference">

                                        @error('appropriationAdjustment.reference')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="text-right mt-5">
                                        @if (!$appropriationAdjustmentId)
                                            <button wire:click="addMore" wire:loading.attr="disabled"
                                                type="button" class="button w-24 bg-theme-1 text-white justify-self-end mr-3">
                                                Add More
                                            </button>
                                        @endif

                                        <button wire:loading.attr="disabled" type="submit"
                                            class="button w-24 bg-theme-1 text-white btn-save">
                                            {{ $appropriationAdjustmentId ? 'Update' : 'Create' }}
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @if (!is_null($appropriationAdjustmentId) || $appropriationDetails)
                                <div class="intro-y col-span-12 md:col-span-6">
                                    <div class="intro-y box p-5">
                                        <h3 class="text-lg font-medium text-gray-700 whitespace-no-wrap mt-2">
                                            Status of Appropriation
                                        </h2>
                                
                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Total Appropriation
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $totalAppropriation }}" readonly>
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
                                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['present_release'] }}" readonly>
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
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderAppropriationSourcesSelect();
            renderResponsibilityCentersSelect();
            renderChartOfAccountsSelect();

            $('#appropriation_source_id').on('change', function(e) {
                @this.set('appropriationAdjustment.appropriation_source_id', e.target.value);
                $('#responsibility_center_id').empty();
                $('#chart_of_account_id').empty();
            });

            $('#responsibility_center_id').on('change', function(e) {
                @this.set('appropriationAdjustment.responsibility_center_id', e.target.value);
                $('#chart_of_account_id').empty();
            });

            $('#chart_of_account_id').on('change', function(e) {
                @this.set('appropriationAdjustment.chart_of_account_id', e.target.value);
            });
        });
    </script>

    <script>
        function renderAppropriationSourcesSelect() {
            $('#appropriation_source_id').select2({
                placeholder: 'Select a appropriation source.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('appropriationAdjustments.appropriationSources') }}",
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

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $appropriationAdjustment->appropriation_source_id }}")
                .text(
                    "{{ object_get($appropriationAdjustment->appropriationSource, 'title', null) }}"
                );
            $("#appropriation_source_id").append($newOption).trigger('change');
        }
        
        function renderChartOfAccountsSelect() {
            $('#chart_of_account_id').select2({
                placeholder: 'Select a chart of account.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('appropriationAdjustments.chartOfAccounts') }}",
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

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $appropriationAdjustment->chart_of_account_id }}")
                .text(
                    "{{ object_get($appropriationAdjustment->chartOfAccount, 'code', null) }} ({{ object_get($appropriationAdjustment->chartOfAccount, 'name', null) }})"
                );
            $("#chart_of_account_id").append($newOption).trigger('change');
        }
        
        function renderResponsibilityCentersSelect() {
            $('#responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('appropriationAdjustments.responsibilityCenters') }}",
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

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $appropriationAdjustment->responsibility_center_id }}")
                .text(
                    "{{ object_get($appropriationAdjustment->responsibilityCenter, 'title', null) }}  ({{ object_get($appropriationAdjustment->responsibilityCenter, 'title', null) }})"
                );
            $("#responsibility_center_id").append($newOption).trigger('change');
        }
    </script>
@endpush
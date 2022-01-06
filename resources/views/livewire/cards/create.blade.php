<div>
    <form method="POST" wire:submit.prevent="saveCard">
        <div class="flex justify-between mt-8">
            <div>
                <h2 class="text-lg font-medium truncate mr-5 mt-1">
                    Card Create Form
                </h2>
            </div>
            <div class="text-right">
                <button type="submit" class="button w-24 bg-theme-1 text-white">
                    Create
                </button>
            </div>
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

                            <a href="{{ route('creditors.create') }}" data-toggle="tab" title="Add Creditor"
                                class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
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
                                <select id="responsibility_center_id" name="responsibility_center_id" required
                                    autofocus>
                                </select>
                            </div>

                            <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab"
                                title="Add Creditor" class="btn btn-secondary ml-2 rounded-md"
                                style="background-color: #dfdede">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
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
                                <select id="chart_of_account_id" name="chart_of_account_id" required autofocus>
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
                                <select id="function_program_project_id" name="function_program_project_id" required
                                    autofocus>
                                </select>
                            </div>

                            <a href="{{ route('functionProgramProjects.create') }}" data-toggle="tab"
                                title="Add Creditor" class="btn btn-secondary ml-2 rounded-md"
                                style="background-color: #dfdede">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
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
                            class="input w-full border mt-1 @error('amount') is-invalid @enderror" name="amount"
                            required autofocus required>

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
                                        @error('remarks') is-invalid @enderror"
                                rows="4" name="remarks" autofocus>
                                </textarea>

                            @error('remarks')
                                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Remarks -->
                    <!-- END: Form Layout -->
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
                                <input class="input w-full border mt-1" name="amount"
                                    value="{{ $appropriationDetails['total_appropriation'] }}" readonly>
                            </div>

                            <div class="mt-3">
                                <label class="text-small text-gray-700">
                                    Reserved
                                </label>
                                <input class="input w-full border mt-1" name="amount"
                                    value="{{ $appropriationDetails['reserved'] }}" readonly>
                            </div>

                            <div class="mt-3">
                                <label class="text-small text-gray-700">
                                    Net Program
                                </label>
                                <input class="input w-full border mt-1" name="amount"
                                    value="{{ $appropriationDetails['net_program'] }}" readonly>
                            </div>

                            <div class="mt-3">
                                <label class="text-small text-gray-700">
                                    Prior Release
                                </label>
                                <input class="input w-full border mt-1" name="amount"
                                    value="{{ $appropriationDetails['prior_release'] }}" readonly>
                            </div>

                            <div class="mt-3">
                                <label class="text-small text-gray-700">
                                    Present Release
                                </label>
                                <input class="input w-full border mt-1" name="amount" value="{{ $presentRelease }}"
                                    readonly>
                            </div>

                            <div class="mt-3">
                                <label class="text-small text-gray-700">
                                    Total Release
                                </label>
                                <input class="input w-full border mt-1" name="amount"
                                    value="{{ $appropriationDetails['total_release'] }}" readonly>
                            </div>

                            <div class="mt-3">
                                <label class="text-small text-gray-700">
                                    Balance Appropriation
                                </label>
                                <input class="input w-full border mt-1" name="amount"
                                    value="{{ $appropriationDetails['balance_appropriation'] }}" readonly>
                            </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-4 intro-y box overflow-x-auto">
            <div class="intro-x">
                <div class="intro-y col-span-12">
                    <h2 class="p-5 mt-4 text-lg font-medium truncate">
                        Obligation Request Item
                    </h2>
                    <table class="table table-auto table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 30%;">
                                    Chart of Account
                                </th>
                                <th class="text-center" style="width: 25%">
                                    Amount
                                </th>
                                <th class="text-center" style="width: 40%">
                                    Remarks
                                </th>
                                <th class="text-center" style="width: 5%"></th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <div class="w-full" wire:ignore>
                                        <select id="chart_of_account_0" name="cardItemChartOfAccountId.0"
                                            value="{{ old('cardItemChartOfAccountId.0', null) }}">
                                        </select>
                                    </div>
                                    @error('cardItemChartOfAccountId.0')
                                        <div class="text-red-800">{{ $message }}</div>
                                    @enderror
                                </td>
                                <td>
                                    <input wire:model.lazy="cardItemAmount.0" type="number" min="0"
                                        class="input w-full border text-right" name="cardItemAmount.0">
                                    <div class="text-right">
                                        <span class="mr-2 mt-2">
                                            Available: {{ number_format(Arr::get($cardItemPresentRelease, 0, 0)) }}
                                        </span>
                                    </div>
                                    @error('cardItemAmount.0')
                                        <div class="text-red-800">{{ $message }}</div>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <textarea wire:model.lazy="cardItemRemarks.0" id="cardItemRemarks.0"
                                        placeholder="Enter remarks"
                                        class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none"
                                        rows="3" name="cardItemRemarks.0" autofocus=""></textarea>
                                </td>
                                <td>
                                    <button class="ml-2" wire:click.prevent="initializeFirstCardItem()">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            @foreach ($inputs as $key => $value)
                                <tr>
                                    <td data-id="{{ $value }}">
                                        <div class="w-full" wire:ignore>
                                            <select id="chart_of_account_{{ $value }}"
                                                name="cardItemChartOfAccountId.{{ $value }}"
                                                value="{{ old('cardItemChartOfAccountId.' . $value, null) }}">
                                            </select>
                                        </div>
                                        @error('cardItemChartOfAccountId.' . $value)
                                            <div class="text-red-800">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td>
                                        <input wire:model.lazy="cardItemAmount.{{ $value }}" type="number"
                                            min="0" class="input w-full border text-right"
                                            name="cardItemAmount.{{ $value }}">
                                        <div class="text-right">
                                            <span class="mr-2 mt-2">
                                                Available: {{ number_format(Arr::get($cardItemPresentRelease, $value, 0)) }}
                                            </span>
                                        </div>
                                        @error('cardItemAmount.' . $value)
                                            <div class="text-red-800">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        <textarea wire:model.lazy="cardItemRemarks.{{ $value }}"
                                            id="cardItemRemarks.{{ $value }}" placeholder="Enter remarks"
                                            class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none"
                                            rows="3" name="cardItemRemarks.{{ $value }}"
                                            autofocus=""></textarea>
                                    </td>
                                    <td>
                                        <button wire:click.prevent="removeInput({{ $value }})"
                                            class="ml-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td>&nbsp;</td>
                                <td class="text-right">
                                    <div>
                                        Total Amount:
                                        @if ($cardItemAmount)
                                            {{ number_format(array_sum($cardItemAmount), 2) }}
                                        @else
                                            {{ number_format(0, 2) }}
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="9">
                                    <button wire:click.prevent="addInput({{ $inputNo }})"
                                        class="button w-full bg-theme-1 text-white">
                                        Add Obligation Request Item
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:load', function() {
            const inputs = @this.inputs;
            Object.assign(inputs).forEach(index => {
                $('#chart_of_account_' + index).on('change', function(e) {
                    @this.set('cardItemChartOfAccountId.' + index, e.target.value);
                });
            });
        });

        $(document).ready(function() {
            renderPayeesSelect();
            renderResponsibilityCentersSelect();
            renderChartOfAccountsSelect();
            renderFunctionProgramProjectsSelect();
            renderCardItemChartOfAccountSelect();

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

            $('#chart_of_account_0').on('change', function(e) {
                @this.set('cardItemChartOfAccountId.0', e.target.value);
            });

            window.addEventListener('render-select', event => {
                const index = event.detail.inputIndex;
                $('#chart_of_account_' + index).select2({
                    placeholder: 'Select a chart of account.',
                    width: "100%",
                    ajax: {
                        url: "{{ route('cards.chartOfAccounts') }}",
                        data: function(params) {
                            var query = {
                                mustSelect: true,
                                selected: @this.cardItemChartOfAccountId,
                                responsibility_center: @this.allotmentReleaseOrder
                                    .responsibility_center_id,
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#chart_of_account_' + index).on('change', function(e) {
                    @this.set('cardItemChartOfAccountId.' + index, e.target.value);
                });
            })

            window.addEventListener('reset-select', event => {
                const index = event.detail.inputIndex;
                const selectedChartOfAccount = event.detail.selectedChartOfAccount;
                resetCardItemChartOfAccountSelect(index, selectedChartOfAccount);
            })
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
                            mustSelect: true,
                            selectedResponsibilityCenter: responsibilityCenterId,
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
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

        function renderCardItemChartOfAccountSelect() {
            $('#chart_of_account_0').select2({
                placeholder: 'Select a chart of account.',
                width: "250px",
                ajax: {
                    url: "{{ route('cards.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            mustSelect: true,
                            selected: @this.cardItemChartOfAccountId,
                            responsibility_center: @this.allotmentReleaseOrder.responsibility_center_id,
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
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

        function resetCardItemChartOfAccountSelect(inputIndex, selectedChartOfAccount = null) {
            $('#chart_of_account_' + inputIndex).html('').select2({
                placeholder: 'Select a chart of account.',
                width: "100%",
                ajax: {
                    url: "{{ route('cards.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            mustSelect: true,
                            selected: @this.cardItemChartOfAccountId,
                            responsibility_center: @this.allotmentReleaseOrder.responsibility_center_id,
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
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
                .val(@this.cardItemChartOfAccountId[inputIndex])
                .text(selectedChartOfAccount);
            $('#chart_of_account_' + inputIndex).append($newOption).trigger('change');
        }
    </script>
@endpush

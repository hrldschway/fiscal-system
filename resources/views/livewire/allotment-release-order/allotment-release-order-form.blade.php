<div>
    <div class="mt-4 intro-y box p-5">
        <div class="intro-y">
            <div class="flex justify-between">
                <div>
                    <h2 class="text-lg font-medium truncate mr-5 mt-1">
                        Allotment Release Order
                    </h2>
                </div>
                <div class="text-right">
                    <button wire:click="save" wire:loading.attr="disabled" type="submit"
                        class="button w-24 bg-theme-1 text-white">
                        Save
                    </button>
                </div>
            </div>

            <div class="mt-3 grid md:grid-cols-2 gap-4">
                {{-- Type --}}
                <div>
                    <label class="text-small text-gray-800">
                        Type
                    </label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="type" name="type"
                                value="{{ old('type', $allotmentReleaseOrder->type ?? null) }}">
                                @foreach ($allotmentReleaseOrderTypes as $allotmentReleaseOrderType)
                                    <option value="{{ $allotmentReleaseOrderType }}"
                                        {{ isset($allotmentReleaseOrder) && $allotmentReleaseOrder->type == $allotmentReleaseOrderType? 'selected': null }}>
                                        {{ $allotmentReleaseOrderType }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @error('allotmentReleaseOrder.type')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Type --}}

                {{-- Fund Account --}}
                <div>
                    <label class="text-small text-gray-800">Fund Account</label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="fund_account_id" name="fund_account_id"
                                value="{{ old('fund_account_id', $allotmentReleaseOrder->fund_account_id ?? null) }}">
                            </select>
                        </div>

                        <a href="{{ route('fundAccounts.create') }}" data-toggle="tab" title="Add Creditor"
                            class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </a>
                    </div>

                    @error('allotmentReleaseOrder.fund_account_id')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Fund Account --}}
            </div>

            <div class="mt-3 grid md:grid-cols-2 gap-4">
                {{-- Function Program Project --}}
                <div>
                    <label class="text-small text-gray-800">Function Program Project</label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="function_program_project_id" name="function_program_project_id"
                                value="{{ old('function_program_project_id', $allotmentReleaseOrder->function_program_project_id ?? null) }}">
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

                    @error('allotmentReleaseOrder.function_program_project_id')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Function Program Project --}}

                {{-- Responsibility Center - (Department / Office) --}}
                <div>
                    <label class="text-small text-gray-800">Responsibility Center - (Department / Office)</label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="responsibility_center_id" name="responsibility_center_id" class="w-full"
                                value="{{ old('responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id ?? null) }}">
                            </select>
                        </div>

                        <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab" title="Add Creditor"
                            class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </a>
                    </div>

                    @error('allotmentReleaseOrder.responsibility_center_id')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Responsibility Center - (Department / Office) --}}

                {{-- Appropriation Source Type --}}
                <div>
                    <label class="text-small text-gray-800">
                        Appropriation Source Type
                    </label>
                    <div class="mt-2 flex items-center">
                        <div class="w-full" wire:ignore>
                            <select id="appropriation_source_type" name="appropriation_source_type"
                                value="{{ old('appropriation_source_type', $allotmentReleaseOrder->appropriation_source_type ?? null) }}">
                                @foreach ($appropriationSourceTypes as $appropriationSourceType)
                                    <option value="{{ $appropriationSourceType }}"
                                        {{ isset($allotmentReleaseOrder) &&$allotmentReleaseOrder->appropriation_source_type == $appropriationSourceType? 'selected': null }}>
                                        {{ $appropriationSourceType }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @error('allotmentReleaseOrder.appropriation_source_type')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Appropriation Source Type --}}

                {{-- Date of Issue --}}
                <div>
                    <label class="text-small text-gray-800">Date of Issue</label>
                    <input wire:model="allotmentReleaseOrder.date_of_issue" id="date_of_issue" type="date"
                        class="input w-full border mt-2 @error('date_of_issue') is-invalid @enderror"
                        name="date_of_issue">
                    @error('allotmentReleaseOrder.date_of_issue')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Date of Issue --}}
            </div>

            {{-- Purpose --}}
            <div class="mt-3">
                <label for="purpose" class="text-small text-gray-800">Purpose</label>

                <div class="mt-2">
                    <textarea wire:model="allotmentReleaseOrder.purpose" id="purpose" placeholder="Enter purpose."
                        class="w-full px-3 py-2 text-gray-800 border rounded-lg focus:outline-none @error('purpose') is-invalid @enderror"
                        rows="4" name="purpose" autofocus>{{ old('purpose') }}</textarea>

                    @error('allotmentReleaseOrder.purpose')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            {{-- Purpose --}}

            {{-- Notes --}}
            <div class="mt-3">
                <label for="notes" class="text-small text-gray-800">Notes:</label>

                <div class="mt-2">
                    <textarea wire:model="allotmentReleaseOrder.notes" id="notes" placeholder="Enter notes..."
                        class="w-full px-3 py-2 text-gray-800 border rounded-lg focus:outline-none @error('notes') is-invalid @enderror"
                        rows="4" name="notes" autofocus>{{ old('notes') }}</textarea>

                    @error('allotmentReleaseOrder.notes')
                        <div class="text-red-800">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            {{-- Notes --}}
        </div>
    </div>

    <div class="mt-4 intro-y box overflow-x-auto">
        <div class="intro-x">
            <div class="intro-y col-span-12">
                <h2 class="p-5 mt-4 text-lg font-medium truncate">
                    Allotment Release Order Items
                </h2>

                <table class="table table-auto table-report sm:mt-2">
                    <thead>
                        <tr>
                            <th class="text-center">
                                Object of Expenditures
                            </th>
                            <th class="text-center">
                                Total Appropriation
                            </th>
                            <th class="text-center">
                                Reserved
                            </th>
                            <th class="text-center">
                                Net Program
                            </th>
                            <th class="text-center">
                                Prior Release
                            </th>
                            <th class="text-center">
                                This Release
                            </th>
                            <th class="text-center">
                                Total Release
                            </th>
                            <th class="text-center">
                                Balance Appropriation
                            </th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <div class="w-full" wire:ignore>
                                    <select id="chart_of_account_0" name="chartOfAccountId.0"
                                        value="{{ old('chartOfAccountId.0', null) }}">
                                    </select>
                                </div>
                                @error('chartOfAccountId.0')
                                    <div class="text-red-800">{{ $message }}</div>
                                @enderror
                            </td>
                            <td class="text-center">
                                <span>
                                    {{ Arr::get($totalAppropriation, '0', null) ? number_format($totalAppropriation[0], 2) : null }}
                                </span>
                            </td>
                            <td class="text-center">
                                <input wire:model.lazy="reserved.0" type="number" min="0" name="reserved.0"
                                    class="input w-full border text-right">
                                @error('reserved.0')
                                    <div class="text-red-800">{{ $message }}</div>
                                @enderror
                            </td>
                            <td class="text-center">
                                <span>{{ Arr::get($netProgram, '0', null) ? number_format($netProgram[0], 2) : null }}</span>
                            </td>
                            <td class="text-center">
                                <span>{{ Arr::get($priorRelease, '0', null) ? number_format($priorRelease[0], 2) : null }}</span>
                            </td>
                            <td class="text-center">
                                Present Release 0
                                <input wire:model.lazy="presentRelease.0" type="number" min="0"
                                    class="input w-full border text-right" name="presentRelease.0">
                                @error('presentRelease.0')
                                    <div class="text-red-800">{{ $message }}</div>
                                @enderror
                            </td>
                            <td class="text-center">
                                <span>{{ Arr::get($totalRelease, '0', null) ? number_format($totalRelease[0], 2) : null }}</span>
                            </td>
                            <td class="text-center">
                                <span>{{ Arr::get($balanceAppropriation, '0', null) ? number_format($balanceAppropriation[0], 2) : null }}</span>
                            </td>
                            <td>
                                <button wire:click="initializeFirstAllotmentReleaseOrderItem" class="ml-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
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
                                            name="chartOfAccountId.{{ $value }}"
                                            value="{{ old('chartOfAccountId.' . $value, null) }}">
                                        </select>
                                    </div>
                                    @error('chartOfAccountId.' . $value)
                                        <div class="text-red-800">{{ $message }}</div>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <span>
                                        {{ Arr::get($totalAppropriation, $value, null) ? number_format($totalAppropriation[$value], 2) : null }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <input wire:model.lazy="reserved.{{ $value }}" type="number" min="0"
                                        class="input w-full border text-right" name="reserved.{{ $value }}">
                                    @error('reserved.' . $value)
                                        <div class="text-red-800">{{ $message }}</div>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <span>
                                        {{ Arr::get($netProgram, $value, null) ? number_format($netProgram[$value], 2) : null }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span>
                                        {{ Arr::get($priorRelease, $value, null) ? number_format($priorRelease[$value], 2) : null }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <input wire:model.lazy="presentRelease.{{ $value }}" type="number" min="0"
                                        class="input w-full border text-right"
                                        name="presentRelease.{{ $value }}">
                                    @error('presentRelease.' . $value)
                                        <div class="text-red-800">{{ $message }}</div>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <span>
                                        {{ Arr::get($totalRelease, $value, null) ? number_format($totalRelease[$value], 2) : null }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span>
                                        {{ Arr::get($balanceAppropriation, $value, null) ? number_format($balanceAppropriation[$value], 2) : null }}
                                    </span>
                                </td>
                                <td>
                                    <button wire:click="removeInput({{ $value }})" class="ml-2">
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
                            <td colspan="9">
                                <button wire:click.prevent="addInput({{ $inputNo }})"
                                    class="button w-full bg-theme-1 text-white">
                                    Add Allotment Release Order Item
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:load', function() {
            const inputs = @this.inputs;
            Object.assign(inputs).forEach(index => {
                $('#chart_of_account_' + index).on('change', function(e) {
                    @this.set('chartOfAccountId.' + index, e.target.value);
                    @this.setChartOfAccount(index, e.target.value);
                });
            });
        })
        $(document).ready(function() {
            renderFundAccountSelect()
            renderFunctionProgramProjectSelect();
            renderResponsibilityCenterSelect();
            renderAppropriationSourceTypeSelect();
            renderChartOfAccountSelect();
            renderTypeSelect();

            @this.set('allotmentReleaseOrder.appropriation_source_type', $('#appropriation_source_type').val());
            @this.set('allotmentReleaseOrder.type', $('#type').val());

            $('#fund_account_id').on('change', function(e) {
                @this.set('allotmentReleaseOrder.fund_account_id', e.target.value);
                $('#function_program_project_id').empty();
                $('#responsibility_center_id').empty();
                renderFunctionProgramProjectSelect(e.target.value);
            });

            $('#function_program_project_id').on('change', function(e) {
                @this.set('allotmentReleaseOrder.function_program_project_id', e.target.value);
                $('#responsibility_center_id').empty();
                renderResponsibilityCenterSelect(e.target.value);
            });

            $('#responsibility_center_id').on('change', function(e) {
                @this.set('allotmentReleaseOrder.responsibility_center_id', e.target.value);
            });

            $('#appropriation_source_type').on('change', function(e) {
                @this.set('allotmentReleaseOrder.appropriation_source_type', e.target.value);
            });

            $('#chart_of_account_0').on('change', function(e) {
                @this.set('chartOfAccountId.0', e.target.value);
                @this.setChartOfAccount(0, e.target.value);
            });

            $('#type').on('change', function(e) {
                @this.set('allotmentReleaseOrder.type', e.target.value);
            });

            window.addEventListener('render-select', event => {
                const index = event.detail.inputIndex;
                $('#chart_of_account_' + index).select2({
                    placeholder: 'Select a chart of account.',
                    width: "100%",
                    ajax: {
                        url: "{{ route('allotmentReleaseOrders.chartOfAccounts') }}",
                        data: function(params) {
                            var query = {
                                selected: @this.chartOfAccountId,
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
                    @this.set('chartOfAccountId.' + index, e.target.value);
                    @this.setChartOfAccount(index, e.target.value);
                });
            })

            window.addEventListener('reset-select', event => {
                const index = event.detail.inputIndex;
                const selectedChartOfAccount = event.detail.selectedChartOfAccount;
                resetChartOfAccountSelect(index, selectedChartOfAccount);
            })
        });
    </script>
    <script>
        function renderAppropriationSourceTypeSelect() {
            $('#appropriation_source_type').select2({
                placeholder: 'Select an appropriation source type.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });
        }

        function renderTypeSelect() {
            $('#type').select2({
                placeholder: 'Select type.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });
        }

        function renderFunctionProgramProjectSelect(fundAccountId = null) {
            $('#function_program_project_id').select2({
                placeholder: 'Select a function program project.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.functionProgramProjects') }}",
                    data: function(params) {
                        var query = {
                            selectedFundAccount: fundAccountId,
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
                .val("{{ $allotmentReleaseOrder->function_program_project_id }}")
                .text(
                    "{{ object_get($allotmentReleaseOrder->functionProgramProject, 'code', null) }} - ({{ object_get($allotmentReleaseOrder->functionProgramProject, 'name', null) }})"
                );
            $("#function_program_project_id").append($newOption).trigger('change');
        }

        function renderResponsibilityCenterSelect(functionProgramProjectId = null) {
            $('#responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.responsibilityCenters') }}",
                    data: function(params) {
                        var query = {
                            selectedFundAccount: @this.allotmentReleaseOrder.fund_account_id,
                            selectedFunctionProgramProject: functionProgramProjectId,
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
                .val("{{ $allotmentReleaseOrder->responsibility_center_id }}")
                .text(
                    "{{ object_get($allotmentReleaseOrder->responsibilityCenter, 'code', null) }} - ({{ object_get($allotmentReleaseOrder->responsibilityCenter, 'title', null) }})"
                );
            $("#responsibility_center_id").append($newOption).trigger('change');
        }

        function renderChartOfAccountSelect() {
            $('#chart_of_account_0').select2({
                placeholder: 'Select a chart of account.',
                width: "250px",
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            selected: @this.chartOfAccountId,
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

        function resetChartOfAccountSelect(inputIndex, selectedChartOfAccount = null) {
            $('#chart_of_account_' + inputIndex).html('').select2({
                placeholder: 'Select a chart of account.',
                width: "100%",
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            selected: @this.chartOfAccountId,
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
                .val(@this.chartOfAccountId[inputIndex])
                .text(selectedChartOfAccount);
            $('#chart_of_account_' + inputIndex).append($newOption).trigger('change');
        }

        function renderFundAccountSelect() {
            $('#fund_account_id').select2({
                placeholder: 'Select a fund account.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.fundAccounts') }}",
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

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $allotmentReleaseOrder->fund_account_id }}")
                .text(
                    "{{ object_get($allotmentReleaseOrder->fundAccount, 'code', null) }} - ({{ object_get($allotmentReleaseOrder->fundAccount, 'name', null) }})"
                );
            $("#fund_account_id").append($newOption).trigger('change');
        }
    </script>
@endpush

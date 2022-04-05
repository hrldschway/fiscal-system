<div class="mt-4 intro-y box overflow-x-auto">
    <div class="intro-x">
        <div class="intro-y col-span-12 p-5">
            <div class="flex justify-between">
                <div>
                    <h2 class="text-lg font-medium truncate mr-5 mt-1">
                        Allotment Release Order Items
                    </h2>
                </div>
                <div class="text-right">
                    <button wire:click="save" wire:loading.attr="disabled" type="submit"
                        class="button w-24 bg-theme-1 text-white">
                        Save
                    </button>
                </div>
            </div>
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
                                {{ Arr::get($totalAppropriation, '0', null) ? number_format($totalAppropriation[0], 2) : null}}
                            </span>
                        </td>
                        <td class="text-center">
                            <input wire:model.lazy="reserved.0" type="number" min="0" class="input w-full border text-right"
                                name="reserved.0">
                            @error('reserved.0')
                                <div class="text-red-800">{{ $message }}</div>
                            @enderror
                        </td>
                        <td class="text-center">
                            <span>
                                {{ Arr::get($netProgram, '0', null) ? number_format($netProgram[0], 2) : null }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span>
                                {{ Arr::get($priorRelease, '0', null) ? number_format($priorRelease[0], 2) : null }}
                            </span>
                        </td>
                        <td class="text-center">
                            <input wire:model.lazy="presentRelease.0" type="number" min="0" class="input w-full border text-right"
                                name="presentRelease.0">
                            @error('presentRelease.0')
                                <div class="text-red-800">{{ $message }}</div>
                            @enderror
                        </td>
                        <td class="text-center">
                            <span>
                                {{ Arr::get($totalRelease, '0', null) ? number_format($totalRelease[0]) : null }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span>
                                {{ Arr::get($balanceAppropriation, '0', null) ? number_format($balanceAppropriation[0], 2) : null }}
                            </span>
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
                                    class="input w-full border text-right" name="presentRelease.{{ $value }}">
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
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
        });

        $(document).ready(function() {
            renderChartOfAccountSelect();

            $('#chart_of_account_0').on('change', function(e) {
                @this.set('chartOfAccountId.0', e.target.value);
                @this.setChartOfAccount(0, e.target.value);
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
                                responsibility_center: "{{ object_get($allotmentReleaseOrder, 'responsibility_center_id', null) }}",
                                allotment_release_order: "{{ object_get($allotmentReleaseOrder, 'id', null) }}",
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

        function renderChartOfAccountSelect() {
            console.log(@this.chartOfAccountId);
            console.log(@this.allotmentReleaseOrder);
            $('#chart_of_account_0').select2({
                placeholder: 'Select a chart of account.',
                width: "250px",
                ajax: {
                    url: "{{ route('allotmentReleaseOrders.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            selected: @this.chartOfAccountId,
                            responsibility_center: "{{ object_get($allotmentReleaseOrder, 'responsibility_center_id', null) }}",
                            allotment_release_order: "{{ object_get($allotmentReleaseOrder, 'id', null) }}",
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
                            responsibility_center: "{{ object_get($allotmentReleaseOrder, 'responsibility_center_id', null) }}",
                            allotment_release_order: "{{ object_get($allotmentReleaseOrder, 'id', null) }}",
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
    </script>
@endpush

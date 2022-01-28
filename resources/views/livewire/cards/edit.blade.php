<div>
    <form method="POST">
        <div class="flex justify-between mt-8">
            <div>
                <h2 class="text-lg font-medium truncate mr-5 mt-1">
                    Obligation Request Create Form
                </h2>
            </div>
            
            {{-- <div class="text-right">
                <button wire:loading.attr="disabled" type="submit"
                    class="button w-24 bg-theme-1 text-white">
                    Create
                </button>
            </div> --}}
        </div>

        <div class="grid grid-cols-12 gap-6 mt-5">
            <div class="intro-y col-span-12">
                @csrf

                <div class="intro-y box p-5">
                    <!-- Payee -->
                    <div class="mt-3">
                        <label class="text-small text-gray-700">Payee</label>

                        <div class="input w-full border mt-1">
                            <span>
                                {{ $card->payeeable->name }}
                            </span>
                        </div>
                    </div>
                    <!-- Payee -->

                    <!-- Responsibility Center -->
                    <div class="mt-3">
                        <label class="text-small text-gray-700">Responsibility Center</label>
                        
                        <div class="input w-full border mt-1">
                            <span>
                                {{ $card->responsibilityCenter->title }}
                            </span>
                        </div>
                    </div>
                    <!-- Responsibility Center -->

                    <!-- Function Program Project -->
                    <div class="mt-3">
                        <label class="text-small text-gray-700">Function Program Project</label>
                        
                        <div class="input w-full border mt-1">
                            <span>
                                {{ $card->functionProgramProject->name }}
                            </span>
                        </div>
                    </div>
                    <!-- Function Program Project -->

                    <!-- Amount -->
                    <div class="mt-3">
                        <label class="text-small text-gray-700">Amount</label>

                        <div class="input w-full border mt-1">
                            <span>{{ number_format($amount, 2) }}</span>
                        </div>
                    </div>
                    <!-- Amount -->

                    <!-- Remarks -->
                    <div class="mt-3">
                        <label for="remarks" class="text-small text-gray-700">Remarks:</label>

                        <div class="input w-full border mt-1">
                            <span>
                                {{ $card->remarks }}
                            </span>
                        </div>
                    </div>
                    <!-- Remarks -->
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6 mt-5">
            <div class="intro-x col-span-12 md:col-span-9">
                <div class="intro-y">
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
                            @foreach ($card->cardItems as $key => $cardItem)
                                <tr>
                                    <td style="width: 30%;">
                                        <div class="w-full" wire:ignore>
                                            <select id="chart_of_account_{{ $cardItem->chart_of_account_id }}" name="cardItemChartOfAccountId.{{ $cardItem->id }}"
                                                value="{{ old('cardItemChartOfAccountId.' . $cardItem->chart_of_account_id, null) }}">
                                            </select>
                                        </div>

                                        @error('cardItemChartOfAccountId.{{ $cardItem->chart_of_account_id }}')
                                            <div class="text-red-800">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td style="width: 25%">
                                        <input wire:model.lazy="cardItemAmount.{{ $cardItem->id }}" type="number" min="0"
                                            class="input w-full border text-right mt-5" name="cardItemAmount.{{ $cardItem->id }}">
                                            
                                        <div class="text-right">
                                            <span class="mr-2 mt-2">
                                                Available:
                                                {{ number_format(Arr::get($cardItemPresentRelease, $key, 0), 2) }}
                                            </span>
                                        </div>

                                        @error('cardItemAmount.{{ $cardItem->id }}')
                                            <div class="text-red-800">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td class="text-center" style="width: 40%">
                                        <input wire:model.lazy="cardItemRemarks.{{ $cardItem->id }}" type="text"
                                            class="input w-full border text-right" name="cardItemRemarks.{{ $cardItem->id }}"
                                            placeholder="Enter remarks">
                                    </td>
                                    
                                    <td style="width: 5%">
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
                            @endforeach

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
                                                Available:
                                                {{ number_format(Arr::get($cardItemPresentRelease, $value, 0), 2) }}
                                            </span>
                                        </div>

                                        @error('cardItemAmount.' . $value)
                                            <div class="text-red-800">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td class="text-center">
                                        <input wire:model.lazy="cardItemRemarks.{{ $value }}" type="text"
                                            class="input w-full border text-right" name="cardItemRemarks.{{ $value }}"
                                            placeholder="Enter remarks">
                                    </td>

                                    <td>
                                        <button wire:click.prevent="removeInput({{ $value }})"
                                            class="ml-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1"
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

            @if ($appropriationDetails)
                <div class="intro-y col-span-12 md:col-span-3">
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
                                <input class="input w-full border mt-1" name="amount"
                                    value="{{ $presentRelease }}" readonly>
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
    </form>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:load', function() {
            const inputs = @this.inputs;

            Livewire.emit('getCardItemsChartOfAccount');

            Object.assign(inputs).forEach(index => {
                $('#chart_of_account_' + index).on('change', function(e) {
                    @this.set('cardItemChartOfAccountId.' + index, e.target.value);
                });
            });
        });

        $(document).ready(function() {
            window.addEventListener('render-edit-select', event => {
                const chartOfAccountId = event.detail.chartOfAccountId;
                console.log(chartOfAccountId);
                console.log(@this.cardItemChartOfAccountId);
                console.log(@this.cardItemPresentRelease);

                

                $('#chart_of_account_' + chartOfAccountId).select2({
                    placeholder: 'Select a chart of account.',
                    width: "100%",
                    ajax: {
                        url: "{{ route('cards.chartOfAccounts') }}",
                        data: function(params) {
                            var query = {
                                mustSelect: true,
                                selected: @this.cardItemChartOfAccountId,
                                selectedResponsibilityCenter: "{{ $card->responsibility_center_id }}",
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
                    .val(chartOfAccountId)
                    .text(event.detail.coaName);

                $('#chart_of_account_' + chartOfAccountId).append($newOption).trigger('change');
            })

            window.addEventListener('render-add-obrItem-select', event => {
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
                                selectedResponsibilityCenter: @this.responsibilityCenterId,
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

                $('#chart_of_account_' + index).on('change', function(e) {
                    @this.set('cardItemChartOfAccountId.' + index, e.target.value);
                    @this.cardItemAroDetails(e.target.value);
                    console.log(@this.cardItemChartOfAccountId);
                });
            })
        });
    </script>
@endpush
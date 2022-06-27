<div>
    <form wire:submit.prevent="save" method="POST">
        <div class="flex justify-between">
            <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap mt-6">
                Allotment Augmentation Form
            </h2>
            <div class="text-right mt-5 col-span-6 mx-5">
                <button type="submit" class="button w-24 bg-theme-1 text-white">Save</button>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6 mt-5">
            @if ($isInvalid)
                <div class="intro-y box col-span-12 p-5 mt-5">
                    <p class="mr-2 mt-2 text-theme-6 text-center text-center">
                        The source and destination of responsibility center must be different <br />
                        or the source and destination of chart of account must be different.
                    </p>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-12 gap-6 mt-5">
            {{-- Source --}}
            <div class="intro-y col-span-12 md:col-span-6">
                <div class="intro-y box p-5">
                    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                        Allotment Source
                    </h2>

                    <div class="mt-3">
                        <label class="text-small text-gray-700">
                            Responsibility Center
                        </label>
                        <div class="w-full mt-1" wire:ignore>
                            <select id="source_responsibility_center_id" name="source_responsibility_center_id"
                                value="{{ old('source_responsibility_center_id', $sourceResponsibilityCenterId) }}"></select>
                        </div>
                        @error('augmentation.source_responsibility_center_id')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label class="text-small text-gray-700">
                            Chart of Account
                        </label>
                        <div class="w-full mt-1" wire:ignore>
                            <select id="source_chart_of_account_id" name="source_chart_of_account_id">
                            </select>
                        </div>
                        @error('augmentation.source_chart_of_account_id')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    @if ($appropriationDetails)
                        <h3 class="text-lg font-medium text-gray-700 whitespace-no-wrap mt-2">
                            Appropriation
                        </h3>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Total Appropriation
                            </label>
                            <input class="input w-full border mt-1 text-right" value="@money(Arr::get($appropriationDetails, 'total_appropriation', 0), 'PHP')" name="amount"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Reserved
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($appropriationDetails, 'reserved', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Net Program
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($appropriationDetails, 'net_program', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Prior Release
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($appropriationDetails, 'prior_release', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Present Release
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($appropriationDetails, 'present_release', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Total Release
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($appropriationDetails, 'total_release', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Balance Appropriation
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($appropriationDetails, 'balance_appropriation', 0), 'PHP')"
                                readonly>
                        </div>
                    @endif
                </div>
            </div>
            {{-- Source --}}

            {{-- Destination --}}
            <div class="intro-y col-span-12 md:col-span-6">
                <div class="intro-y box p-5">
                    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                        Destination
                    </h2>

                    <div class="mt-3">
                        <label class="text-small text-gray-700">
                            Responsibility Center
                        </label>
                        <div class="mt-1 w-full" wire:ignore>
                            <select id="destination_responsibility_center_id"
                                name="destination_responsibility_center_id">
                            </select>
                        </div>
                        @error('augmentation.destination_responsibility_center_id')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label class="text-small text-gray-700">
                            Chart of Account
                        </label>
                        <div class="w-full mt-1" wire:ignore>
                            <select id="destination_chart_of_account_id" name="destination_chart_of_account_id">
                            </select>
                        </div>
                        @error('augmentation.destination_chart_of_account_id')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label class="text-small text-gray-700">
                            Appropriation Source
                        </label>
                        <div class="w-full mt-1" wire:ignore>
                            <select id="appropriation_source_id" name="appropriation_source_id"
                                value="{{ old('appropriation_source_id', $augmentation->appropriation_source_id ?? null) }}">
                            </select>
                        </div>
                        @error('augmentation.appropriation_source_id')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    @if ($destinationAppropriationDetails)
                        <h3 class="text-lg font-medium text-gray-700 whitespace-no-wrap mt-2">
                            Appropriation
                        </h3>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Total Appropriation
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($destinationAppropriationDetails, 'total_appropriation', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Reserved
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($destinationAppropriationDetails, 'reserved', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Net Program
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount" value="@money(Arr::get($destinationAppropriationDetails, 'net_program', 0), 'PHP')"
                                readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Prior Release
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount"
                                value="@money(Arr::get($destinationAppropriationDetails, 'prior_release', 0), 'PHP')" readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Present Release
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount"
                                value="@money(Arr::get($destinationAppropriationDetails, 'present_release', 0), 'PHP')" readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Total Release
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount"
                                value="@money(Arr::get($destinationAppropriationDetails, 'total_release', 0), 'PHP')" readonly>
                        </div>

                        <div class="mt-3">
                            <label class="text-small text-gray-700">
                                Balance Appropriation
                            </label>
                            <input class="input w-full border mt-1 text-right" name="amount"
                                value="@money(Arr::get($destinationAppropriationDetails, 'balance_appropriation', 0), 'PHP')" readonly>
                        </div>
                    @endif
                </div>
            </div>
            {{-- Destination --}}
        </div>

        <div class="grid grid-cols-12 gap-6 mt-5">
            <div class="intro-y col-span-12">
                <div class="grid grid-cols-12 intro-y box p-5">
                    <div class="mt-3 col-span-5 mr-2">
                        <label class="text-small text-gray-700">
                            Date Entry
                        </label>
                        <input wire:model="augmentation.date_entry" id="date_entry" type="date"
                            class="input w-full border mt-1 @error('date_entry') is-invalid @enderror"
                            name="date_entry"
                            value="{{ old('date_entry', $augmentation->date_entry ?? date('Y-m-d')) }}" required
                            autofocus>
                        @error('date_entry')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mt-3 col-span-7 ml-2">
                        <label class="text-small text-gray-700">
                            Allotment Release Order
                        </label>
                        <div class="w-full mt-1" wire:ignore>
                            <select id="allotment_release_order_item_id" name="allotment_release_order_item_id"
                                value="{{ old('allotment_release_order_item_id', $augmentation->allotment_release_order_item_id ?? null) }}">
                            </select>
                        </div>
                        @error('augmentation.allotment_release_order_item_id')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mt-3 col-span-6 mr-4">
                        <label class="text-small text-gray-700">
                            Reference No.
                        </label>
                        <input wire:model="augmentation.reference_number" id="reference_number" type="text"
                            class="input w-full border mt-1 " name="reference_number">
                        @error('augmentation.reference_number')
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mt-3 col-span-6">
                        <label class="text-small text-gray-700">
                            Amount
                        </label>
                        <input wire:model="augmentation.amount" id="amount" type="text"
                            class="input w-full border mt-1 " name="amount">
                        <div class="grid grid-cols-12">
                            <span class="col-span-12 text-theme-3 mt-1">
                                Available Amount: ₱{{ number_format($allowedAmount, 2) }}
                            </span>
                            <span class="col-span-12">
                                @error('augmentation.amount')
                                    <span class="mr-2 mt-2 text-theme-6">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderSourceResponsibilityCentersSelect();
            renderSourceChartOfAccountsSelect();
            renderDestinationResponsibilityCentersSelect();
            renderDestinationChartOfAccountsSelect();
            renderAllotmentReleaseOrderItemId();
            renderAppropriationSourceSelect();

            $('#source_responsibility_center_id').on('change', function(e) {
                @this.set('augmentation.source_responsibility_center_id', e.target.value);
                $('#source_chart_of_account_id').empty();
                renderSourceChartOfAccountsSelect();
            });

            $('#source_chart_of_account_id').on('change', function(e) {
                @this.set('augmentation.source_chart_of_account_id', e.target.value);
            });

            $('#destination_responsibility_center_id').on('change', function(e) {
                @this.set('augmentation.destination_responsibility_center_id', e.target.value);
                $('#destination_chart_of_account_id').empty();
                renderDestinationChartOfAccountsSelect();
            });

            $('#destination_chart_of_account_id').on('change', function(e) {
                @this.set('augmentation.destination_chart_of_account_id', e.target.value);
            });

            $('#allotment_release_order_item_id').on('change', function(e) {
                @this.set('augmentation.allotment_release_order_item_id', e.target.value);
            });

            $('#appropriation_source_id').on('change', function(e) {
                @this.set('augmentation.appropriation_source_id', e.target.value);
            });

            window.addEventListener('reset-allotment-release-order-item', event => {
                clearAllotmentReleaseOrderItemId();
                @this.set('augmentation.allotment_release_order_item_id', null);
                @this.set('allowedAmount', 0);
            })
        });

        function renderSourceResponsibilityCentersSelect(exception = null) {
            $('#source_responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('augmentations.responsibilityCenters') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            except: exception,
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

        function renderSourceChartOfAccountsSelect(exception = null, responsibilityCenterId) {
            $('#source_chart_of_account_id').select2({
                placeholder: 'Select a chart of account.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('augmentations.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            selectedResponsibilityCenter: responsibilityCenterId,
                            search: params.term,
                            except: exception,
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

        function renderDestinationResponsibilityCentersSelect(sourceResponsibilityCenterId = null) {
            $('#destination_responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('augmentations.responsibilityCenters') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            except: sourceResponsibilityCenterId,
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

        function renderDestinationChartOfAccountsSelect(sourceDestinationChartOfAccountId = null, responsibilityCenterId =
            null) {
            $('#destination_chart_of_account_id').select2({
                placeholder: 'Select a chart of account.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('augmentations.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            selectedResponsibilityCenter: responsibilityCenterId,
                            except: sourceDestinationChartOfAccountId,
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

        function renderAllotmentReleaseOrderItemId() {
            $('#allotment_release_order_item_id').select2({
                placeholder: 'Select an allotment release order item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('augmentations.allotmentReleaseOrderItems') }}",
                    data: function(params) {
                        var query = {
                            responsibilityCenter: @this.augmentation.source_responsibility_center_id,
                            chartOfAccount: @this.augmentation.source_chart_of_account_id,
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

        function clearAllotmentReleaseOrderItemId() {
            $('#allotment_release_order_item_id').html('').select2({
                placeholder: 'Select an allotment release order item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('augmentations.allotmentReleaseOrderItems') }}",
                    data: function(params) {
                        var query = {
                            responsibilityCenter: @this.augmentation.source_responsibility_center_id,
                            chartOfAccount: @this.augmentation.source_chart_of_account_id,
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

        function renderAppropriationSourceSelect() {
            $('#appropriation_source_id').select2({
                placeholder: 'Select an appropriation source.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('augmentations.appropriationSources') }}",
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
    </script>
@endpush

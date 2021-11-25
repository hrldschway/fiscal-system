<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-end">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div class="w-full mr-2" wire:ignore>
                            <select id="responsibilityCenterId" name="responsibility_center_id"></select>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 mt-6">
                    <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                        <table class="table table-report sm:mt-2">
                            <thead>
                                <tr>
                                    <th class="text-left">
                                        FUNCTION / PROGRAM PROJECT / ACTIVITY
                                    </th>
                                    <th class="text-center">
                                        ACCOUNT CODE
                                    </th>
                                    <th class="text-center">
                                        APPROPRIATION
                                    </th>
                                    <th class="text-center">
                                        ALLOTMENT
                                    </th>
                                    <th class="text-center">
                                        OBLIGATIONS
                                    </th>
                                    <th class="text-center">
                                        APPROPRIATION BALANCE
                                    </th>
                                    <th class="text-center">
                                        ALLOTMENT BALANCE
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($responsibilityCenter)
                                    <tr>
                                        <td class="text-left">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    {{ Str::upper($responsibilityCenter->responsibilityCenterType->name) }}
                                                </div>
                                                <div class="font-bold">
                                                    {{ $responsibilityCenter->code }}
                                                </div>
                                                <div>
                                                    {{ $responsibilityCenter->title }}
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan="6"></td>
                                    </tr>
                                @endif

                                @foreach ($allotmentClasses as $allotmentClass)
                                    @if ($allotmentClass->chartOfAccounts->isNotEmpty())
                                        <tr>
                                            <td class="text-left w-1/2">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold italic">
                                                        {{ Str::upper($allotmentClass->class) }}
                                                    </div>
                                                    @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                        <div>{{ $chartOfAccount->name }}</div>
                                                    @endforeach
                                                    <div class="italic uppercase">Total {{ $allotmentClass->class }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div></div>
                                                    @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                        <div>{{ $chartOfAccount->code }}</div>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                        <div>
                                                            ₱{{ number_format($chartOfAccount->total_appropriation_amount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format($allotmentClass->chartOfAccounts->sum('total_appropriation_amount'), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                        <div>
                                                            ₱{{ number_format($chartOfAccount->total_allotment_amount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format($allotmentClass->chartOfAccounts->sum('total_allotment_amount'), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                        <div>
                                                            ₱{{ number_format($chartOfAccount->total_obligation_amount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format($allotmentClass->chartOfAccounts->sum('total_obligation_amount'), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                        <div>
                                                            ₱{{ number_format($chartOfAccount->balance_appropriation_amount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format($allotmentClass->chartOfAccounts->sum('balance_appropriation_amount'), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                        <div>
                                                            ₱{{ number_format($chartOfAccount->balance_allotment_amount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div>
                                                        ₱{{ number_format($allotmentClass->chartOfAccounts->sum('balance_allotment_amount'), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCenterSelect();

            $('#responsibilityCenterId').on('change', function(e) {
                @this.set('responsibilityCenterId', e.target.value);
            });
        });

        function renderResponsibilityCenterSelect() {
            $('#responsibilityCenterId').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('reports.responsibilityCenters') }}",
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

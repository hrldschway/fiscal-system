<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form wire:submit.prevent="save">
                    @csrf

                    <!-- BEGIN: Form Layout -->
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            <div class="intro-y box p-5">
                                <div
                                    class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
                                    <h2 class="font-medium text-base mr-auto">
                                        @if ($checklist->id) Update Checklist @else Add Checklist @endif
                                    </h2>
                                </div>

                                {{-- Chart of Account --}}
                                <div class="px-5 py-2 mt-2">
                                    <label class="text-small text-gray-700">
                                        Chart of Account
                                    </label>
                                    <div class="mt-2 flex items-center">
                                        <div class="w-full" wire:ignore>
                                            <select id="chart_of_account_id" name="chart_of_account_id"
                                                class="w-full"
                                                value="{{ old('chart_of_account_id', $chartOfAccountId ?? null) }}">
                                            </select>
                                        </div>

                                        <a href="{{ route('chartOfAccounts.create') }}" target="_blank"
                                            title="Add Chart of Account" class="btn btn-secondary ml-2 rounded-md"
                                            style="background-color: #dfdede">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </a>
                                    </div>

                                    @error('chartOfAccountId')
                                        <div class="text-red-700">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Chart of Account --}}

                                {{-- Checklist --}}
                                <div class="px-5 py-2 mt-2">
                                    <label class="text-small text-gray-700">
                                        Checklist
                                    </label>
                                    <div class="mt-2 flex items-center">
                                        <div class="w-full" wire:ignore>
                                            <select id="checklist_id" name="checklist_id" class="w-full">
                                            </select>
                                        </div>

                                        {{-- <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab"
                                            title="Add Creditor" class="btn btn-secondary ml-2 rounded-md"
                                            style="background-color: #dfdede">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </a> --}}
                                    </div>

                                    @error('selectedChecklist')
                                        <div class="text-red-700">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Checklist --}}

                                <div class="px-5 py-2 mt-2">
                                    <div style="width: 100%; 
                                    text-align: center; 
                                    border-bottom: 1px solid #000; 
                                    line-height: 0.1em;
                                    margin: 10px 0 10px;">
                                        <span style="background: #fff; padding: 0 10px;">OR CREATE CHECKLIST BELOW</span>
                                    </div>
                                </div>

                                <!-- Code -->
                                <div class="px-5 py-2 mt-2">
                                    <label class="text-small text-gray-700">
                                        Code
                                    </label>
                                    <input wire:model="checklist.code" type="text" class="input w-full border mt-2"
                                        name="code" placeholder="Enter code">
                                    @error('checklist.code')
                                        <span class="mr-2 mt-2 text-theme-6">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <!-- Code -->

                                <!-- Description -->
                                <div class="px-5 py-2 mt-2">
                                    <label for="description" class="text-small text-gray-700">
                                        Description:
                                    </label>

                                    <div class="mt-2">
                                        <textarea wire:model="checklist.description" name="description" rows="4"
                                            class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none"
                                            placeholder="Enter description"></textarea>

                                        @error('checklist.description')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <!-- Description -->

                                <div class="grid justify-items-stretch p-5 mt-2">
                                    <button type="submit" class="button w-24 bg-theme-1 text-white justify-self-end">
                                        @if ($checklist->id) Update @else Create @endif
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: Form Layout -->
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderChartOfAccountSelect();
            renderChecklistSelect();

            $('#checklist_id').on('change', function (e) {
                @this.set('selectedChecklist', e.target.value);
            });

            $('#chart_of_account_id').on('change', function (e) {
                @this.set('chartOfAccountId', e.target.value);
            });
        });

        function renderChartOfAccountSelect() {
            $('#chart_of_account_id').select2({
                placeholder: 'Select a chart of account.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('checklists.chartOfAccounts', [$board->id, $task->id]) }}",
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
                .val("{{ $chartOfAccountId }}")
                .text(
                    "{{ object_get($chartOfAccount, 'code', null) }} - ({{ object_get($chartOfAccount, 'name', null) }})"
                );
            $("#chart_of_account_id").append($newOption).trigger('change');
        }

        function renderChecklistSelect() {
            $('#checklist_id').select2({
                placeholder: 'Select a checklist.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('checklists.checklists', [$board->id, $task->id]) }}",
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
                .val("{{ $chartOfAccountId }}")
                .text(
                    "{{ object_get($chartOfAccount, 'code', null) }} - ({{ object_get($chartOfAccount, 'name', null) }})"
                );
            $("#chart_of_account_id").append($newOption).trigger('change');
        }
    </script>
@endpush

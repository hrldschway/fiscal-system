<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 flex justify-end items-center mt-12">
            <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                <select name="state" id="state" class="input rounded-l-md w-full box h-10">
                    <option value="All">All</option>
                    @foreach ($states as $state)
                        <option value="{{ $state }}">{{ $state }}</option>
                    @endforeach
                </select>
                <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style="padding: 8px">
                    State
                </span>
            </div>

            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13"
                        placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>
        </div>

        <!-- BEGIN: Weekly Top Products -->
        <div class="col-span-12 mt-6 overflow-x-auto">
            <div class="intro-y mt-8 sm:mt-0">
                <table class="table table-report sm:mt-2 text-center">
                    <thead>
                        <tr>
                            <th class="whitespace-no-wrap">
                                User
                            </th>
                            <th class="whitespace-no-wrap">
                                Amount
                            </th>
                            <th class="whitespace-no-wrap">
                                State
                            </th>
                            <th class="whitespace-no-wrap">
                                Transaction Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr class="intro-x h-auto">
                                <td>
                                    {{ object_get($transaction->user, 'name', 'Unknown User') }}
                                </td>
                                <td>
                                    @if ($transaction->state === App\Enums\AllotmentReleaseOrderItemTransactionState::SUBTRACT)
                                        @money(-$transaction->amount ?? 0, 'PHP')
                                    @else
                                        @money($transaction->amount ?? 0, 'PHP')
                                    @endif
                                </td>
                                <td>
                                    {{ $transaction->state }}
                                </td>
                                <td>
                                    {{ date('F j, Y H:i:s A', strtotime($transaction->created_at)) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if (method_exists($transactions, 'links'))
                    <div class="flex justify-center">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderStateSelect();

            $('#state').on('change', function(e) {
                @this.set('state', e.target.value);
            });
        });

        function renderStateSelect() {
            $('#state').select2({
                placeholder: 'Select a state.',
                width: "100%"
            })
        }
    </script>
@endpush

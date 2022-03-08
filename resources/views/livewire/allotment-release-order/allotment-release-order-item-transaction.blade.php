<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <div class="col-span-12 flex justify-between items-center mt-12">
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
        </div>

        <!-- BEGIN: Weekly Top Products -->
        <div class="col-span-12 intro-y">
            <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase tracking-wider">
                                USER
                            </th>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                AMOUNT
                            </th>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                STATE
                            </th>
                            <th class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase tracking-wider">
                                TRANSACTION DATE
                            </th>
                        </tr>
                    </thead>
                    @if ($transactions->isNotEmpty())
                        <tbody>
                            @foreach ($transactions as $transaction)
                                <tr class="intro-x">
                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ object_get($transaction->user, 'name', 'Unknown User') }}
                                        </div>
                                    </td>
                
                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            @if ($transaction->state === App\Enums\AllotmentReleaseOrderItemTransactionState::SUBTRACT)
                                                @money(-$transaction->amount ?? 0, 'PHP')
                                            @else
                                                @money($transaction->amount ?? 0, 'PHP')
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ $transaction->state }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 text-right">
                                        <div class="text-sm leading-5">
                                            {{ date('F j, Y H:i:s A', strtotime($transaction->created_at)) }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endif
                </table>
            </div>

            @if(method_exists($transactions, 'links'))
                <div class="flex justify-center mt-3"> 
                    {{ $transactions->links() }}
                </div>
            @endif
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

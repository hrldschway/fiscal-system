<div>
    <div class="w-full flex justify-end mt-5" style="width: 100%">
        <a href="{{ route('reports.print.scbaa') }}" target="_blank"
            class="items-center hidden px-4 py-2 space-x-3 text-gray-600 transition-colors duration-200 
            transform border rounded-lg lg:flex dark:text-gray-200 dark:border-gray-200 hover:bg-gray-100 
            dark:hover:bg-gray-700 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="feather feather-printer w-4 h-4 mr-2">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                </path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Print
        </a>
    </div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-6">
            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 overflow-x-auto">
                <table class="table border-collapse border-2 bg-white mt-5">
                    <thead>
                        <tr>
                            <th class="border-b-2 border-r-2 text-center">
                                Particulars
                            </th>
                            <th class="border-b-2 border-r-2 text-center">
                                Annual Budget
                            </th>
                            @foreach ($scbaaSupplementals as $scbaaSupplemental)
                                <th class="border-b-2 border-r-2 text-center" colspan="2">
                                    {{ $scbaaSupplemental->name }}
                                </th>
                            @endforeach
                            <th class="border-b-2 border-r-2 text-center">
                                Final
                            </th>
                            <th class="border-b-2 border-r-2 text-center">
                                Difference Original and Final
                            </th>
                            <th class="border-b-2 border-r-2 text-center">
                                Actual Amount
                            </th>
                            <th class="border-b text-center">
                                Difference Final Budget and Actual
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scbaaParticulars as $scbaaParticular)
                            <tr class="intro-x h-auto">
                                <td class="border-b-2 border-r-2 text-left font-bold">
                                    {{ $scbaaParticular->name }}
                                </td>
                                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                                    @if ($scbaaParticular->scbaaAmount)
                                        <span>
                                            @money(object_get($scbaaParticular->scbaaAmount, 'original', 0), 'PHP')
                                        </span>
                                    @else
                                        <input id="amount" type="text"
                                            class="input w-full border text-right @error('amount') is-invalid @enderror"
                                            name="amount" placeholder="Enter original amount" required autofocus>
                                    @endif
                                </td>

                                @foreach ($scbaaSupplementals as $scbaaSupplemental)
                                    @php
                                        $scbaaSupplementalAmounts = App\Http\Livewire\Scbaa\ScbaaIndex::getScbaaSupplementalAmounts($scbaaParticular->id, $scbaaSupplemental->id);
                                    @endphp

                                    @foreach ($scbaaSupplementalAmounts as $scbaaSupplementalAmount)
                                        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                                            @if (object_get($scbaaSupplementalAmount, 'amount', false))
                                                <span>
                                                    @money($scbaaSupplementalAmount->amount ?? 0, 'PHP')
                                                </span>
                                            @else
                                                <input id="amount" type="text"
                                                    class="input w-full border text-right @error('amount') is-invalid @enderror"
                                                    name="amount" placeholder="Enter supplemental amount" required
                                                    autofocus>
                                            @endif
                                        </td>
                                    @endforeach
                                @endforeach

                                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                                    @if (object_get($scbaaParticular->scbaaAmount, 'final', false))
                                        <span>
                                            @money($scbaaParticular->scbaaAmount->final ?? 0, 'PHP')
                                        </span>
                                    @else
                                        <input id="amount" type="text"
                                            class="input w-full border text-right @error('amount') is-invalid @enderror"
                                            name="amount" placeholder="Enter final amount" required autofocus>
                                    @endif
                                </td>

                                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                                    @money(object_get($scbaaParticular->scbaaAmount, 'original_final_difference', 0), 'PHP')
                                </td>

                                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                                    @if (object_get($scbaaParticular->scbaaAmount, 'actual_amount', false))
                                        <span>
                                            @money($scbaaParticular->scbaaAmount->actual_amount, 'PHP')
                                        </span>
                                    @else
                                        <input id="amount" type="text"
                                            class="input w-full border text-right @error('amount') is-invalid @enderror"
                                            name="amount" placeholder="Enter actual amount" required autofocus>
                                    @endif
                                </td>
                                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                                    <span>
                                        @money(object_get($scbaaParticular->scbaaAmount, 'amount', 0), 'PHP')
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- @if (method_exists($employees, 'links'))
                    <div class="flex  flex-start">
                        {{ $employees->links() }}
                    </div>
                    @endif --}}
            </div>
        </div>
    </div>
</div>

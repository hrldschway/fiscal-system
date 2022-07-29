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

    <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-3 mt-5">
        <div class="col-span-12 overflow-x-auto">
            <div class="flex justify-end mx-2">
                @livewire('scbaa.scbaa-supplemental-form', key('scbaa-supplemental-form-create'))
                @livewire('scbaa.scbaa-import-saaob', key('scbaa-import-saaob'))
            </div>
        </div>

        <div class="col-span-12 overflow-x-auto">
            <table class="table border-collapse border-2 bg-white">
                <thead>
                    <tr>
                        <th class="border-b-2 border-r-2 text-center" style="width: 30%">
                            Particulars
                        </th>

                        <th class="border-b-2 border-r-2 text-center">
                            Annual Budget
                        </th>

                        @foreach ($scbaaSupplementalIds as $scbaaSupplementalId)
                            <th class="border-b-2 border-r-2 text-center" colspan="2" style="width: 16%">
                                @livewire('scbaa.scbaa-supplemental-form', ['scbaaSupplementalId' => $scbaaSupplementalId], key('scbaa-supplemental-form-' . $scbaaSupplementalId))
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
                        <th class="border-b border-r-2 text-center">
                            Difference Final Budget and Actual
                        </th>
                        <th class="border-b text-center" style="width: 5%">
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scbaaParticulars as $scbaaParticular)
                        @livewire('scbaa.scbaa-edit-form', ['scbaaParticularId' => $scbaaParticular->id], key('scbaa-particular-' . $scbaaParticular->id))
                        @if ($scbaaParticular->id == $parentScbaaParticularId)
                            @livewire('scbaa.scbaa-form', ['parentScbaaParticularId' => $parentScbaaParticularId], key('scbaa-particular-add-child-form-' . $parentScbaaParticularId))
                        @endif
                    @endforeach
                    @livewire('scbaa.scbaa-form', ['parentScbaaParticularId' => null], key('scbaa-particular-form'))
                </tbody>
            </table>

            @if (method_exists($scbaaParticulars, 'links'))
                <div class="grid justify-items-stretch">
                    {{ $scbaaParticulars->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<div>
    @if ($scbaaRoot)
        <div class="w-full flex d-block justify-center mt-4 text-3xl font-bold">
            {{ $scbaaRoot->name }}
        </div>

        <div class="w-full flex justify-end mt-3" style="width: 100%">
            <a href="{{ route('reports.print.scbaa', $scbaaRoot->id) }}" target="_blank"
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

        <div wire:ignore class="flex justify-end items-center w-full mr-2 mt-3">
            <select wire:model="scbaaRootId" id="scbaa-root-id" name="scbaa_root_id"
                class="input rounded-l-md w-full box border">
            </select>

            <button wire:click="$emit('openModal', 'scbaa.scbaa-root-form')" title="Add Scbaa Root"
                class="tooltip button bg-theme-1 text-white w-13 border col-span-4 flex justify-end items-center ml-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    icon-name="plus-circle" data-lucide="plus-circle" class="lucide lucide-plus-circle mx-auto mr-1">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                Add Scbaa Root
            </button>
        </div>

        <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-3 mt-3">
            <div class="col-span-12 overflow-x-auto">
                <div class="flex justify-end">
                    @livewire('scbaa.scbaa-supplemental-form', ['scbaaRootId' => $scbaaRootId], key('scbaa-supplemental-form-create'))
                    @livewire('scbaa.scbaa-import-saaob', key('scbaa-root-' . $scbaaRootId . '-import-saaob'))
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
                        @livewire('scbaa.scbaa-root-edit-form', ['scbaaRootId' => $scbaaRoot->id], key('scbaa-root-particular-' . $scbaaRoot->id))

                        @foreach ($subScbaaRoots as $subScbaaRoot)
                            @livewire('scbaa.scbaa-root-edit-form', ['scbaaRootId' => $subScbaaRoot->id, 'isSubScbaaRoot' => true], key('scbaa-root-particular-' . $subScbaaRoot->id))
                        @endforeach

                        @if ($addScbaaRootChildParticular)
                            @livewire('scbaa.scbaa-form', ['scbaaRootId' => $scbaaRootId], key('scbaa-particular-add-child-form-' . $scbaaRootId))
                        @endif

                        @foreach ($scbaaParticulars as $scbaaParticular)
                            @livewire('scbaa.scbaa-edit-form', ['scbaaParticularId' => $scbaaParticular->id], key('scbaa-particular-' . $scbaaParticular->id))
                            @if ($scbaaParticular->id == $parentScbaaParticularId)
                                @livewire('scbaa.scbaa-form', ['scbaaRootId' => $scbaaRootId, 'parentScbaaParticularId' => $parentScbaaParticularId], key('scbaa-particular-add-child-form-' . $parentScbaaParticularId))
                            @endif
                        @endforeach
                    </tbody>
                </table>

                @if (method_exists($scbaaParticulars, 'links'))
                    <div class="grid justify-items-stretch">
                        {{ $scbaaParticulars->links() }}
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="col-span-12 mt-6 z-1">
            <div class="bg-white rounded-md overflow-x-auto pb-3" style="border: 12px solid white">
                <section class="hero container max-w-screen-lg mx-auto pb-10 pt-10">
                    <img class="mx-auto w-1/6" src="{{ asset('dist/images/document.png') }}" alt="Document logo.">
                </section>

                <div class="text-center w-full mr-2 mt-3">
                    <span class="flow-root text-3xl font-normal leading-normal">
                        No SCBAA Root For Year {{ getSelectedYear() }}
                    </span>

                    <button wire:click="$emit('openModal', 'scbaa.scbaa-root-form')" title="Add Scbaa Root"
                        class="tooltip button bg-theme-1 text-white inline-flex mt-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" icon-name="plus-circle" data-lucide="plus-circle"
                            class="lucide lucide-plus-circle mx-auto mr-1">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="16"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                        Add Scbaa Root
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderScbaaParticularsSelect();
            renderImportSaaobScbaaRootSelect();

            window.addEventListener('new-sub-scbaa-focus-input', event => {
                $('#sub-scbaa-' + event.detail.newSubScbaaKey).focus();
            });

            window.addEventListener('rerender-scbaa-roots-select', event => {
                renderScbaaParticularsSelect();
            });

            window.addEventListener('render-import-saaob-scbaa-root-select', event => {
                renderImportSaaobScbaaRootSelect();
            });
        });

        function renderScbaaParticularsSelect() {
            $('#scbaa-root-id').html('').select2({
                placeholder: 'Select the scbaa root particular.',
                width: "200px",
                ajax: {
                    url: "{{ route('scbaa.rootParticulars') }}",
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

            $('#scbaa-root-id').on('change', function(e) {
                @this.set('scbaaRootId', e.target.value);
            });

            var $newOption = $("<option selected='selected'></option>")
                .val(@this.scbaaRootId)
                .text(@this.scbaaRootText);
            $('#scbaa-root-id').append($newOption).trigger('change');
        }

        function renderImportSaaobScbaaRootSelect() {
            $('#import-saaob-root-scbaa-particular-id').html('').select2({
                placeholder: 'Select the scbaa particular.',
                width: "200px",
                ajax: {
                    url: "{{ route('scbaa.rootParticulars') }}",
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

            $('#import-saaob-root-scbaa-particular-id').on('change', function(e) {
                @this.updateScbaaRootImportId(e.target.value);
            });
        }
    </script>
@endpush

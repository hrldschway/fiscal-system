<div>
    @if ($showImportSaaobForm)
        <div class="flex justify-end items-center w-full ml-2">
            <div wire:ignore>
                <select wire:model="selectedScbaaParticularId" id="import-saaob-root-scbaa-particular-id"
                    class="input rounded-l-md w-full box border" name="scbaa_particular_id">
                </select>
            </div>

            <button wire:click="import" type="submit" class="button bg-theme-1 text-white border tooltip"
                title="Import SAAOB" wire:target="import" wire:loading.attr="disabled">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    icon-name="save" data-lucide="save" class="lucide lucide-save block mx-auto">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                    </path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
            </button>

            <button wire:click="cancel" type="submit" class="button bg-theme-1 text-white border tooltip"
                title="Cancel Import SAAOB" wire:target="cancel" wire:loading.attr="disabled">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    icon-name="x-circle" data-lucide="x-circle" class="lucide lucide-x-circle block mx-auto">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </button>
        </div>
    @else
        <a wire:click="showImportForm" title="Import SAAOB"
            class="tooltip button bg-theme-1 text-white border flex justify-end items-center ml-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                icon-name="plus-circle" data-lucide="plus-circle" class="lucide lucide-plus-circle block mx-auto mr-2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="16"></line>
                <line x1="8" y1="12" x2="16" y2="12"></line>
            </svg>
            Import SAAOB
        </a>
    @endif
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderImportSaaobScbaaRootSelect();

            window.addEventListener('render-import-saaob-scbaa-root-select', event => {
                renderImportSaaobScbaaRootSelect();
            })
        });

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
                @this.set('rootScbaaParticularId', e.target.value);
            });
        }
    </script>
@endpush

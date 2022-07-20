<div>
    @if ($editMode)
        @if (!$scbaaSupplemental)
            <div class="flex justify-between">
                <input wire:model="name" type="text" name="name"
                    class="input w-full border @error('year') is-invalid @enderror" placeholder="Enter supplemental name."
                    required autofocus>

                <button wire:click="save" type="submit"
                    class="button bg-theme-1 text-white w-13 border col-span-4 tooltip ml-2"
                    title="Save Supplemental Budget" wire:target="save" wire:loading.attr="disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="save" data-lucide="save"
                        class="lucide lucide-save block mx-auto">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                        </path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                </button>

                <button wire:click="confirmDeleteSupplemental" type="submit" title="Delete Supplemental Budget"
                    class="button bg-theme-6 text-white w-13 border col-span-4 tooltip" wire:target="save"
                    wire:loading.attr="disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="trash-2" data-lucide="trash-2"
                        class="lucide lucide-trash-2 block mx-auto">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                        <line x1="10" y1="11" x2="10" y2="17"></line>
                        <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                </button>

                <button wire:click="cancel" type="submit"
                    class="button bg-theme-1 text-white w-13 border col-span-4 tooltip"
                    title="Close Supplemental Budget Form" wire:target="cancel" wire:loading.attr="disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="x-circle" data-lucide="x-circle"
                        class="lucide lucide-x-circle block mx-auto">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </button>
            </div>
            @error('name')
                <span class="mt-2 text-theme-6">
                    {{ $message }}
                </span>
            @enderror
        @endif

        @if ($scbaaSupplemental)
            <input wire:model="name" type="text" name="name"
                class="input w-full border @error('year') is-invalid @enderror" placeholder="Enter supplemental name."
                required autofocus>
            @error('name')
                <span class="mt-2 text-theme-6">
                    {{ $message }}
                </span>
            @enderror
            <div class="flex justify-end mt-2">
                <button wire:click="save" type="submit"
                    class="button bg-theme-1 text-white w-13 border col-span-4 tooltip ml-2"
                    title="Save Supplemental Budget" wire:target="save" wire:loading.attr="disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="save" data-lucide="save"
                        class="lucide lucide-save block mx-auto">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                        </path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                </button>

                <button wire:click="confirmDeleteSupplemental" type="submit" title="Delete Supplemental Budget"
                    class="button bg-theme-6 text-white w-13 border col-span-4 tooltip" wire:target="save"
                    wire:loading.attr="disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="trash-2" data-lucide="trash-2"
                        class="lucide lucide-trash-2 block mx-auto">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                        <line x1="10" y1="11" x2="10" y2="17"></line>
                        <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                </button>

                <button wire:click="cancel" type="submit"
                    class="button bg-theme-1 text-white w-13 border col-span-4 tooltip"
                    title="Close Supplemental Budget Form" wire:target="cancel" wire:loading.attr="disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="x-circle" data-lucide="x-circle"
                        class="lucide lucide-x-circle block mx-auto">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </button>
            </div>
        @endif
    @else
        @if ($scbaaSupplemental)
            <div class="flex justify-center items-center">
                {{ object_get($scbaaSupplemental, 'name') }}
                <button wire:click="editSupplemental" wire:target="cancel" wire:loading.attr="disabled"
                    type="submit" title="Save Supplemental Budget"
                    class="button bg-theme-1 text-white w-13 border col-span-4 tooltip ml-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="edit" data-lucide="edit"
                        class="lucide lucide-edit block mx-auto">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </button>
            </div>
        @else
            <a wire:click="editSupplemental" title="Add Supplemental Budget"
                class="tooltip button bg-theme-1 text-white w-13 border col-span-4 flex justify-end items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" icon-name="plus-circle" data-lucide="plus-circle"
                    class="lucide lucide-plus-circle block mx-auto mr-2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                Add Supplemental Budget
            </a>
        @endif
    @endif
</div>

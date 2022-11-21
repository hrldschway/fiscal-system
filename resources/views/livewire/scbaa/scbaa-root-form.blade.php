<div class="w-full">
    <form method="POST" wire:submit.prevent="save">
        @csrf
        <div class="intro-y col-span-12">
            <div class="intro-y box p-5">
                <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">
                    Create Scbaa Root
                </h2>

                <div class="mt-3">
                    <label class="text-small text-gray-800">
                        Name
                    </label>
                    <input wire:model="name" id="name" type="text" name="name"
                        class="input w-full border mt-1 @error('name') is-invalid @enderror" placeholder="Enter name">

                    @error('name')
                        <span class="mr-2 mt-2 text-theme-6">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="text-base font-bold text-gray-800">
                        Sub Scbaas
                    </label>

                    @foreach ($subScbaas as $key => $value)
                        <div class="w-full flex">
                            <input wire:model="subScbaas.{{ $key }}" id="sub-scbaa-{{ $key }}"
                                type="text" name="sub-scbaa-{{ $key }}"
                                class="input border mt-1 w-full mr-1 @error('subScbaas.{{ $key }}') is-invalid @enderror"
                                placeholder="Enter sub scbaa name">

                            <a wire:click="deleteSubScbaa({{ $key }})" title="Remove Sub Scbaa"
                                class="mt-1 button bg-theme-6 text-white tooltip">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" icon-name="trash-2"
                                    data-lucide="trash-2" class="lucide lucide-trash-2 block mx-auto">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2">
                                    </path>
                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                </svg>
                            </a>
                        </div>

                        @error('subScbaas.' . $key)
                            <span class="mr-2 mt-2 text-theme-6">
                                {{ $message }}
                            </span>
                        @enderror
                    @endforeach

                    <div class="w-full text-center mt-2">
                        <a wire:click="addSubScbaaRoot" title="Add Sub Scbaa Root"
                            class="tooltip button bg-theme-1 text-white inline-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" icon-name="plus-circle" data-lucide="plus-circle"
                                class="lucide lucide-plus-circle block mx-auto mr-2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                <line x1="8" y1="12" x2="16" y2="12"></line>
                            </svg>
                            Add Sub Scbaa Root
                        </a>
                    </div>
                </div>

                <div class="text-right mt-5">
                    <button wire:loading.attr="disabled" type="submit"
                        class="button w-24 bg-theme-1 text-white btn-save">
                        Save
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

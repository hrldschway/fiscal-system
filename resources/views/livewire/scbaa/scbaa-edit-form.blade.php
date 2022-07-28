@if ($scbaaParticular)
    <tr class="intro-x h-auto">
        @if ($isUpdate)
            @if ($scbaaParticular->depth)
                <td class="border-b-2 border-r-2">
                    <input wire:model="name" type="text" name="name" placeholder="Enter original particular"
                        class="input w-full border @error('name') is-invalid @enderror" required autofocus>
                    @error('name')
                        <span class="mr-2 mt-2 text-theme-6">
                            {{ $message }}
                        </span>
                    @enderror
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    <input wire:model="original" type="text" name="original"
                        class="input w-full border text-right @error('original') is-invalid @enderror"
                        placeholder="Enter original amount" required autofocus>
                    @error('original')
                        <span class="mr-2 mt-2 text-theme-6">
                            {{ $message }}
                        </span>
                    @enderror
                </td>

                @foreach ($supplementalBudgets as $key => $supplementalBudget)
                    <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important; width: 8%">
                        <input
                            wire:model.lazy="supplementalBudgets.{{ $key }}.{{ App\Enums\ScbaaSupplementalAmountType::DEDUCT }}"
                            type="text" class="input w-full border text-right @error('amount') is-invalid @enderror"
                            name="amount" placeholder="Enter supplemental amount" required>
                    </td>

                    <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important; width: 8%">
                        <input
                            wire:model.lazy="supplementalBudgets.{{ $key }}.{{ App\Enums\ScbaaSupplementalAmountType::ADD }}"
                            type="text" class="input w-full border text-right @error('amount') is-invalid @enderror"
                            name="amount" placeholder="Enter supplemental amount" required>
                    </td>
                @endforeach

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if ($final)
                        @money($final, 'PHP')
                    @endif
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if ($originalFinalDifference)
                        @money($originalFinalDifference, 'PHP')
                    @endif
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    <input wire:model="actualAmount" type="text" name="actualAmount"
                        class="input w-full border text-right @error('actualAmount') is-invalid @enderror"
                        placeholder="Enter actual amount" required autofocus>
                    @error('actualAmount')
                        <span class="mr-2 mt-2 text-theme-6">
                            {{ $message }}
                        </span>
                    @enderror
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if ($finalActualAmountDifference)
                        @money($finalActualAmountDifference, 'PHP')
                    @endif
                </td>

                <td class="border-b-2 border-r-2">
                    <div class="flex justify-evenly">
                        <button wire:click="save" wire:loading.attr="disabled" wire:target="save" type="submit"
                            class="button bg-theme-1 text-white w-13 border tooltip mr-2" title="Update Particular">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" icon-name="save" data-lucide="save"
                                class="lucide lucide-save block mx-auto">
                                <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                                </path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>
                        </button>

                        <button wire:click="confirmDeleteParticular" type="submit" title="Delete Particular"
                            class="button bg-theme-6 text-white w-13 border tooltip mr-2"
                            wire:target="confirmDeleteParticular" wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" icon-name="trash-2" data-lucide="trash-2"
                                class="lucide lucide-trash-2 block mx-auto">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2">
                                </path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </button>

                        <button wire:click="cancel" type="submit"
                            class="button bg-theme-1 text-white w-13 border tooltip" title="Cancel Editing Particular"
                            wire:target="cancel" wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="x-circle"
                                data-lucide="x-circle" class="lucide lucide-x-circle block mx-auto">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                        </button>
                    </div>
                </td>
            @else
                <td class="border-b-2" colspan="@php echo (count($supplementalBudgets) * 2) + 6 @endphp">
                    <input wire:model="name" type="text" name="name" placeholder="Enter original particular"
                        class="input w-full border @error('name') is-invalid @enderror" required autofocus>
                    @error('name')
                        <span class="mr-2 mt-2 text-theme-6">
                            {{ $message }}
                        </span>
                    @enderror
                </td>

                <td class="border-b-2 border-r-2">
                    <div class="flex justify-evenly">
                        <button wire:click="save" wire:loading.attr="disabled" wire:target="save" type="submit"
                            class="button bg-theme-1 text-white w-13 border tooltip mr-2" title="Update Particular">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="save" data-lucide="save"
                                class="lucide lucide-save block mx-auto">
                                <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                                </path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>
                        </button>

                        <button wire:click="confirmDeleteParticular" type="submit" title="Delete Particular"
                            class="button bg-theme-6 text-white w-13 border tooltip mr-2"
                            wire:target="confirmDeleteParticular" wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="trash-2"
                                data-lucide="trash-2" class="lucide lucide-trash-2 block mx-auto">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2">
                                </path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </button>

                        <button wire:click="cancel" type="submit"
                            class="button bg-theme-1 text-white w-13 border tooltip" title="Cancel Editing Particular"
                            wire:target="cancel" wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="x-circle"
                                data-lucide="x-circle" class="lucide lucide-x-circle block mx-auto">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                        </button>
                    </div>
                </td>
            @endif
        @else
            @if ($scbaaParticular->depth)
                <td class="border-b-2 border-r-2">
                    <div class="flex justify-between">
                        <span class="flex items-center"
                            style="@php echo 'margin-left: ' . ($scbaaParticular->depth * 20) . 'px' @endphp">
                            {{ $scbaaParticular->name }}
                        </span>
                    </div>
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if (object_get($scbaaParticular->scbaaAmount, 'original', 0) != 0)
                        @money($scbaaParticular->scbaaAmount->original, 'PHP')
                    @endif
                </td>

                @foreach ($supplementalBudgets as $key => $supplementalBudget)
                    <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important; width: 8%">
                        @if ($supplementalBudget[App\Enums\ScbaaSupplementalAmountType::DEDUCT] != 0)
                            @money($supplementalBudget[App\Enums\ScbaaSupplementalAmountType::DEDUCT], 'PHP')
                        @endif
                    </td>

                    <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important; width: 8%">
                        @if ($supplementalBudget[App\Enums\ScbaaSupplementalAmountType::ADD] != 0)
                            @money($supplementalBudget[App\Enums\ScbaaSupplementalAmountType::ADD], 'PHP')
                        @endif
                    </td>
                @endforeach

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if (object_get($scbaaParticular->scbaaAmount, 'final', 0) != 0)
                        @money($scbaaParticular->scbaaAmount->final, 'PHP')
                    @endif
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if (object_get($scbaaParticular->scbaaAmount, 'original_final_difference', 0) != 0)
                        @money($scbaaParticular->scbaaAmount->original_final_difference, 'PHP')
                    @endif
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if (object_get($scbaaParticular->scbaaAmount, 'actual_amount', 0) != 0)
                        @money($scbaaParticular->scbaaAmount->actual_amount, 'PHP')
                    @endif
                </td>

                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @if (object_get($scbaaParticular->scbaaAmount, 'final_actual_amount_difference', 0) != 0)
                        @money($scbaaParticular->scbaaAmount->final_actual_amount_difference, 'PHP')
                    @endif
                </td>

                <td class="border-b-2 border-r-2">
                    <div class="flex justify-evenly">
                        <button wire:click="addChildParticular" type="submit" title="Add Child Particular"
                            class="button bg-theme-1 text-white tooltip mr-2" wire:target="addChildParticular"
                            wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="plus-circle"
                                data-lucide="plus-circle" class="lucide lucide-plus-circle block mx-auto">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                <line x1="8" y1="12" x2="16" y2="12"></line>
                            </svg>
                        </button>

                        <button wire:click="editParticular" type="submit" title="Edit Particular"
                            class="button bg-theme-1 text-white tooltip mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="edit" data-lucide="edit"
                                class="lucide lucide-edit block mx-auto">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </button>

                        <button wire:click="confirmDeleteParticular" type="submit" title="Delete Particular"
                            class="button bg-theme-6 text-white border tooltip" wire:target="confirmDeleteParticular"
                            wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="trash-2"
                                data-lucide="trash-2" class="lucide lucide-trash-2 block mx-auto">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2">
                                </path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </button>
                    </div>
                </td>
            @else
                <td class="border-b-2" colspan="@php echo (count($supplementalBudgets) * 2) + 6 @endphp">
                    <div class="flex justify-between">
                        <span class="flex items-center font-bold">
                            {{ $scbaaParticular->name }}
                        </span>
                    </div>
                </td>

                <td class="border-b-2 border-r-2">
                    <div class="flex justify-evenly">
                        <button wire:click="addChildParticular" type="submit" title="Add Child Particular"
                            class="button bg-theme-1 text-white tooltip mr-2" wire:target="addChildParticular"
                            wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="plus-circle"
                                data-lucide="plus-circle" class="lucide lucide-plus-circle block mx-auto">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                <line x1="8" y1="12" x2="16" y2="12"></line>
                            </svg>
                        </button>

                        <button wire:click="editParticular" type="submit" title="Edit Particular"
                            class="button bg-theme-1 text-white tooltip mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="edit" data-lucide="edit"
                                class="lucide lucide-edit block mx-auto">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </button>

                        <button wire:click="confirmDeleteParticular" type="submit" title="Delete Particular"
                            class="button bg-theme-6 text-white w-13 border tooltip"
                            wire:target="confirmDeleteParticular" wire:loading.attr="disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" icon-name="trash-2"
                                data-lucide="trash-2" class="lucide lucide-trash-2 block mx-auto">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2">
                                </path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </button>
                    </div>
                </td>
            @endif
        @endif
    </tr>
@endif

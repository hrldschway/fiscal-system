<tr class="intro-x h-auto">
    <td class="border-b-2 @if ($parentScbaaParticularId) border-r-2 @endif"
        @if (!$parentScbaaParticularId) colspan="@php echo (count($supplementalBudgets) * 2) + 6 @endphp" @endif>
        <input wire:model="name" type="text" name="name" placeholder="Enter particular name."
            class="input w-full border @error('name') is-invalid @enderror" required autofocus>
        @error('name')
            <span class="mr-2 mt-2 text-theme-6">
                {{ $message }}
            </span>
        @enderror
    </td>

    @if ($parentScbaaParticularId)
        <td class="border-b-2 border-r-2" style="padding: 5px !important">
            <input wire:model="original" type="text" name="original"
                class="input w-full border text-right @error('original') is-invalid @enderror"
                placeholder="Enter original amount" required>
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
                placeholder="Enter actual amount" required>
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
    @endif

    <td class="border-b-2 border-r-2">
        <div class="flex justify-end">
            <button wire:click="save" type="submit" title="Create Particular"
                class="flex items-center button bg-theme-1 text-white tooltip @if ($parentScbaaParticularId) mr-1 @endif">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    icon-name="save" data-lucide="save" class="lucide lucide-save block mx-auto">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                    </path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
            </button>

            @if ($parentScbaaParticularId)
                <button wire:click="cancel" type="submit" class="button bg-theme-1 text-white w-13 border tooltip ml-1"
                    title="Cancel Creating Particular" wire:target="cancel" wire:loading.attr="disabled">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" icon-name="x-circle" data-lucide="x-circle"
                        class="lucide lucide-x-circle block mx-auto">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </button>
            @endif
        </div>
    </td>
</tr>

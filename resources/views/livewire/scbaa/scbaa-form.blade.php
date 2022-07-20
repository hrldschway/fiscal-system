<tr class="intro-x h-auto">
    <td class="border-b-2 border-r-2" style="padding: 5px !important">
        <input wire:model="name" type="text" name="name" placeholder="Enter particular name."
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
            placeholder="Enter original amount" required>
        @error('original')
            <span class="mr-2 mt-2 text-theme-6">
                {{ $message }}
            </span>
        @enderror
    </td>

    @foreach ($scbaaSupplementals as $scbaaSupplemental)
        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            <input type="text" class="input w-full border text-right @error('amount') is-invalid @enderror"
                name="amount" placeholder="Enter supplemental amount" required>
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            <input type="text" class="input w-full border text-right @error('amount') is-invalid @enderror"
                name="amount" placeholder="Enter supplemental amount" required>
        </td>
    @endforeach

    <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
        <input wire:model="final" type="text" name="final"
            class="input w-full border text-right @error('amount') is-invalid @enderror"
            placeholder="Enter final amount" required>
        @error('final')
            <span class="mr-2 mt-2 text-theme-6">
                {{ $message }}
            </span>
        @enderror
    </td>

    <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
        @money($originalFinalDifference ?? 0, 'PHP')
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
        @money($finalActualAmountDifference ?? 0, 'PHP')
    </td>

    <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
        <button wire:click="save" type="submit" class="tooltip button bg-theme-1 text-white w-13 border col-span-4"
            title="Create Particular">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="save"
                data-lucide="save" class="lucide lucide-save block mx-auto">
                <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                </path>
                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                <polyline points="7 3 7 8 15 8"></polyline>
            </svg>
        </button>
    </td>
</tr>

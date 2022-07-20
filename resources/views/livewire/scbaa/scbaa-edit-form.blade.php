<tr class="intro-x h-auto">
    @if ($isUpdate)
        <td class="border-b-2 border-r-2 text-left font-bold" style="padding: 5px !important">
            <input wire:model="name" type="text" name="name"
                class="input w-full border text-right @error('name') is-invalid @enderror"
                placeholder="Enter original particular" required autofocus>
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

        @foreach ($scbaaSupplementals as $scbaaSupplemental)
            @php
                $scbaaSupplementalAmounts = App\Http\Livewire\Scbaa\ScbaaEditForm::getScbaaSupplementalAmounts($scbaaParticular->id, $scbaaSupplemental->id);
            @endphp

            @foreach ($scbaaSupplementalAmounts as $scbaaSupplementalAmount)
                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    <input type="text" name="amount"
                        class="input w-full border text-right @error('amount') is-invalid @enderror"
                        placeholder="Enter supplemental amount" required autofocus>
                    @error('final')
                        <span class="mr-2 mt-2 text-theme-6">
                            {{ $message }}
                        </span>
                    @enderror
                </td>
            @endforeach
        @endforeach

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            <input wire:model="final" type="text" name="final"
                class="input w-full border text-right @error('final') is-invalid @enderror"
                placeholder="Enter final amount" required autofocus>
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
                placeholder="Enter actual amount" required autofocus>
            @error('actualAmount')
                <span class="mr-2 mt-2 text-theme-6">
                    {{ $message }}
                </span>
            @enderror
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            <span>
                @money($finalActualAmountDifference ?? 0, 'PHP')
            </span>
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            <button wire:click="save" wire:loading.attr="disabled" wire:target="save" type="submit"
                class="button bg-theme-1 text-white w-13 border col-span-4 tooltip" title="Update Particular">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    icon-name="save" data-lucide="save" class="lucide lucide-save block mx-auto">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z">
                    </path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
            </button>
        </td>
    @else
        <td class="border-b-2 border-r-2 text-left font-bold">
            {{ $scbaaParticular->name }}
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            @money(object_get($scbaaParticular->scbaaAmount, 'original', 0), 'PHP')
        </td>

        @foreach ($scbaaSupplementals as $scbaaSupplemental)
            @php
                $scbaaSupplementalAmounts = App\Http\Livewire\Scbaa\ScbaaEditForm::getScbaaSupplementalAmounts($scbaaParticular->id, $scbaaSupplemental->id);
            @endphp

            @foreach ($scbaaSupplementalAmounts as $scbaaSupplementalAmount)
                <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
                    @money($scbaaSupplementalAmount->amount ?? 0, 'PHP')
                </td>
            @endforeach
        @endforeach

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            @money($scbaaParticular->scbaaAmount->final ?? 0, 'PHP')
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            @money(object_get($scbaaParticular->scbaaAmount, 'original_final_difference', 0), 'PHP')
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            @money(object_get($scbaaParticular->scbaaAmount, 'actual_amount', 0), 'PHP')
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            @money(object_get($scbaaParticular->scbaaAmount, 'final_actual_amount_difference', 0), 'PHP')
        </td>

        <td class="border-b-2 border-r-2 text-right" style="padding: 5px !important">
            <button wire:click="editParticular" type="submit"
                class="button bg-theme-1 text-white w-13 border col-span-4 tooltip" title="Edit Particular">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    icon-name="edit" data-lucide="edit" class="lucide lucide-edit block mx-auto">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </button>
        </td>
    @endif
</tr>

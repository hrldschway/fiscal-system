<div class="inbox__item inbox__item--active inline-block sm:block text-gray-700" >
    <div class="flex px-5 py-2">
        <div class="flex-none flex items-center">
            <input type="checkbox" id="selectAll" class="input flex-none border border-gray-500" wire:model="selectAll"/>
            <label class="ml-3" for="selectAll">Select All</label>
        </div>
    </div>

    @foreach ($checklists as $checklist)
        <div class="flex px-5 py-2">
            <div class="flex-none flex items-center">
                <input type="checkbox" wire:model="completedChecklists" id="checklists.{{ $checklist->id }}" class="input flex-none border border-gray-500" value="{{ $checklist->id }}"
                @if($checklist->cards()->where('card_id', $card->id)->exists()) checked @endif/>

                <label for="checklists.{{ $checklist->id }}" class="ml-3">
                    {{ $checklist->name }}
                </label>
            </div>
        </div>
    @endforeach
</div>

<button wire:click.prevent="attachChecklists" onclick="confirm('Mark as completed?') || event.stopImmediatePropagation()" class="button w-24 bg-theme-1 text-white mt-3">Save</button>

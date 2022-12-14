<div class="inbox__item inbox__item--active inline-block sm:block text-gray-800">
    @if ($hasPreviousChecklists && !$isPublic)
        @foreach ($previousChecklists as $checklist)
            <div class="flex px-5 py-2">
                <div class="flex-none flex items-center">
                    <input type="checkbox" id="checklists.{{ $checklist->id }}"
                        class="input flex-none border border-gray-500" checked disabled />
                    <label for="checklists.{{ $checklist->id }}" class="ml-3">
                        {{ $checklist->checklist->code . ' | ' . $checklist->checklist->description }}
                    </label>
                </div>
            </div>
        @endforeach
    @endif
    <hr>
    @foreach ($this->card->cardItems as $cardItem)
        <label><b>{{ $cardItem->chartOfAccount->name }}</b></label>
        @foreach ($checklists->where('chart_of_account_id', $cardItem->chart_of_account_id) as $checklist)
            <div class="flex px-5 py-2">
                <div class="flex-none flex items-center">
                    @if ($isReviewer && !$isPublic)
                        <input type="checkbox" wire:model="completedChecklists.{{ $checklist->checklist_id }}"
                            id="checklists.{{ $checklist->checklist_id }}"
                            class="input flex-none border border-gray-500" value="{{ $checklist->checklist_id }}" />
                    @else
                        <input type="checkbox" wire:model="completedChecklists.{{ $checklist->checklist_id }}"
                            id="checklists.{{ $checklist->checklist_id }}"
                            class="input flex-none border border-gray-500" disabled />
                    @endif

                    <label for="checklists.{{ $checklist->checklist_id }}" class="ml-3">
                        {{ $checklist->checklist->code . ' | ' . $checklist->checklist->description }}
                    </label>
                </div>
            </div>
        @endforeach
    @endforeach

</div>

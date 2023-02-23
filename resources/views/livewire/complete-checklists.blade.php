<div class="inbox__item inbox__item--active inline-block sm:block text-gray-800">
    @if ($previousChecklists->isNotEmpty() && !$isPublic)
        <label>
            <strong>
                Previous Checklists
            </strong>
        </label>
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
    @foreach ($chartOfAccountWithChecklists as $chartOfAccount => $checklists)
        <label>
            <strong>
                {{ $chartOfAccount }}
            </strong>
        </label>

        @foreach ($checklists as $checklist)
            <div class="flex px-5 py-2">
                <div class="flex-none flex items-center">
                    <input type="checkbox" class="input flex-none border border-gray-500"
                        id="checklists.{{ $checklist->id }}"
                        wire:click="updateChecklistCompletion({{ $checklist->checklist_id }}, {{ $checklist->chart_of_account_id }})"
                        @if ($checklist->is_checked) checked @endif
                        @if (!$isReviewer) disabled @endif />

                    <label for="checklists.{{ $checklist->id }}" class="ml-3">
                        {{ $checklist->code . ' | ' . $checklist->description }}
                    </label>
                </div>
            </div>
        @endforeach
    @endforeach
</div>

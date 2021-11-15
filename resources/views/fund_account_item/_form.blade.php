<div class="mt-3">
    <label for="fund_account_id" class="text-small text-gray-700">Fund Account</label><br>
    <label for="fund_account_id" class="text-small ml-3">
        {{ $fundAccount->code . ' | ' . $fundAccount->name }}
    </label>

    <input type="hidden" name="fund_account_id" value="{{ $fundAccount->id }}">
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Responsibility Center</label>

    <div class="mt-1">
        <select data-placeholder="Select Responsibility Center"
            value="{{ old('responsibility_center_id', $fundAccountItem->responsibility_center_id ?? null) }}" 
            id="responsibility_center_id" name="responsibility_center_id" class="tail-select w-full" required>
            <option value="">Select Responsibility Center</option>
            @foreach ($responsibilityCenters as $responsibilityCenter)
                <option value="{{ $responsibilityCenter->id }}" 
                    {{ (isset($fundAccountItem) && $fundAccountItem->responsibility_center_id == $responsibilityCenter->id 
                    ? 'selected' : null) }}>
                    {{ $responsibilityCenter->code . ' | ' . $responsibilityCenter->title }}
                </option>
            @endforeach
        </select>
    </div>

    @error('responsibility_center_id')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Function Program Project</label>

    <div class="mt-1">
        <select data-placeholder="Select Function Program Project"
            value="{{ old('function_program_project_id', $fundAccountItem->function_program_project_id ?? null) }}" 
            id="function_program_project_id" name="function_program_project_id" class="tail-select w-full" required>
            <option value="">Select Function Program Project</option>
            @foreach ($functionProgramProjects as $functionProgramProject)
                <option value="{{ $functionProgramProject->id }}" 
                    {{ (isset($fundAccountItem) && $fundAccountItem->function_program_project_id == $functionProgramProject->id 
                    ? 'selected' : null) }}>
                    {{ $functionProgramProject->code . ' | ' . $functionProgramProject->name }}
                </option>
            @endforeach
        </select>
    </div>

    @error('function_program_project_id')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>
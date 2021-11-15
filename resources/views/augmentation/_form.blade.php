<!-- BEGIN: Form Layout -->

<div class="mt-3">
    <label class="text-small text-gray-700">Responsibility Center</label>
    <div class="mt-1">
        <select data-placeholder="Select grade" id="responsibility_center_id" name="responsibility_center_id"
         class="tail-select w-full @error('responsibility_center_id') is-invalid @enderror" value="{{ old('responsibility_center_id', $augmentation ?? null) }}">
            @foreach ($responsibilityCenters as $responsibilityCenter)
                <option value="{{ $responsibilityCenter->id }}" 
                    {{ (isset($augmentation) && $augmentation->responsibility_center_id == $responsibilityCenter->id ? 'selected' : null) }}>
                    {{ $responsibilityCenter->code }} - {{ ucwords($responsibilityCenter->title) }}
                </option>
            @endforeach
        </select>
    </div>
    @error('responsibility_center_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Function Program Project</label>
    <div class="mt-1">
        <select data-placeholder="Select grade" id="function_program_project_id" name="function_program_project_id"
         class="tail-select w-full @error('function_program_project_id') is-invalid @enderror" value="{{ old('function_program_project_id', $augmentation ?? null) }}">
            @foreach ($functionProgramProjects as $functionProgramProject)
                <option value="{{ $functionProgramProject->id }}" 
                    {{ (isset($augmentation) && $augmentation->function_program_project_id == $functionProgramProject->id ? 'selected' : null) }}>
                    {{ $functionProgramProject->code }} - {{ ucwords($functionProgramProject->name) }}
                </option>
            @endforeach
        </select>
    </div>
    @error('function_program_project_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Chart of Account</label>
    <div class="mt-1">
        <select data-placeholder="Select grade" id="chart_of_account_id" name="chart_of_account_id"
         class="tail-select w-full @error('chart_of_account_id') is-invalid @enderror" value="{{ old('chart_of_account_id', $augmentation ?? null) }}">
            @foreach ($chartOfAccounts as $chartOfAccount)
                <option value="{{ $chartOfAccount->id }}" 
                    {{ (isset($augmentation) && $augmentation->chart_of_account_id == $chartOfAccount->id ? 'selected' : null) }}>
                    {{ $chartOfAccount->code }} - {{ ucwords($chartOfAccount->name) }}
                </option>
            @endforeach
        </select>
    </div>
    @error('chart_of_account_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Particulars</label>
    <input id="particulars" type="text" class="input w-full border mt-1 @error('particulars') is-invalid @enderror" name="particulars" value="{{ old('particulars', $augmentation->particulars ?? null) }}" required autofocus>
    @error('particulars')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Date Entry</label>
    <input id="date_entry" type="date" class="input w-full border mt-1 @error('date_entry') is-invalid @enderror" name="date_entry" value="{{ old('date_entry', $augmentation->date_entry ?? null) }}" required autofocus>
    @error('date_entry')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Reference Number</label>
    <input id="reference_number" type="text" class="input w-full border mt-1 @error('reference_number') is-invalid @enderror" name="reference_number" value="{{ old('reference_number', $augmentation->reference_number ?? null) }}" required autofocus>
    @error('reference_number')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<!-- END: Form Layout -->
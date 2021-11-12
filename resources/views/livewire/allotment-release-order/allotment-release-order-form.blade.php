<div>
    {{-- Function Program Project --}}
    <div class="mt-3">
        <label class="text-small text-gray-700">Function Program Project</label>

        <div class="mt-2 flex items-center">
            <select id="function_program_project_id" name="function_program_project_id"
                class="tail-select w-full @error('function_program_project_id') @enderror"
                value="{{ old('function_program_project_id', $card ?? null) }}">
                @foreach ($functionProgramProjects as $functionProgramProject)
                    <option value="{{ $functionProgramProject->id }}"
                        {{ isset($card) && $card->function_program_project_id == $functionProgramProject->id ? 'selected' : null }}>
                        {{ ucwords($functionProgramProject->name) }}</option>
                @endforeach
            </select>

            <a href="{{ route('functionProgramProjects.create') }}" data-toggle="tab" title="Add Creditor"
                class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </a>

            @error('function_program_project_id')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
    </div>
    {{-- Function Program Project --}}

    {{-- Responsibility Center --}}
    <div class="mt-3">
        <label class="text-small text-gray-700">Responsibility Center</label>
        <div class="mt-2 flex items-center">
            <select data-placeholder="Select grade" id="responsibility_center_id" name="responsibility_center_id"
                class="tail-select w-full @error('responsibility_center_id') is-invalid @enderror">
                @foreach ($responsibilityCenters as $responsibilityCenter)
                    <option value="{{ $responsibilityCenter->id }}"
                        {{ isset($card) && $card->responsibilityCenter_id == $responsibilityCenter->id ? 'selected' : null }}>
                        {{ $responsibilityCenter->code }} - ({{ Str::title($responsibilityCenter->title) }})
                    </option>
                @endforeach
            </select>
            <a href="{{ route('responsibilityCenters.create') }}" data-toggle="tab" title="Add Creditor"
                class="btn btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </a>
        </div>
    </div>
    {{-- Responsibility Center --}}

    {{-- Appropriation Source Type --}}
    <div class="mt-3">
        <label class="text-small text-gray-700">
            Appropriation Source Type
        </label>
        <div class="mt-2 flex items-center">
            <select data-placeholder="Select appropriation source type." id="appropriation_source_type"
                name="appropriation_source_type"
                class="tail-select w-full @error('appropriation_source_type') is-invalid @enderror"
                value="{{ old('appropriation_source_type', $card->appropriation_source_type ?? null) }}">
                @foreach ($appropriationSourceTypes as $appropriationSourceType)
                    <option value="{{ $appropriationSourceType }}"
                        {{ isset($allotmentReleaseOrder) && $allotmentReleaseOrder->appropriation_source_type == $appropriationSourceType 
                        ? 'selected' : null }}>
                        {{ $appropriationSourceType }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('appropriation_source_type')
            <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    {{-- Appropriation Source Type --}}

    {{-- Date of Issue --}}
    <div class="mt-3">
        <label class="text-small text-gray-700">Date of Issue</label>
        {{ date('d/m/Y') }}
        <input id="date_of_issue" type="date"
            class="input w-full border mt-2 @error('date_of_issue') is-invalid @enderror" name="date_of_issue"
            value="{{ old('date_of_issue', $allotmentReleaseOrder->date_of_issue ?? date('d/m/Y')) }}" required autofocus>
        @error('date_of_issue')
            <div class="text-red-700">{{ $message }}</div>
        @enderror
    </div>
    {{-- Date of Issue --}}


    {{-- Purpose --}}
    <div class="mt-3">
        <label for="purpose" class="text-small text-gray-700">Purpose</label>

        <div class="mt-2">
            <textarea id="purpose" placeholder="Enter purpose."
                class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none @error('purpose') is-invalid @enderror"
                rows="4" name="purpose" autofocus>{{ old('purpose') }}</textarea>

            @error('purpose')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Purpose --}}

    {{-- Notes --}}
    <div class="mt-3">
        <label for="notes" class="text-small text-gray-700">Notes:</label>

        <div class="mt-2">
            <textarea id="notes" placeholder="Enter notes..."
                class="w-full px-3 py-2 text-gray-700 border rounded-lg focus:outline-none @error('notes') is-invalid @enderror"
                rows="4" name="notes" autofocus>{{ old('notes') }}</textarea>

            @error('notes')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Notes --}}
</div>

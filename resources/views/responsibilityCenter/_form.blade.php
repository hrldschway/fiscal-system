<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Responsibility Center Type</label>
        <div class="mt-1">
            <select data-placeholder="Select responsibility center type" id="responsibility_center_type_id" name="responsibility_center_type_id" class="tail-select w-full tom-select" required>
                <option value="">Select Responsibility Center Type</option>
                @foreach ($responsibilityCenterGroups as $responsibilityCenterGroup)
                    <option value="{{ $responsibilityCenterGroup->id }}"
                        @if ((isset($responsibilityCenter) && $responsibilityCenter->responsibility_center_type_id == $responsibilityCenterGroup->id)
                            || (request()->responsibilityCenterTypeId && request()->responsibilityCenterTypeId == $responsibilityCenterGroup->id))
                            selected="selected"
                        @endif>
                        {{  ucwords($responsibilityCenterGroup->name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @error('responsibility_center_type_id')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div>
    <label class="text-small text-gray-700">Code</label>
    <input type="text" id="code" name="code" value="{{ old('code', $responsibilityCenter->code ?? null) }}" class="input w-full border mt-1" placeholder="Input text" required>
    @error('code')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $responsibilityCenter->title ?? null) }}" class="input w-full border mt-1" placeholder="Input text" required>
    @error('title')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Acronym</label>
    <input type="text" id="acronym" name="acronym" value="{{ old('acronym', $responsibilityCenter->acronym ?? null) }}" class="input w-full border mt-1" placeholder="Input text" required>
    @error('acronym')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Description</label>
    <input type="text" id="description" name="description" value="{{ old('description', $responsibilityCenter->description ?? null) }}" class="input w-full border mt-1" placeholder="Input text" required>
    @error('description')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Type</label>

    <div class="mt-1">
        <select id="type" name="type"
            value="{{ old('type', $responsibilityCenter->type ?? null) }}">
            @foreach ($responsibilityCenterTypes as $responsibilityCenterType)
                <option value="{{ $responsibilityCenterType }}"
                    {{ isset($responsibilityCenter) && $responsibilityCenter->type == $responsibilityCenterType ? 'selected' : null }}>
                    {{ $responsibilityCenterType }}
                </option>
            @endforeach
        </select>
    </div>

    @error('type')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCenterTypeSelect();
        });
    </script>
    <script>
        function renderResponsibilityCenterTypeSelect() {
            $('#type').select2({
                placeholder: 'Select an responsibility center type.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });
        }
    </script>
@endpush


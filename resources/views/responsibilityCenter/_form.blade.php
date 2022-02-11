<div class="mt-3">
    <div>
        <label class="text-small text-gray-800">Responsibility Center Type</label>
        <div class="mt-1">
            @if (request()->responsibilityCenterTypeId)
                @php
                    $responsibilityCenterType = App\Models\ResponsibilityCenterType::find(request()->responsibilityCenterTypeId);
                @endphp
                
                <input type="text" value="{{ $responsibilityCenterType->name }}" class="input w-full border mt-1" readonly>
                <input type="hidden" name="responsibility_center_type_id" value="{{ $responsibilityCenterType->id }}">
            @else
                <select id="responsibility_center_type_id" name="responsibility_center_type_id" class="w-full"
                    value="{{ old('responsibility_center_type_id', $responsibilityCenter->responsibility_center_type_id ?? null) }}">
                </select>
            @endif
        </div>
    </div>

    @error('responsibility_center_type_id')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Code</label>
    <input id="code" type="text" class="input w-full border mt-1 @error('code') is-invalid @enderror" name="code" placeholder="Enter code" value="{{ old('code', $responsibilityCenter->code ?? null) }}" required autofocus>

    @error('code')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $responsibilityCenter->title ?? null) }}" class="input w-full border mt-1" placeholder="Input title" required>
    @error('title')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Acronym</label>
    <input type="text" id="acronym" name="acronym" value="{{ old('acronym', $responsibilityCenter->acronym ?? null) }}" class="input w-full border mt-1" placeholder="Input Acronym" required>
    @error('acronym')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Description</label>
    <input type="text" id="description" name="description" value="{{ old('description', $responsibilityCenter->description ?? null) }}" class="input w-full border mt-1" placeholder="Input Description" required>
    @error('description')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Type</label>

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
            renderTypesSelect();
            renderResponsibilityCenterTypesSelect();
        });
    </script>
    <script>
        function renderTypesSelect() {
            $('#type').select2({
                placeholder: 'Select an responsibility center type.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });
        }
    </script>
    <script>
        function renderResponsibilityCenterTypesSelect() {
            $('#responsibility_center_type_id').select2({
                placeholder: 'Select a responsibility center type.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('responsibilityCenters.responsibilityCenterTypes') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }
    
                        return query;
                    },
                    processResults: function(data) {
                        console.log(data.results);
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $responsibilityCenter->responsibility_center_type_id }}")
                .text(
                    "{{ object_get($responsibilityCenter->responsibilityCenterType, 'name', null) }} "
                );
            $("#responsibility_center_type_id").append($newOption).trigger('change');
        }
    </script>
@endpush


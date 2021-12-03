<div class="mt-3">
    <label for="fund_account_id" class="text-small text-gray-700">Fund Account</label><br>
    <label for="fund_account_id" class="text-small ml-3">
        {{ $fundAccount->code . ' | ' . $fundAccount->name }}
    </label>

    <input type="hidden" name="fund_account_id" value="{{ $fundAccount->id }}">
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Responsibility Center</label>
    <div class="mt-1">
        <select id="responsibility_center_id" name="responsibility_center_id" class="w-full"
            value="{{ old('responsibility_center_id', $fundAccountItem->responsibility_center_id ?? null) }}">
        </select>
    </div>

    @error('responsibility_center_id')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Function Program Project</label>

    <div class="mt-1">
        <select id="function_program_project_id" name="function_program_project_id" class="w-full"
            value="{{ old('function_program_project_id', $fundAccountItem->function_program_project_id ?? null) }}">
        </select>
    </div>

    @error('function_program_project_id')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        renderResponsibilityCentersSelect();
        renderFunctionProgramProjectsSelect();
    });
</script>
<script>
    function renderResponsibilityCentersSelect() {
        $('#responsibility_center_id').select2({
            placeholder: 'Select a responsibility center.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('augmentations.responsibilityCenters') }}",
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
    }
</script>
<script>
    function renderFunctionProgramProjectsSelect() {
        $('#function_program_project_id').select2({
            placeholder: 'Select a function program project.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('augmentations.functionProgramProjects') }}",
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
    }
</script>
@endpush
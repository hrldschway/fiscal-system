<!-- BEGIN: Form Layout -->

<div class="mt-3">
    <label class="text-small text-gray-700">Responsibility Center</label>
    <div class="mt-1">
        <select id="responsibility_center_id" name="responsibility_center_id" class="w-full"
            value="{{ old('responsibility_center_id', $augmentation->responsibility_center_id ?? null) }}">
        </select>
    </div>
    @error('responsibility_center_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Function Program Project</label>
    <div class="mt-1">
        <select id="function_program_project_id" name="function_program_project_id" class="w-full"
            value="{{ old('function_program_project_id', $augmentation->function_program_project_id ?? null) }}">
        </select>
    </div>
    @error('function_program_project_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Chart of Account</label>
    <div class="mt-1">
        <select id="chart_of_account_id" name="chart_of_account_id" class="w-full"
            value="{{ old('chart_of_account_id', $augmentation->chart_of_account_id ?? null) }}">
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

@push('scripts')
<script>
    $(document).ready(function() {
        renderResponsibilityCentersSelect();
        renderFunctionProgramProjectsSelect();
        renderChartOfAccountsSelect();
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
<script>
    function renderChartOfAccountsSelect() {
        $('#chart_of_account_id').select2({
            placeholder: 'Select a chart of account.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('augmentations.chartOfAccounts') }}",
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
<!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-700">Appropriation Source</label>
    <div class="mt-1">
        <select id="appropriation_source_id" name="appropriation_source_id" class="w-full"
            value="{{ old('appropriation_source_id', $appropriationAdjustment->appropriation_source_id ?? null) }}">
        </select>
    </div>
    @error('appropriation_source_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Date of Entry</label>
    <input id="date_of_entry" type="date" class="input w-full border mt-1 @error('date_of_entry') is-invalid @enderror" name="date_of_entry" value="{{ old('date_of_entry', $appropriationAdjustment->date_of_entry ?? null) }}" required autofocus>
    @error('date_of_entry')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Chart of Account</label>
    <div class="mt-1">
        <select id="chart_of_account_id" name="chart_of_account_id" class="w-full"
            value="{{ old('chart_of_account_id', $appropriationAdjustment->chart_of_account_id ?? null) }}">
        </select>
    </div>
    @error('chart_of_account_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-700">Amount</label>
    <input id="amount" type="text" class="input w-full border mt-1 @error('amount') is-invalid @enderror" name="amount" placeholder="Enter amount" value="{{ old('amount', $appropriationAdjustment->amount ?? null) }}" required autofocus>
    @error('amount')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<!-- END: Form Layout -->

@push('scripts')
<script>
    $(document).ready(function() {
        renderAppropriationSourcesSelect();
        renderChartOfAccountsSelect();
    });
</script>
<script>
    function renderAppropriationSourcesSelect() {
        $('#appropriation_source_id').select2({
            placeholder: 'Select a appropriation source.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('appropriationAdjustments.appropriationSources') }}",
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
                url: "{{ route('appropriationAdjustments.chartOfAccounts') }}",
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

<!-- BEGIN: Form Layout -->
<div class="mt-3">
    <label class="text-small text-gray-800">Appropriation Source</label>
    <div class="mt-1">
        <select id="appropriation_source_id" name="appropriation_source_id" class="w-full"
            value="{{ old('appropriation_source_id', $appropriationAdjustment->appropriation_source_id ?? null) }}">
            @if ($appropriationAdjustment->appropriation_source_id)
            @foreach ($appropriationSources as $appropriationSource)
                <option value="{{ $appropriationSource->id }}"
                    {{ isset($appropriationAdjustment) && $appropriationAdjustment->appropriation_source_id == $appropriationSource->id ? 'selected' : null }}>
                    {{ $appropriationSource->title }}
                </option>
            @endforeach
        @endif
        </select>
    </div>
    @error('appropriation_source_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Date of Entry</label>
    <input id="date_of_entry" type="date" class="input w-full border mt-1 @error('date_of_entry') is-invalid @enderror" name="date_of_entry" value="{{ old('date_of_entry', $appropriationAdjustment->date_of_entry ?? null) }}" required autofocus>
    @error('date_of_entry')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Responsibility Center</label>
    <div class="mt-1">
        <select id="responsibility_center_id" name="responsibility_center_id" class="w-full"
            value="{{ old('responsibility_center_id', $appropriationAdjustment->responsibility_center_id ?? null) }}">
            @if ($appropriationAdjustment->responsibility_center_id)
                @foreach ($responsibilityCenters as $responsibilityCenter)
                    <option value="{{ $responsibilityCenter->id }}"
                        {{ isset($appropriationAdjustment) && $appropriationAdjustment->responsibility_center_id == $responsibilityCenter->id ? 'selected' : null }}>
                        {{ $responsibilityCenter->code }} - {{ $responsibilityCenter->title }}
                    </option>
                @endforeach
            @endif
        </select>
    </div>
    @error('responsibility_center_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Chart of Account</label>
    <div class="mt-1">
        <select id="chart_of_account_id" name="chart_of_account_id" class="w-full"
            value="{{ old('chart_of_account_id', $appropriationAdjustment->chart_of_account_id ?? null) }}">
            @if ($appropriationAdjustment->chart_of_account_id)
                @foreach ($chartOfAccounts as $chartOfAccount)
                    <option value="{{ $chartOfAccount->id }}"
                        {{ isset($appropriationAdjustment) && $appropriationAdjustment->chart_of_account_id == $chartOfAccount->id ? 'selected' : null }}>
                        {{ $chartOfAccount->code }} - {{ $chartOfAccount->name }}
                    </option>
                @endforeach
            @endif
        </select>
    </div>
    @error('chart_of_account_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Amount</label>
    <input id="amount" type="text" class="input w-full border mt-1 @error('amount') is-invalid @enderror" name="amount" placeholder="Enter amount" value="{{ old('amount', $appropriationAdjustment->amount ?? null) }}" required autofocus>
    @error('amount')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Reference</label>
    <input id="reference" type="text" class="input w-full border mt-1 @error('reference') is-invalid @enderror" name="reference" placeholder="Enter reference" value="{{ old('reference', $appropriationAdjustment->reference ?? null) }}" required autofocus>
    @error('reference')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<!-- END: Form Layout -->

@push('scripts')
<script>
    $(document).ready(function() {
        renderAppropriationSourcesSelect();
        renderChartOfAccountsSelect();
        renderResponsibilityCentersSelect();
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
<script>
    function renderResponsibilityCentersSelect() {
        $('#responsibility_center_id').select2({
            placeholder: 'Select a responsibility center.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('appropriationAdjustments.responsibilityCenters') }}",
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

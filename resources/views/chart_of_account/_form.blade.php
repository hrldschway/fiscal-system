@if ($parentChartOfAccounts->isNotEmpty())
    <div class="mt-3">
        <div>
            <label class="text-small text-gray-700">Chart of Account</label>
            <div class="mt-1">
                {{-- <select data-placeholder="Select chart of account" id="parent_id" name="parent_id" class="tail-select w-full tom-select">
                    <option value="">Select Chart of Account (OPTIONAL)</option>
                    @foreach ($parentChartOfAccounts as $parentChartOfAccount)
                        <option value="{{ $parentChartOfAccount->id }}" 
                            @if ((isset($chartOfAccount) && $chartOfAccount->parent_id == $parentChartOfAccount->id)
                            || (request()->parentChartOfAccountId && request()->parentChartOfAccountId == $parentChartOfAccount->id))
                                selected="selected"
                            @endif>
                            {{  $parentChartOfAccount->code . ' | '. ucwords($parentChartOfAccount->name) }}
                        </option>
                    @endforeach
                </select> --}}
                <select id="parent_id" name="parent_id" class="w-full"
                    value="{{ old('parent_id', $chartOfAccount->parent_id ?? null) }}">
                </select>
            </div>
        </div>

        @error('parent_id')
            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
        @enderror
    </div>
@endif

<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Code</label>
        <input type="text" id="code" value="{{ old('code', $chartOfAccount->code ?? null) }}" name="code" class="input w-full border mt-1" placeholder="Enter chart of account code" required>
    </div>

    @error('code')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $chartOfAccount->name ?? null) }}" name="name" class="input w-full border mt-1" placeholder="Enter chart of account name" required>
    </div>

    @error('name')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        renderParentChartOfAccountsSelect();
    });
</script>
<script>
    function renderParentChartOfAccountsSelect() {
        $('#parent_id').select2({
            placeholder: 'Select a appropriation source.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('chartOfAccounts.parentChartOfAccounts') }}",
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

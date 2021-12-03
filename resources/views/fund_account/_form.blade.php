@if ($parentFundAccounts->isNotEmpty())
    <div class="mt-3">
        <div>
            <label class="text-small text-gray-700">Fund Account</label>
            <div class="mt-1">
                @if ((isset($fundAccount) && $fundAccount->parent) || request()->parentFundAccountId)
                    @php
                        $parentId = $fundAccount->parent->id ?? request()->parentFundAccountId;
                        $parentFundAccount = App\Models\FundAccount::find($parentId);
                    @endphp

                    <input type="text" value="{{ $parentFundAccount->code . ' | ' . $parentFundAccount->name }}" class="input w-full border mt-1" readonly required>
                    <input type="hidden" name="parent_id" value="{{ $parentFundAccount->id }}">
                @else
                    <select id="parent_id" name="parent_id" class="w-full"
                        value="{{ old('parent_id', $fundAccount->parent_id ?? null) }}">
                    </select>
                @endif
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
        <input type="text" id="code" value="{{ old('code', $fundAccount->code ?? null) }}" name="code" class="input w-full border mt-1" placeholder="Enter code" required>
    </div>

    @error('code')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $fundAccount->name ?? null) }}" name="name" class="input w-full border mt-1" placeholder="Enter name" required>
    </div>

    @error('name')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderParentFundAccountsSelect();
        });

        function renderParentFundAccountsSelect() {
            $('#parent_id').select2({
                placeholder: 'Select a parent fund account.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('fundAccounts.parentFundAccounts') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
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
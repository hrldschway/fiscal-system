<div class="mt-3">
    <label class="text-small text-gray-800">Allotment Class</label>
    <div class="mt-1">
        @if (request()->allotmentClassId)
            @php
                $allotmentClass = App\Models\AllotmentClass::find(request()->allotmentClassId);
            @endphp

            <input type="text" value="{{ $allotmentClass->class }}" class="input w-full border mt-1" readonly>
            <input type="hidden" name="allotment_class_id" value="{{ $allotmentClass->id }}">
        @else
            <select id="allotment_class_id" name="allotment_class_id" class="w-full"
                value="{{ old('allotment_class_id', $chartOfAccount->allotment_class_id ?? null) }}">
                @if ($chartOfAccount->allotment_class_id)
                    @foreach ($allotmentClasses as $allotmentClass)
                        <option value="{{ $allotmentClass->id }}"
                            {{ isset($chartOfAccount) && $chartOfAccount->allotment_class_id == $allotmentClass->id ? 'selected' : null }}>
                            {{ $allotmentClass->code }} - {{ $allotmentClass->class }}
                        </option>
                    @endforeach
                @endif
            </select>
        @endif
    </div>
    @error('allotment_class_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <label class="text-small text-gray-800">Revision</label>
    <div class="mt-1">
        @if (request()->revisionId)
            @php
                $revision = App\Models\Revision::find(request()->revisionId);
            @endphp

            <input type="text" value="{{ $revision->title }}" class="input w-full border mt-1" readonly>
            <input type="hidden" name="revision_id" value="{{ $revision->id }}">
        @else
            <select id="revision_id" name="revision_id" class="w-full"
                value="{{ old('revision_id', $chartOfAccount->revision_id ?? null) }}">
                @if ($chartOfAccount->revision_id)
                    @foreach ($revisions as $revision)
                        <option value="{{ $revision->id }}"
                            {{ isset($chartOfAccount) && $chartOfAccount->revision_id == $revision->id ? 'selected' : null }}>
                            {{ $revision->title }} - {{ $revision->year }}
                        </option>
                    @endforeach
                @endif
            </select>
        @endif
    </div>
    @error('revision_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <div>
        <label class="text-small text-gray-800">Chart of Account</label>
        <div class="mt-1">
            @if (request()->parentChartOfAccountId)
                @php
                    $parent = App\Models\ChartOfAccount::find(request()->parentChartOfAccountId);
                @endphp

                <input type="text" value="{{ $parent->code . ' | ' . $parent->name }}"
                    class="input w-full border mt-1" readonly required>
                <input type="hidden" name="parent_id" value="{{ $parent->id }}">
            @else
                <select id="parent_id" name="parent_id" class="w-full"
                    value="{{ old('parent_id', $chartOfAccount->parent_id ?? null) }}">
                </select>
            @endif

        </div>
    </div>

    @error('parent_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <div>
        <label class="text-small text-gray-800">Code</label>
        <input type="text" id="code" value="{{ old('code', $chartOfAccount->code ?? null) }}" name="code"
            class="input w-full border mt-1" placeholder="Enter chart of account code" required>
    </div>

    @error('code')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

<div class="mt-3">
    <div>
        <label class="text-small text-gray-800">Name</label>
        <input type="text" id="name" value="{{ old('name', $chartOfAccount->name ?? null) }}" name="name"
            class="input w-full border mt-1" placeholder="Enter chart of account name" required>
    </div>

    @error('name')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderParentChartOfAccountsSelect();
            renderAllotmentClassesSelect();
            renderRevisionsSelect();
        });
    </script>
    <script>
        function renderParentChartOfAccountsSelect() {
            $('#parent_id').select2({
                placeholder: 'Select a parent chart of account.',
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
    <script>
        function renderAllotmentClassesSelect() {
            $('#allotment_class_id').select2({
                placeholder: 'Select an allotment class.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('chartOfAccounts.allotmentClasses') }}",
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
        function renderRevisionsSelect() {
            $('#revision_id').select2({
                placeholder: 'Select a revision.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('chartOfAccounts.revisions') }}",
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

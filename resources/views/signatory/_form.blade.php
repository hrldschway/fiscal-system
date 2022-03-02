{{-- <div class="mt-3">
    <label class="text-small text-gray-800">Board</label>

    <div class="mt-1">
        <select id="board_id" name="board_id" class="w-full"
            value="{{ old('board_id', $signatory->board_id ?? null) }}" required>
        </select>
    </div>

    @error('board_id')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div> --}}

<div class="mt-3">
    <label class="text-small text-gray-800">Name</label>

    <input id="name" type="text" class="input w-full border mt-1 @error('name') is-invalid @enderror" 
        name="name" placeholder="Enter name" value="{{ old('name', $signatory->name ?? null) }}" required autofocus>

    @error('name')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

{{-- <div class="mt-3">
    <label class="text-small text-gray-800">Position</label>

    <div class="mt-1">
        <select id="position" name="position" class="w-full" required></select>
    </div>

    @error('position')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div> --}}

<div class="mt-3">
    <label class="text-small text-gray-800">Position</label>

    <input id="position" type="text" class="input w-full border mt-1 @error('position') is-invalid @enderror" 
        name="position" placeholder="Enter position" value="{{ old('position', $signatory->position ?? null) }}" required autofocus>

    @error('position')
        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
    @enderror
</div>

{{-- @push('scripts')
    <script>
        $(document).ready(function() {
            renderBoardsSelect();
            renderPositionsSelect();

            $('#board_id').on('change', function (e) {
                $('#position').empty();
                renderPositionsSelect(e.target.value);
            });
        });

        function renderBoardsSelect() {
            $('#board_id').select2({
                placeholder: 'Select board',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('signatories.boards') }}",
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

        function renderPositionsSelect(selectedBoard = null) {
            $('#position').select2({
                placeholder: 'Select position',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('signatories.positions') }}",
                    data: function(params) {
                        var query = {
                            boardId: selectedBoard,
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
@endpush --}}
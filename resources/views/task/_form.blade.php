 <!-- BEGIN: Form Layout -->
 
     <!-- Board -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Board</label>
        <div class="col-md-6">
            <select id="board_id" class="input w-full border mt-1" name="board_id">
                @foreach ($boards as $board)
                    <option value="{{ $board->id }}" {{ isset($task) && $task->board_id == $board->id ? 'selected' : null }}>{{ ucwords($board->name) }}</option>
                @endforeach
            </select>
            @error('board_id')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <!-- Board -->

     <!-- Name -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Name</label>
        <input id="name" type="text" class="input w-full border mt-1 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $task->name ?? null) }}" placeholder="Enter name..." required autofocus>
        @error('name')
            <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
        @enderror
    </div>
    <!-- Name -->

 <!-- END: Form Layout -->

 <!-- BEGIN: Form Layout -->
 <div class="intro-y box p-5">
     <!-- Board -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Board</label>
        
        <div class="col-md-6">
            <select id="board_id" class="input w-full border mt-2" name="board_id">
                @foreach ($boards as $board)
                    <option value="{{ $board->id }}" {{ isset($task) && $task->board_id == $board->id ? 'selected' : null }}>{{ ucwords($board->name) }}</option>
                @endforeach
            </select>
    
            @error('board_id')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <!-- Board -->

     <!-- Name -->
    <div>
        <label class="text-small text-gray-700">Name</label>

        <input id="name" type="text" class="input w-full border mt-2 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $task->name ?? null) }}" placeholder="Enter name..." required autofocus>
    </div>

    @error('name')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <!-- Name -->

 </div>
 <!-- END: Form Layout -->

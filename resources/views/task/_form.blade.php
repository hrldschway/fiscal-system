 <!-- BEGIN: Form Layout -->
 <div class="intro-y box p-5">
     <!-- Board -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Board</label>
        
        <div class="col-md-6">
            <select id="board" class="input w-full border mt-2" name="board">
                @foreach ($boards as $board)
                    <option value="{{ $board }}" {{ isset($board) && $board->name == $board ? 'selected' : null }}>{{ ucwords($board->name) }}</option>
                @endforeach
            </select>
    
            @error('board')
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

 <!-- BEGIN: Form Layout -->
 <div class="intro-y box p-5">
     <!-- Name -->
    <div>
        <label class="text-small text-gray-700">Acceptance Criteria</label>

        <input id="name" type="text" class="input w-full border mt-2 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $checklist->name ?? null) }}" placeholder="Enter acceptance criteria..." required autofocus>
    </div>

    @error('name')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    <!-- Name -->

    <!-- Task -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Task</label>
        
        <div class="col-md-6">
            <select id="task_id" class="input w-full border mt-2" name="task_id">
                {{-- @foreach ($tasks as $task) --}}
                    <option value="{{ $task->id }}" {{ isset($checklist) && $checklist->task_id == $task->id ? 'selected' : null }}>{{ ucwords($task->name) }}</option>
                {{-- @endforeach --}}
            </select>
    
            @error('task_id')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <!-- Task -->

 </div>
 <!-- END: Form Layout -->

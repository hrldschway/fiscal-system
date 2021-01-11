 <!-- BEGIN: Form Layout -->
 <div class="intro-y box p-5">
     <div class="mt-3">
         <label class="text-small text-gray-700">Board</label>
         <div class="mt-2">
            <select data-placeholder="Select Board" value="" id="board" name="type" class="tail-select w-full">
                    <option value=""></option>
            </select>
        </div>
     </div>
     @error('board')
     <div style="color: red;">{{ $message }}</div>
     @enderror

     <div class="mt-3">
         <label class="text-small text-gray-700">Name</label>
         <input type="text" id="name" value="" name="name" class="input w-full border mt-2" placeholder="Enter Name">
     </div>
     @error('name')
     <div style="color: red;">{{ $message }}</div>
     @enderror
 </div>
 <!-- END: Form Layout -->

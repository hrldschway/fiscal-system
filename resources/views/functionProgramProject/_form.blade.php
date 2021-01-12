 <!-- BEGIN: Form Layout -->
 <div class="intro-y box p-5">
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input type="text" id="name" value="{{ old('name', $functionProgramProject->name ?? null) }}" name="name" class="input w-full border mt-2" placeholder="Enter Function Program Project">
    </div>
    @error('name')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>
<!-- END: Form Layout -->

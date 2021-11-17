<!-- BEGIN: Form Layout -->

    <!-- Name -->
    <div>
        <label class="text-small text-gray-700">Name</label>
        <input id="name" type="text" class="input w-full border mt-2 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name ?? null) }}" placeholder="Enter name..." required autofocus>
    </div>
    @error('name')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
    <!-- Name -->
            
    <!-- Gender -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Gender</label>
        
        <div class="col-md-6">
            <select id="gender" name="gender"
                value="{{ old('gender', $user->gender ?? null) }}">
                @foreach ($genders as $gender)
                    <option value="{{ $gender }}"
                        {{ isset($user) && $user->gender == $gender ? 'selected' : null }}>
                        {{ $gender }}
                    </option>
                @endforeach
            </select>
    
            @error('gender')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <!-- Gender -->

    <!-- Contact Number -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Contact No.</label>
    
        <div class="col-md-6">
            <input id="contact_number" type="text" class="input w-full border mt-2 @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $user->contact_number ?? null) }}"  placeholder="Contact Number" required autofocus>
    
            @error('contact_number')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
             @enderror
        </div>
    </div>
    <!-- Contact Number -->

    <!-- Email -->
    <div class="mt-3">
        <label class="text-small text-gray-700">Email</label>
        <input id="email" type="text" class="input w-full border mt-2 @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email ?? null) }}" placeholder="Enter email..." required autofocus>
    </div>
    @error('email')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
    <!-- Email -->

    <!-- Password -->
    <div class="mt-3">
        <label for="password" class="text-small text-gray-700">Password</label>
        <input id="password" type="password" class="input w-full border mt-2 @error('password') is-invalid @enderror" name="password" placeholder="Enter password..." autofocus>
    </div>
    @error('password')
        <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
    @enderror
    <!-- Password -->

    <!-- Active -->
        <div class="mt-3">
            <div class="form-group row">
                <div class="col-md-6 offset-md-4">
                    <div class="form-check">
                        <input type="hidden" name="active" value="0">
                        <input class="form-check-input" id="active" type="checkbox" name="active" value="1" @if(old('active', $user->active ?? 0)) checked @endif>
                        <label class="form-check-label" for="active">
                            Active
                        </label>
                    </div>
                </div>
            </div>
        </div>
    <!-- Active -->
    
<!-- END: Form Layout -->

@push('scripts')
<script>
    $(document).ready(function() {
        renderGendersSelect();
    });
</script>
<script>
    function renderGendersSelect() {
        $('#gender').select2({
            placeholder: 'Select a gender.',
            width: '100%',
            allowClear: true,
            dropdownAutoWidth: false,
        });
    }
</script>
@endpush

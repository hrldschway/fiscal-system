
        <!-- BEGIN: Form Layout -->
        <div class="intro-y box p-5">
            <div>
                <label class="text-small text-gray-700">Name</label>
                <input type="text" class="input w-full border mt-2" name="name" value="{{ old('name', $user->name ?? null) }}" id="name" placeholder="Enter name...">
            </div>
            @error('name')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-3">
                <label class="text-small text-gray-700">Email</label>
                <input id="email" type="text" name="email" class="input w-full border mt-2" value="{{ old('email', $user->email ?? null) }}" placeholder="Enter email...">
            </div>
            @error('email')
            <div style="color: red;">{{ $message }}</div>
            @enderror

            <div class="mt-3">
                <label for="password" class="text-small text-gray-700">Password</label>
                <input id="password" type="password" name="password" class="input w-full border mt-2" placeholder="Enter password...">
            </div>
            @error('password')
            <div style="color: red;">{{ $message }}</div>
            @enderror

        </div>
        <!-- END: Form Layout -->

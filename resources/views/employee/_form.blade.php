           <!-- BEGIN: Form Layout -->
<div class="flex justify-around">
    <div>
        <div>
            <label class="text-small text-gray-700">Employee Number</label>
            <input type="text" id="employee_number" name="employee_number" class="input w-full border mt-2" placeholder="Enter employee number">
        </div>
        @error('employee_number')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="input w-full border mt-2" placeholder="Enter name">
        </div>
        @error('name')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Email</label>
            <input type="text" id="email" name="email" class="input w-full border mt-2" placeholder="Enter email">
        </div>
        @error('email')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div>
            <label class="text-small text-gray-700">Contact Number</label>
            <input type="number" id="contact_number" name="contact_number" class="input w-full border mt-2" placeholder="Enter contact number">
        </div>
        @error('contact_number')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div>
            <label class="text-small text-gray-700">Address</label>
            <input type="text" id="address" name="address" class="input w-full border mt-2" placeholder="Enter address">
        </div>
        @error('address')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Gender</label>
            <div class="mt-2">
                <select data-placeholder="Select gender" id="gender" name="gender" class="tail-select w-full">
                   @foreach ($genders as $gender)
                        <option value="{{ $gender }}" {{ (isset($employee) && $employee->gender == $gender ? 'selected' : null) }}>{{ ucwords($gender) }}</option>
                   @endforeach
                </select>
            </div>
        </div>
        @error('gender')
        <div style="color: red;">{{ $message }}</div>
        @enderror
    </div>
    <div>
         <div>
            <label class="text-small text-gray-700">Job Title</label>
            <input type="text" id="job_title" name="job_title" class="input w-full border mt-2" placeholder="Enter job title">
        </div>
        @error('job_title')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div>
            <label class="text-small text-gray-700">Job Description</label>
            <input type="text" id="job_description" name="job_description" class="input w-full border mt-2" placeholder="Enter job description">
        </div>
        @error('job_description')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Job State</label>
            <div class="mt-2">
                <select data-placeholder="Select job state" id="job_state" name="job_state" class="tail-select w-full">
                   @foreach ($jobStates as $jobState)
                        <option value="{{ $jobState }}" {{ (isset($employee) && $employee->jobState == $jobState ? 'selected' : null) }}>{{ ucwords($jobState) }}</option>
                   @endforeach
                </select>
            </div>
        </div>
        @error('job_state')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Grade</label>
            <div class="mt-2">
                <select data-placeholder="Select grade" id="grade" name="grade" class="tail-select w-full">
                   @foreach ($grades as $grade)
                        <option value="{{ $grade }}" {{ (isset($employee) && $employee->grade == $grade ? 'selected' : null) }}>{{ ucwords($grade) }}</option>
                   @endforeach
                </select>
            </div>
        </div>
        @error('grade')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Responsibility Center</label>
            <div class="mt-2">
                <select data-placeholder="Select grade" id="responsibility_center_id" name="responsibility_center_id" class="tail-select w-full">
                   @foreach ($responsibilityCenters ?? '' as $responsibilityCenter)
                        <option value="{{ $responsibilityCenter->id }}" 
                        {{ (isset($employee) && $employee->responsibilityCenter_id == $responsibilityCenter->id ? 'selected' : null) }}>{{ ucwords($responsibilityCenter->title) }}
                    </option>
                   @endforeach
                </select>
            </div>
        </div>
        @error('responsibility_center_id')
        <div style="color: red;">{{ $message }}</div>
        @enderror



    <!-- END: Form Layout -->

    </div>
       
</div>
   
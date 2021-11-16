           <!-- BEGIN: Form Layout -->
<div class="flex justify-around">
    <div>
        <div>
            <label class="text-small text-gray-700">Employee Number</label>
            <input type="text" id="employee_number" value="{{ old('employee_number', $employee->employee_number ?? null) }}" name="employee_number" class="input w-full border mt-1" placeholder="Enter employee number">
            @error('employee_number')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">First Name</label>
            <input type="text" id="first_name" value="{{ old('first_name', $employee->first_name ?? null) }}" name="first_name" class="input w-full border mt-2" placeholder="Enter First name">
        </div>
        @error('first_name')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Middle Name</label>
            <input type="text" id="middle_name" value="{{ old('middle_name', $employee->middle_name ?? null) }}" name="middle_name" class="input w-full border mt-2" placeholder="Enter Middle name">
        </div>
        @error('middle_name')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Last Name</label>
            <input type="text" id="last_name" value="{{ old('last_name', $employee->last_name ?? null) }}" name="last_name" class="input w-full border mt-2" placeholder="Enter Last name">
        </div>
        @error('last_name')
        <div style="color: red;">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="text-small text-gray-700">Email</label>
            <input type="text" id="email" value="{{ old('email', $employee->email ?? null) }}" name="email" class="input w-full border mt-1" placeholder="Enter email">
            @error('email')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Contact Number</label>
            <input type="tel" id="contact_number" value="{{ old('contact_number', $employee->contact_number ?? null) }}" name="contact_number" class="input w-full border mt-1" placeholder="Enter contact number">
            @error('contact_number')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Office</label>
            <input type="text" id="office" value="{{ old('office', $employee->office ?? null) }}" name="office" class="input w-full border mt-1" placeholder="Enter office">
            @error('office')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Address</label>
            <input type="text" id="address" value="{{ old('address', $employee->address ?? null) }}" name="address" class="input w-full border mt-1" placeholder="Enter address">
            @error('address')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

   
    </div>
    <div class="ml-10">
        <div>
            <label class="text-small text-gray-700">Gender</label>
            <div class="mt-1">
                <select id="gender" name="gender"
                    value="{{ old('gender', $employee->gender ?? null) }}">
                    @foreach ($genders as $gender)
                        <option value="{{ $gender }}"
                            {{ isset($employee) && $employee->gender == $gender ? 'selected' : null }}>
                            {{ $gender }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('gender')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

         <div class="mt-3">
            <label class="text-small text-gray-700">Job Title</label>
            <input type="text" id="job_title" value="{{ old('job_title', $employee->job_title ?? null) }}" name="job_title" class="input w-full border mt-1" placeholder="Enter job title">
            @error('job_title')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Job Description</label>
            <input type="text" id="job_description" value="{{ old('job_description', $employee->job_description ?? null) }}" name="job_description" class="input w-full border mt-1" placeholder="Enter job description">
            @error('job_description')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Job State</label>
            <div class="mt-1">
                <select id="job_state" name="job_state"
                    value="{{ old('job_state', $employee->job_state ?? null) }}">
                    @foreach ($jobStates as $jobState)
                        <option value="{{ $jobState }}"
                            {{ isset($employee) && $employee->jobState == $jobState ? 'selected' : null }}>
                            {{ $jobState }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('job_state')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Grade</label>
            <div class="mt-1">
                <select id="grade" name="grade"
                value="{{ old('grade', $employee->grade ?? null) }}">
                @foreach ($grades as $grade)
                    <option value="{{ $grade }}"
                        {{ isset($employee) && $employee->grade == $grade ? 'selected' : null }}>
                        {{ $grade }}
                    </option>
                @endforeach
            </select>
            </div>
            @error('grade')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <label class="text-small text-gray-700">Responsibility Center</label>
            <div class="mt-1">
                <select id="responsibility_center_id" name="responsibility_center_id" class="w-full"
                    value="{{ old('responsibility_center_id', $employee->responsibility_center_id ?? null) }}">
                </select>
            </div>
            @error('responsibility_center_id')
                <span class="mr-2 mt-1 text-theme-6">{{ $message }}</span>
            @enderror
        </div>



    <!-- END: Form Layout -->

    </div>
       
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        renderResponsibilityCentersSelect();
        renderGendersSelect();
        renderJobStatesSelect();
        renderGradesSelect();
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

    function renderJobStatesSelect() {
        $('#job_state').select2({
            placeholder: 'Select a job state.',
            width: '100%',
            allowClear: true,
            dropdownAutoWidth: false,
        });
    }

    function renderGradesSelect() {
        $('#grade').select2({
            placeholder: 'Select a grade.',
            width: '100%',
            allowClear: true,
            dropdownAutoWidth: false,
        });
    }

    function renderResponsibilityCentersSelect() {
        $('#responsibility_center_id').select2({
            placeholder: 'Select a responsibility center.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('employees.responsibilityCenters') }}",
                data: function(params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1
                    }

                    return query;
                },
                processResults: function(data) {
                    console.log(data.results);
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
@endpush
   
@extends('../layout/' . $layout)

@section('subhead')
<title>Employee</title>
@endsection

@section('subcontent')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Employee Create Form</h2>
</div>
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 lg:col-span-6">
        <!-- BEGIN: Form Layout -->
        <div class="intro-y box p-5">
            <div>
                <label class="text-small text-gray-700">Name</label>
                <input type="text" class="input w-full border mt-2" placeholder="Complete Name">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Address</label>
                <input type="text" class="input w-full border mt-2" placeholder="Address">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Contact Number</label>
                <input type="tel" class="input w-full border mt-2" placeholder="Contact Number">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Email</label>
                <input type="email" class="input w-full border mt-2" placeholder="Email">
            </div><div class="mt-3">
                <label class="text-small text-gray-700">Employee ID</label>
                <input type="text" class="input w-full border mt-2" placeholder="Employee ID">
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">Responsibility Center</label>
                <div class="mt-2">
                    <select data-placeholder="Select Responsibility Center" class="tail-select w-full">
                        <option disabled selected>Select Responsibility Center</option>
                        <option value="1">MHO</option>
                        <option value="2">DILG</option>
                        <option value="1">ASSESSOR</option>
                        <option value="2">ACCTG</option>
                        <option value="2">MTO</option>
                        <option value="2">SBO</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <label class="text-small text-gray-700">State</label>
                <div class="mt-2">
                    <select data-placeholder="Select type" class="tail-select w-full">
                        <option disabled selected>Select state</option>
                        <option value="1">Active</option>
                        <option value="2">In-Active</option>
                    </select>
                </div>
            </div>
            <div class="text-right mt-5">
                <a href="{{ route('employee.index') }}" type="button" class="button w-24 bg-theme-1 text-white">Create</a>
            </div>
        </div>
        <!-- END: Form Layout -->
    </div>
</div>
</div>
<!-- END: Content -->
</div>
@endsection

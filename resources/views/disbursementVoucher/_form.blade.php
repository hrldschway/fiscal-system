<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">Disbursement Voucher Create Form</h2>
</div>
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 lg:col-span-6">
        <!-- BEGIN: Form Layout -->
        <div class="intro-y box p-5">
            <div>
                <label>Obligation Request Id</label>
                <input type="text" class="input w-full border mt-2" placeholder="Enter ID">
            </div>
            <div class="mt-3">
                <label>Explanation</label>
                <input type="text" class="input w-full border mt-2" placeholder="Write explanation">
            </div>
            <div class="mt-3">
                <label>Amount</label>
                <input type="number" class="input w-full border mt-2" placeholder="Enter amount">
            </div>

            <div class="flex flex-col sm:flex-row justify-around mt-2">
                <div class="mt-3">
                    <label>Allotment Obligated</label><br>
                    <input type="radio" class="input border w-full mt-2" id="allotment-yes" name="allotment_obligated" value="yes" placeholder="Enter amount">
                    <label for="allotment-yes">Yes</label><br>
                    <input type="radio" class="input w-full border mt-2" id="allotment-no" name="allotment_obligated" value="no">
                    <label for="allotment-no">No</label><br>
                </div>
                <div class="mt-3">
                    <label>Supporting Document Complete</label><br>
                    <input type="radio" class="input w-full border mt-2" id="supporting-yes" name="supporting_document_complete" value="yes" placeholder="Enter amount">
                    <label for="supporting-yes">Yes</label><br>
                    <input type="radio" class="input w-full border mt-2" id="supporting-no" name="supporting_document_complete" value="no">
                    <label for="supporting-no">No</label><br>
                </div>
                <div class="mt-3">
                    <label>Funds Available</label><br>
                    <input type="radio" class="input w-full border mt-2" id="funds-yes" name="funds_available" value="yes" placeholder="Enter amount">
                    <label for="funds-yes">Yes</label><br>
                    <input type="radio" class="input w-full border mt-2" id="funds-no" name="funds_available" value="no">
                    <label for="funds-no">No</label><br>
                </div>
            </div>

            <div class="mt-3">
                <label>State</label>
                <div class="mt-2">
                    <select data-placeholder="Select state" class="tail-select w-full">
                        <option value="1">In Progress</option>
                        <option value="2">Suspended</option>
                        <option value="3">Completed</option>
                        <option value="4">Send back to Accounting</option>
                        <option value="5">Send back to Budget</option>
                        <option value="6">Send back to Treasury</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <label>Department</label>
                <div class="mt-2">
                    <select data-placeholder="Select department" class="tail-select w-full">
                        <option value="1">Accounting</option>
                        <option value="2">Budget</option>
                        <option value="3">Treasury</option>
                    </select>
                </div>
            </div>
            <div class="text-right mt-5">
                <button type="button" class="button w-24 bg-theme-1 text-white">Create</button>
            </div>
        </div>
        <!-- END: Form Layout -->
    </div>
</div>
</div>
<!-- END: Content -->
</div>

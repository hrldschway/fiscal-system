<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" wire:submit.prevent="addFund">
                        <div class="intro-y flex items-center mt-8">
                            <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">
                                Appropriation Adjustment Add Fund
                            </h2>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-5">
                            <div class="intro-y col-span-12 lg:col-span-6">
                                @csrf

                                <div class="intro-y box p-5">
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Appropriation Source</label>
                                        <div class="mt-1">
                                            <input type="text" class="input w-full border mt-1" name="appropriation_source_id" 
                                                value="{{ $appropriationAdjustment->appropriationSource->title }}" readonly>
                                            <input type="hidden" name="appropriation_source_id" value="{{ $appropriationAdjustment->appropriation_source_id }}">
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Date of Entry</label>
                                        <input wire:model="dateOfEntry" id="date_of_entry" type="date" name="date_of_entry"
                                            class="input w-full border mt-1 @error('date_of_entry') is-invalid @enderror" required autofocus>

                                        @error('dateOfEntry')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Responsibility Center</label>
                                        <div class="mt-1">
                                            <input type="text" class="input w-full border mt-1" name="responsibility_center_id" 
                                                value="{{ $appropriationAdjustment->responsibilityCenter->code .
                                                ' (' . $appropriationAdjustment->responsibilityCenter->title . ')' }}" readonly>
                                            <input type="hidden" name="responsibility_center_id" value="{{ $appropriationAdjustment->responsibility_center_id }}">
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Chart of Account</label>
                                        <div class="mt-1">
                                            <input type="text" class="input w-full border mt-1" name="chart_of_account_id" 
                                                value="{{ $appropriationAdjustment->chartOfAccount->code .
                                                ' (' . $appropriationAdjustment->chartOfAccount->name . ')' }}" readonly>
                                            <input type="hidden" name="chart_of_account_id" value="{{ $appropriationAdjustment->chart_of_account_id }}">
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Amount</label>
                                        <input wire:model="amount" id="amount" type="text" name="amount" placeholder="Enter amount"
                                            class="input w-full border mt-1 @error('amount') is-invalid @enderror" required autofocus>
                                        <small class="text-theme-7">
                                            Total Appropriation: @money($totalAppropriation ?? 0, 'PHP')
                                        </small><br>

                                        @error('amount')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-800">Reference</label>
                                        <input wire:model="reference" id="reference" type="text" class="input w-full border mt-1 @error('reference') is-invalid @enderror" name="reference" placeholder="Enter reference" autofocus>

                                        @error('reference')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>                                    
                                    
                                    <div class="text-right mt-5">
                                        <button wire:loading.attr="disabled" type="submit"
                                            class="button w-24 bg-theme-1 text-white">Add</button>
                                    </div>
                                </div>
                            </div>

                            @if ($appropriationDetails)
                                <div class="intro-y col-span-12 md:col-span-6">
                                    <div class="intro-y box p-5">
                                        <h3 class="text-lg font-medium text-gray-700 whitespace-no-wrap mt-2">
                                            Status of Appropriation
                                        </h2>
                                
                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Total Appropriation
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $totalAppropriation }}" readonly>
                                        </div>

                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Reserved
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['reserved'] }}" readonly>
                                        </div>
                                        
                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Net Program
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['net_program'] }}" readonly>
                                        </div>
                                        
                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Prior Release
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['prior_release'] }}" readonly>
                                        </div>
                                        
                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Present Release
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['present_release'] }}" readonly>
                                        </div>
                                        
                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Total Release
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['total_release'] }}" readonly>
                                        </div>
                                        
                                        <div class="mt-3">
                                            <label class="text-small text-gray-700">
                                                Balance Appropriation
                                            </label>
                                            <input class="input w-full border mt-1" name="amount" value="{{ $appropriationDetails['balance_appropriation'] }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

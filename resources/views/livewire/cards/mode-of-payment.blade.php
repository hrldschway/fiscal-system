<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                            Mode of Payment
                        </h2>
                    </div>
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            <div class="intro-y box p-5">

                                <div class="mt-3">
                                    <label class="text-small text-gray-700">Mode of Payment</label>
                                    <div class="mt-1 flex flex-row">
                                        @foreach($modeOfPaymentTypes as $modeOfPaymentType)
                                            <label class="flex flex-row items-center mr-5">
                                                <input wire:model="type" type="radio"   
                                                    name="type" class="h-4 w-4 mr-1"
                                                    value="{{ $modeOfPaymentType }}">
                                                <span class="text-md font-medium">{{ $modeOfPaymentType }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('mode_of_payment')
                                        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- CHEQUE FIELDS -->
                                @if ($type == App\Enums\ModeOfPaymentType::CHEQUE)
                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Bank Name</label>
                                        <input wire:model="bankName" id="bank_name" type="text" class="input w-full border mt-1 @error('bank_name') is-invalid @enderror" 
                                        name="bank_name" placeholder="Enter bank name">
                                        @error('bankName')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Bank Number</label>
                                        <input wire:model="bankNumber" id="bank_number" type="text" class="input w-full border mt-1 @error('bank_number') is-invalid @enderror" 
                                        name="bank_number" placeholder="Enter bank number">
                                        @error('bankNumber')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Date</label>
                                        <input wire:model="paymentAt" id="payment_at" type="date" class="input w-full border mt-1 @error('payment_at') is-invalid @enderror"
                                        placeholder="Enter date">
                                        @error('paymentAt')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Amount</label>
                                        <input wire:model="amount" id="amount" type="number" class="input w-full border mt-1 @error('amount') is-invalid @enderror"
                                        placeholder="Enter amount">
                                        @error('amount')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                                <!-- CHEQUE FIELDS -->

                                <!-- CASH FIELDS -->
                                @if ($type == App\Enums\ModeOfPaymentType::CASH)
                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Name of Disbursement Officer</label>
                                        <div class="mt-1" wire:ignore>
                                            <select wire:model="employeeId" id="employee_id" name="employee_id" class="w-full input border h-10">
                                                <option value="{{ null }}">Please select a disbursement officer.</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{ $employee->id }}"
                                                        {{ isset($modeOfPayment) && $modeOfPayment->employee_id == $employee->id ? 'selected' : null }}>
                                                        {{ $employee->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('employeeId')
                                                <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Date</label>
                                        <input wire:model="paymentAt" id="payment_at" type="date" class="input w-full border mt-1 @error('payment_at') is-invalid @enderror" 
                                        name="payment_at" placeholder="Enter date">
                                        @error('payment_at')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Amount</label>
                                        <input wire:model="amount" id="amount" type="number" class="input w-full border mt-1 @error('amount') is-invalid @enderror"
                                        placeholder="Enter amount">
                                        @error('amount')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                                <!-- CASH FIELDS -->

                                <!-- TRANSFER FIELDS -->
                                @if ($type == App\Enums\ModeOfPaymentType::TRANSFER)
                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Batch Number</label>
                                        <input wire:model="batchNumber" id="batch_number" type="text" class="input w-full border mt-1 @error('batch_number') is-invalid @enderror" 
                                        name="name" placeholder="Enter batch number">
                                        @error('batch_number')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Date</label>
                                        <input wire:model="paymentAt" id="batch_number" type="date" class="input w-full border mt-1 @error('batch_number') is-invalid @enderror" 
                                        name="batch_number" placeholder="Enter date">
                                        @error('batch_number')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mt-3">
                                        <label class="text-small text-gray-700">Amount</label>
                                        <input wire:model="amount" id="amount" type="number" class="input w-full border mt-1 @error('amount') is-invalid @enderror"
                                        placeholder="Enter amount">
                                        @error('amount')
                                            <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                                <!-- TRANSFER FIELDS -->

                                <!-- Chart of Account -->
                                <div class="text-right mt-5">
                                    <button wire:target="checkout" wire:click="checkout" type="submit" class="button w-24 bg-theme-1 text-white">Checkout</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

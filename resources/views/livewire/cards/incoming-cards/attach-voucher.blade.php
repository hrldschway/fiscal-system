<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="intro-y flex items-center mt-8">
                        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
                            Attach Voucher
                        </h2>
                    </div>
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="intro-y col-span-12 lg:col-span-6">
                            <div class="intro-y box p-5">
                                <div class="mt-3">
                                    <label class="text-small text-gray-700">Voucher</label>
                                    <div wire:ignore class="mt-1 flex items-center">
                                        <select wire:model="voucherId" id="voucher_id" name="voucher_id" class="w-full">
                                            <option value="{{ null }}">Please select a voucher.</option>
                                            @foreach ($vouchers as $voucher)
                                                <option value="{{ $voucher->id }}"
                                                    @if ((isset($card) && $card->voucher_id == $voucher->id)
                                                    || (request('voucherId') && request('voucherId') == $voucher->id))
                                                    selected="selected" 
                                                    @endif>
                                                    {{ $voucher->reference_number }} -  @money($voucher->amount ?? 0, 'PHP')
                                                </option>
                                            @endforeach
                                        </select>
                                        
                                        <a href="{{ route('vouchers.create', ['from' => url()->current()]) }}" title="Add New Voucher" class="btn   btn-secondary ml-2 rounded-md" style="background-color: #dfdede">
                                               <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                </svg>
                                        </a>
                                    </div>
                                    @error('voucherId')
                                        <span class="mr-2 mt-2 text-theme-6">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="text-right mt-5">
                                    <button wire:click="attachVoucherToCard()" type="submit" class="button w-24 bg-theme-1 text-white">
                                        Attach
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        renderVouchersSelect();
    });

    $('#voucher_id').on('change', function (e) {
        @this.set('voucherId', e.target.value);
    });
</script>
<script>
    function renderVouchersSelect() {
        $('#voucher_id').select2({
            placeholder: 'Select a voucher.',
            width: "100%",
            allowClear: true
        });
    }
</script>
@endpush

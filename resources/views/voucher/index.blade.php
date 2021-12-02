@extends('../layout/' . $layout)

@section('subhead')
<title>Vouchers</title>
@endsection

@section('breadcrumbs')
<span class="breadcrumb text-gray-600">Overview</span>
@endsection

@section('subcontent')
@livewire('voucher.index')
@endsection
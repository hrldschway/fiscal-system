@extends('../layout/' . $layout)

@section('subhead')
<title>Voucher</title>
@endsection

@section('breadcrumbs')
<a href="{{ route('vouchers.index') }}" class="breadcrumb_label breadcrumb--active">Overview</a>
<i data-feather="chevron-right" class="breadcrumb__icon"></i>
<span class="breadcrumb text-gray-600">Create</span>
@endsection

@section('subcontent')
@livewire('cards.incoming-cards.attach-voucher', ['boardId' => $board->id, 'cardId' => $card->id], key('incoming-card-' . $card->id))
@endsection
@extends('../layout/' . $layout)

@section('subhead')
<title>Mode of Payment</title>
@endsection

@section('subcontent')
@livewire('cards.mode-of-payment', ['board' => $board->id, 'card' => $card->id, 'employee' => $employee->id])
@endsection
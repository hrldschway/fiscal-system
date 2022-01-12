@extends('../layout/' . $layout)

@section('subhead')
<title>Mode of Payment</title>
@endsection

@section('subcontent')
    @livewire('cards.mode-of-payment', ['boardId' => $board->id, 'taskId' => $task->id, 'cardId' => $card->id])
@endsection
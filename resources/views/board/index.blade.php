@extends('../layout/' . $layout)

@section('subhead')
<title>Boards</title>
@endsection

@section('breadcrumbs')
    <a class="breadcrumb--active">Boards</a>
@endsection

@section('subcontent')
<ul>
    @foreach ($boards as $board)
    <li>
        <a href="{{ route('boards.board', $board->id) }}">{{ $board->name }}</a>
    </li>
    @endforeach
</ul>
@endsection

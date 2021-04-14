@extends('../layout/' . $layout)

@section('subhead')
<title>Users</title>
@endsection

@section('subcontent')
@livewire('user.index')
@endsection

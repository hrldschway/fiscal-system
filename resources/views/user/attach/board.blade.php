@extends('../layout/' . $layout)

@section('subhead')
    <title>Attach Board</title>
@endsection

@section('subcontent')
    <x-attachable-form 
        :items="$boards" 
        :model="$user" 
        :relatedModelName="'Board'" 
        :routeName="'users.attachBoardStore'" 
        :routeParameters="$user->id"
    />
@endsection

@extends('../layout/' . $layout)

@section('subhead')
    <title>Attach Role</title>
@endsection

@section('subcontent')
    <x-attachable-form 
        :items="$roles" 
        :model="$user" 
        :relatedModelName="'Role'" 
        :routeName="'users.attachRoleStore'" 
        :routeParameters="$user->id"
    />
@endsection

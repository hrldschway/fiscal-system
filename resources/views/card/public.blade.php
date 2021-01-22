@extends('../layout/main')

@section('head')
    @yield('subhead')
    <title>Search | Obligation Request</title>
@endsection

@section('content')
    @include('../layout/components/mobile-menu')
    <livewire:cards.public-search />
@endsection

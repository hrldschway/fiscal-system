<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $dark_mode ? 'dark' : '' }}">
<!-- BEGIN: Head -->
<head>
    <meta charset="utf-8">
    <link href="{{ asset('dist/images/fiscal-system-favicon.png') }}" rel="shortcut icon">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SprintyDigital">
    <meta name="keywords" content="SprintyDigital, Innovation, Admin">
    <meta name="author" content="SprintyDigital">

    @yield('head')

    <link rel="stylesheet" href="{{ asset('dist/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist/css/select2-height.css') }}" />
    @livewireStyles()
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="{{ mix('dist/css/app.css') }}" />
    <!-- END: CSS Assets-->
</head>
<!-- END: Head -->

@yield('body')
<script src="{{ asset('dist/js/jquery.min.js') }}"></script>
<script src="{{ asset('dist/js/select2.js') }}"></script>
<script src="{{ asset('dist/js/jquery-ui.1.13.0.min.js') }}"></script>
{{-- <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" integrity="sha256-hlKLmzaRlE8SCJC1Kw8zoUbU8BxA+8kR3gseuKfMjxA=" crossorigin="anonymous"></script> --}}

@livewireScripts()
<script src="{{ asset('dist/js/sweet-alert.js') }}"></script>
<x-livewire-alert::scripts />
@stack('scripts')
</html>

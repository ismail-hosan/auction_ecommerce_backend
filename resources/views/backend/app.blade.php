<!DOCTYPE html>
<html class="loading" lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="PIXINVENT">
    <title>@yield('title')</title>
    @include('backend.partials.style')
    @vite(['resources/js/echo.js'])
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click"
    data-menu="vertical-menu-modern" data-col="">

    <!-- BEGIN: Header-->
    @include('backend.partials.header')
    <!-- END: Header-->


    <!-- BEGIN: Main Menu-->
    @include('backend.partials.sidebar')
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    @yield('content')
    <!-- END: Content-->

    {{-- <div class="sidenav-overlay"></div>
    <div class="drag-target"></div> --}}

    <!-- BEGIN: Footer-->
    @include('backend.partials.footer')
    <!--END: Footer-->
    @include('backend.partials.script')

    <script>
        // document.addEventListener('DOMContentLoaded', function() {
        //     const channel = window.Echo.private('chat.2');
        //     channel.subscribed(() => {
        //         console.log('Subscribed to auction channel: Chat 2');
        //     }).listen('.App\\Events\\MessageCustomEvent', (event) => {
        //         console.log("Message:", event);
        //         console.log(message);
        //         // Handle the message
        //     });
        // });

        document.addEventListener('DOMContentLoaded', function() {
            const channel = window.Echo.private('participant.4170705c4d6f64656c735c55736572.2');
            channel.subscribed(() => {
                console.log('Subscribed to auction notifications: participant 2');
            }).listen('.Namu\\WireChat\\Events\\NotifyParticipant', (event) => {
                console.log("Message:", event);
                console.log(message);
                // Handle the message
            });
        });
    </script>
</body>

</html>

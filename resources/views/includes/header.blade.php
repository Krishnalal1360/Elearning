<!DOCTYPE html>
<html lang="en-US">
   <head>
      <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width" />
      <meta name="csrf-token" content="{{ csrf_token() }}" />
      <title>Pharmause Testcenter</title>

      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i">
      <link type="text/css" media="all" rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}" />
      <link type="text/css" media="all" rel="stylesheet" href="{{ asset('frontend/css/calender.css') }}" />
      <link type="text/css" media="all" rel="stylesheet" href="{{ asset('frontend/style.css') }}" />
      <link type="text/css" media="all" rel="stylesheet" href="{{ asset('frontend/build/css/intlTelInput.css') }}" />
      <link type="text/css" media="all" rel="stylesheet" href="{{ asset('admin/plugins/sweet-alert2/sweetalert2.min.css') }}" />

      @yield('styles')

      <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
      <script type="text/javascript" src="{{ asset('frontend/js/bootstrap.js') }}"></script>
      <script type="text/javascript" src="{{ asset('frontend/js/calender.js') }}"></script>
      <script type="text/javascript" src="{{ asset('frontend/build/js/intlTelInput.js') }}"></script>
      <script type="text/javascript" src="{{ asset('admin/plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
   </head>
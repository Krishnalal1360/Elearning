<?php
    $url_segment = \Request::segment(1);
?>
<!DOCTYPE html>
<html>
   
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name = "viewport" content = "width=device-width, minimum-scale=1.0, maximum-scale = 1.0, user-scalable = no">
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="-1" />
     <title>@yield('title')</title>
   

    <link rel="stylesheet" href="{{asset('font-emi/css/bootstrap.css')}}" type="text/css" media="all">           
    <link rel="stylesheet" href="{{asset('font-emi/css/jquery-ui.css')}}" type="text/css" media="all">
    <link rel="stylesheet" href="{{asset('font-emi/css/owl.carousel.css')}}" type="text/css" media="all">
    <link rel="stylesheet" href="{{asset('font-emi/css/style.css?v'.time())}}" type="text/css" media="all">
    <link rel="stylesheet" href="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.css')}}" id="theme-styles">
    <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">  
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
    <link href="{{asset('admin/plugins/alertify/alertify.css?v='.time())}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('admin/fonts/fonts/font-awesome.min.css?v='.time())}}">
</head>
<body>
    
    @include('front.includepaynow.header')

    @section('header')
    @show

    @yield('content')

    @include('front.common.footer')

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{asset('font-emi/js/bootstrap.js')}}"></script>
    <script src="{{asset('font-emi/js/owl.carousel.js')}}"></script>
    <script src="{{asset('font-emi/js/jquery-ui.js')}}"></script>
    
    <script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script src="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.js')}}"></script>
    <script src="{{asset('admin/plugins/alertify/alertify.js')}}"></script>
    <script type="text/javascript" src="{{asset('front/js/axios.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin/rajorpay.js?v='.time())}}"></script>
    
    
    @include('front.common.popups.signup')
    @include('front.common.popups.signin')
    @include('front.common.popups.otp')
    @include('front.common.popups.thankyou')
    @include('front.common.popups.important')

    @section('scripts')
    @show
    @include('front.scripts.signup')
    @include('front.scripts.otp')
    @include('front.scripts.signin')
    <script>
        $('.logout').click(function() {
            localStorage.clear();
            location.href = "{{ route('front.signout') }}";
        });

        $('body').on('click', '.nav-link', function() {
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
        })

        var check = "{{Auth::guard('gens')->user()}}"; 
        $('body').on('click', '.apply', function() {
          if(check){
            $('#impModal').modal('show');
          }else{
            $('#open-signin').click();
          }
        })

        $('body').on('click', '.paynow, .paynow1', function() {
          if(check){
            window.location.href = "{{route('front.paynow.index')}}";
          }else{
            $('#open-signin').click();
          }
        })
    </script>
    
        <script type="text/javascript">
               jQuery( function() {
                 jQuery( "#slider-range-min" ).slider({
                   range: "min",
                   value: 50000,
                   min: 50000,
                   max: 500000,
                   step: 10000,
                   slide: function( event, ui ) {
                     jQuery( "#amount" ).val( ui.value );
                   }
                 });
                 jQuery( "#slider-range-min1" ).slider({
                   range: "min",
                   value: 9,
                   min: 9,
                   max: 15,
                   step: .15,
                   slide: function( event, ui ) {
                     jQuery( "#interest" ).val( ui.value );
                   }
                 });
                  jQuery( "#slider-range-min2" ).slider({
                   range: "min",
                   value: 3,
                   min: 1,
                   max: 10,
                   step: 1,
                   slide: function( event, ui ) {
                     jQuery( "#tenure" ).val( ui.value );
                   }
                 });
                 jQuery( "#amount" ).val( jQuery( "#slider-range-min" ).slider( "value" ) );
                 jQuery( "#interest" ).val( jQuery( "#slider-range-min1" ).slider( "value" ) );
                 jQuery( "#tenure" ).val( jQuery( "#slider-range-min2" ).slider( "value" ) );
 
                 var owl = jQuery('.banner-slider .owl-carousel');
                 owl.owlCarousel({
                 loop: true,
                 autoplay: true,
                 autoplay: 4000,
                 autoplayHoverPause: true,
                 dots: true,
                 nav: false,
                 items:1,
                 animateOut: 'fadeOut',
                })
                 jQuery(window).scroll(function(){
                 var scrollTop = jQuery(window).scrollTop();
                 if (scrollTop > 130) {
                     jQuery('.sticky-header .main-header').addClass('fadeInDown');
                     jQuery('.sticky-header .main-header').addClass('fixed');
                 } else {
                     jQuery('.sticky-header .main-header').removeClass('fixed');
                     jQuery('.sticky-header .main-header').removeClass('fadeInDown');
                  }
                });
              });
       </script>      
</body>
</html>

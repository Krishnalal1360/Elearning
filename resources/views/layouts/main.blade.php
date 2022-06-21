<?php
    $url_segment = \Request::segment(1);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name = "viewport" content="width=device-width">
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="-1" />
    <title>@yield('title')</title>

      <link rel="stylesheet" href="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.css')}}" id="theme-styles">
      <link href="{{asset('admin/plugins/alertify/alertify.css?v='.time())}}" rel="stylesheet" />
      <link rel="stylesheet" href="{{asset('admin/fonts/fonts/font-awesome.min.css?v='.time())}}">
    

      <link rel="stylesheet" href="{{asset('front/css/bootstrap.css')}}" type="text/css" media="all">
      <link rel="stylesheet" href="{{asset('front/css/jquery-ui.css')}}" type="text/css" media="all">
      <link rel="stylesheet" href="{{asset('front/css/owl.carousel.css')}}" type="text/css" media="all">
      <link rel="stylesheet" href="{{asset('front/css/modernizr.custom.css')}}" type="text/css" media="all">
      <link rel="stylesheet" href="{{asset('front/css/font-awesome.css')}}" type="text/css" media="all">
      <link rel="stylesheet" href="{{asset('front/css/style.css?v='.time())}}" type="text/css" media="all">

      
      <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
      {{-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"> --}}
     
</head>
<body>
    
    @include('front.common.header')

    @section('header')
    @show

    @yield('content')
   
    @include('front.common.footer')
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=loadGoogleTranslate"></script>

    <script src="{{asset('front/js/bootstrap.js?v'.time())}}"></script>
    <script src="{{asset('front/js/owl.carousel.js?v'.time())}}"></script>
    <script src="{{asset('front/js/jquery-ui.js?v'.time())}}"></script>
    <script src="{{asset('front/js/functions.js?v'.time())}}"></script>
    <script src="{{asset('front/js/popper.js?v'.time())}}"></script>
    <script src="{{asset('front/js/popper.min.js?v'.time())}}"></script>
    <!-- <script type="text/javascript" src="{{asset('front/js/axios.min.js')}}"></script> -->

    
    <script src="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.js')}}"></script>
    <script src="{{asset('admin/plugins/alertify/alertify.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin/rajorpay.js?v='.time())}}"></script>

    
<script type="text/javascript">
  function loadGoogleTranslate() {
    new google.translate.TranslateElement({includedLanguages : 'en,hi'}, 'google_element');
  }

  jQuery( function() {

      var owl = jQuery('.banner-slider .owl-carousel');
      owl.owlCarousel({
        loop: true,
        autoplay: true,
        autoplay: 4000,
        autoplayHoverPause: true,
        dots: false,
        nav: false,
        items:1,
        animateOut: 'fadeOut',
      })

      $('.customer_slider .owl-carousel').owlCarousel({
          loop:true,
          margin:0,
          autoplay: true,
          nav:false,
          items:4,
          dots: false,
          responsive:{
            0:{
            	items:1
            },
            480:{
            	items:2
            },
            767:{
            	items:3
            },
            1199:{
            	items:4
            }
          }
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

      alertify.set('notifier','position', 'top-right');
  });

  $('.logout').click(function() {
      localStorage.clear();
      location.href = "{{ route('front.signout') }}";
  });

  $('body').on('click', '.nav-link', function() {
      $('.nav-link').removeClass('active');
      $(this).addClass('active');
  });
  
  
  
  
    @php
    if(Auth::guard('gens')->user())
    {
      $dob= Auth::guard('gens')->user()->dob;
      $birthDate = date('Y-m-d', strtotime($dob));
      $age = \Carbon\Carbon::parse($birthDate)->age;
      $profile_percentage=Auth::guard('gens')->user()->profile_percentage;
      if($profile_percentage == 100)
      {
        $profile_percentage= 100;
      }else{
      $profile_percentage = '';
       }
    }else{
      $age = '';
      $profile_percentage = '';
    }
  
    @endphp
   
  var check = "{{Auth::guard('gens')->user()}}"; 
  var age ="{{$age}}";
  var profile_percentage ="{{$profile_percentage}}";
  $('body').on('click', '.apply', function() {
    if(check){
      if(profile_percentage == 100)
      {
        if(age > 18)
        {
          $('#impModal').modal('show');
        }else{
          $('#impModalage').modal('show');
          
          
        }
      }else{
        $('#impModalprofile').modal('show');
      }
     
     
    }else{
      $('#open-signin').click();
    }
  });

  $('body').on('click', '.login', function() {
      $('#open-signin').click();
  });

  $('body').on('click', '.paynow, .paynow1', function() {
    if(check){
      window.location.href = "{{route('front.paynow.index')}}";
    }else{
      localStorage.setItem("paynow", "active");
      $('#open-signin').click();
    }
  });

  $('body').on('click', '.thank', function() {
    if(localStorage.getItem("paynow")){
      localStorage.removeItem("paynow");
      window.location.href = "{{route('front.paynow.index')}}";
    }else{
      localStorage.removeItem("paynow");
      window.location.href = "{{route('front.home')}}";
    }
  });

  $('body').on('click', '.close', function() {
    if(localStorage.getItem("paynow")){
      localStorage.removeItem("paynow");
    }
  });

  var base_url = '{{ url('') }}/';

  $('.dashbrd_tggle_btn a').click(function () {
    $('.dashbord_left_panel').toggleClass('bar_only');
  });
  
  $(".dashboard_toggler").click(function(){
    $(".dashbord_left_panel ").removeClass("bar_only");
  });
  
  $( function() {
     $( "#datepicker" ).datepicker({changeYear: true});
  });

  $('body').on('click', '.make_payment', function() {
    var loanId = $(this).data('id');
    var base_url = '{{ url('') }}/'; 
    window.location.href = base_url+'get-details/'+loanId;
  })
  
  @php
  if(Auth::guard('gens')->user()){
    $homes = url('/home');
  }else{
    $homes = url('/');
  }
  @endphp
  $('body').on('click', '.link_profile,.link_myloan,.link_duepayment,.link_policy,.link_homes', function() {
    let loanId = "{{Session::get('id')}}";
    let tittle = $(this).data('title');
    let deleteloandata="{{route('front.user.loan.data.delete')}}";
    let csrf_token = "{{csrf_token()}}";
    let homes = "{{$homes}}";
    console.log(homes);
    if(loanId != ''){
          Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
          }).then((result) => {
            console.log(result);
            if (result.value == true) {
               $.ajax({
              data : {
              id:loanId, },
              url: deleteloandata,
              type: "POST",
              headers: {
              'X-CSRF-TOKEN': csrf_token,
              '_token' : csrf_token
              }, 
              success:function (data) {
                if (data.status == 200){
                  if(tittle == 'profile'){
                  window.location.href = base_url+'profile';
                  }
                  if(tittle == 'myloan'){
                  window.location.href = base_url+'my-loans';
                  }
                  if(tittle == 'duepayment'){
                  window.location.href = base_url+'due-payments';
                  }
                  if(tittle == 'policy'){
                  window.location.href = base_url+'our-policy';
                  }
                  if(tittle == 'homes'){
                  window.location.href = homes;
                  }
                }
              }, error:function (data) { 
                  
              }
            })

            }
           
          })
    }else{
      if(tittle == 'profile'){
        window.location.href = base_url+'profile';
      }
      if(tittle == 'myloan'){
        window.location.href = base_url+'my-loans';
      }
      if(tittle == 'duepayment'){
        window.location.href = base_url+'due-payments';
      }
      if(tittle == 'policy'){
        window.location.href = base_url+'our-policy';
      }
      if(tittle == 'homes'){
      window.location.href = homes;
      }
    }
    
  })

</script>
    
    @include('front.common.popups.signup')
    @include('front.common.popups.signin')
    @include('front.common.popups.otp')
    @include('front.common.popups.thankyou')
    @include('front.common.popups.important')
    @include('front.common.popups.success')
    @include('front.common.popups.error')
    @include('front.common.popups.edit_interest_rate')
    @include('front.common.popups.agerestriction')
    @include('front.common.popups.loan_submit')
    @include('front.common.popups.profilenotcompleted')
    
    

    @section('scripts')
    @show
    @include('front.scripts.signup')
    @include('front.scripts.otp')
    @include('front.scripts.signin')
    
<style type="text/css">
    body {
          top: 0px !important; 
          }

          .goog-logo-link {
              display:none !important;
          } 
              
          .goog-te-gadget {
              color: transparent !important;
          }

          .goog-te-banner-frame.skiptranslate {
          display: none !important;
          }
          #google_translate_element{width:300px;float:right;text-align:right;display:block}
          .goog-te-banner-frame.skiptranslate { display: none !important;} 
          body { top: 0px !important; }
          #goog-gt-tt{display: none !important; top: 0px !important; } 
          .goog-tooltip skiptranslate{display: none !important; top: 0px !important; } 
          .activity-root { display: hide !important;} 
          .status-message { display: hide !important;}
          .started-activity-container { display: hide !important;}
</style>
</body>
</html>

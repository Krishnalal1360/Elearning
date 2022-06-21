<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Success</title>
    <link rel="stylesheet" href="{{asset('front/css/bootstrap.css')}}" type="text/css" media="all">           
    <link rel="stylesheet" href="{{asset('front/css/jquery-ui.css')}}" type="text/css" media="all">
    <link rel="stylesheet" href="{{asset('front/css/owl.carousel.css')}}" type="text/css" media="all">
    <link rel="stylesheet" href="{{asset('front/css/style.css?v'.time())}}" type="text/css" media="all">
    <link rel="stylesheet" href="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.css')}}" id="theme-styles">
    <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">  
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
    <link href="{{asset('admin/plugins/alertify/alertify.css?v='.time())}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('admin/fonts/fonts/font-awesome.min.css?v='.time())}}">
</head>
<body>
<div class="header">
    <div class="top-header">
        <div class="container">
           <div class="quick-connect">
                <a class="btn-phone" href="+44 12345 67890"><i class="phone-icon"><img src="{{asset('front/images/phone-icon.png')}}" alt=""></i>+44 12345 67890</a>
                <a class="btn-email" href="mailto:enquiries@perpetuitycapital.com"><i class="email-icon"><img src="{{asset('front/images/email-icon.png')}}" alt=""></i>enquiries@perpetuitycapital.com</a>
           </div>            
       </div>
    </div> 
    <div class="main-header">
        <div class="container">
            <div class="row">
                <div class="col-md-2 logo-block">
                    @if(Auth::guard('gens')->user())
                    <a class="logo" href="{{route('front.home')}}">
                    @else
                    <a class="logo" href="{{route('front.landing')}}">
                    @endif
                        <img src="{{asset('front/images/logo.png')}}" alt="" class="header-logo">
                        <img src="{{asset('front/images/sticky-logo.png')}}" alt="" class="sticky-logo">
                    </a>
                </div>
                <div class="col-md-10 nav-block">
                </div>
            </div>
        </div>
    </div> 
</div>    
<div class="header sticky-header">
    <div class="top-header">
        <div class="container">
            <div class="row">
               <div class="col-lg-8 top-header-l">
                 <div class="row">
                  <div class="col-xl-3 col-lg-3 pay-online">
                    <a class="btn btn-outline-dark btn-outline" href="#">Pay Online</a>
                  </div>
                  <div class="col-xl-3 col-lg-4 m-sm-0 ml-md-0 ml-xl-5 phone-number">
                    <a class="btn-phone" href="+44 12345 67890">
                        <i class="phone-icon"><img src="{{asset('front/images/phone-icon.png')}}" alt=""></i>+44 12345 67890</a>
                  </div>
                  <div class="col-xl-5 col-lg-5 email-account">
                    <a class="btn-email" href="mailto:enquiries@perpetuitycapital.com">
                        <i class="email-icon"><img src="{{asset('front/images/email-icon.png')}}" alt=""></i>enquiries@perpetuitycapital.com</a>
                  </div>
                 </div>
               </div>
               <div class="col-lg-4 top-header-r">
               </div>
           </div>
       </div>
    </div>   
    <div class="main-header">
        <div class="container">
            <div class="row">
                <div class="col-md-2 logo-block">
                    @if(Auth::guard('gens')->user())
                      <a class="logo" href="{{route('front.home')}}">
                    @else
                      <a class="logo" href="{{route('front.landing')}}">
                    @endif
                        <img src="{{asset('front/images/logo.png')}}" alt="" class="header-logo">
                        <img src="{{asset('front/images/sticky-logo.png')}}" alt="" class="sticky-logo">
                    </a>
                </div>
                <div class="col-md-10 nav-block">
                </div>
            </div>
        </div>
    </div> 
</div>  

<!-- our product start -->
<div class="product-block success">
	<div class="container">
		<h2 style="color: green;">Email Activation Successfully</h2>
		@if(Auth::guard('gens')->user())
		<a href="{{route('front.user.profile')}}"><button type="button" class="btn btn-success btn-streach font-book mt-6 fs-14" style="float: center;">Home</button></a>
		@else
		<a href="{{route('front.home')}}"><button type="button" class="btn btn-success btn-streach font-book mt-6 fs-14" style="float: center;">Home</button></a>
		@endif
	</div>
</div>          
  

<div class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="footer-logo">
                    <a href="#">
                      <img src="{{asset('front/images/footer-logo.png')}}" alt="">
                    </a>
                </div>
                <div class="google-store-image">
                    <a href="#">
                       <img src="{{asset('front/images/google-play-image.png')}}" alt="">
                    </a>
                    <a href="#">
                       <img src="{{asset('front/images/app-store-image.png')}}" alt="">
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <h5>Company</h5>
                <ul class="footer-link">
                    <li><a class="click3" href="#product-block" data-title="#banner-bg">About Us</a></li>
                    <li><a class="click3" href="#how-it-works-block" data-title="#how-it-works-block">How it Work</a></li>
                    <li><a class="click3" href="#contact-block" data-title="#contact-block">Contact Us</a></li>                     
                    <li><a class="click3" href="#features-block" data-title="#features-block">Features</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Support</h5>
                <ul class="footer-link">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Condition</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Share With Us</h5>
                <ul class="share-us">
                    <li><a href="#"><img src="{{asset('front/images/fb-footer-icon.png')}}" alt=""></a></li>
                    <li><a href="#"><img src="{{asset('front/images/linkdin-footer-icon.png')}}" alt=""></a></li>              
                    <li><a href="#"><img src="{{asset('front/images/instragram-footer-icon.png')}}" alt=""></a></li>
                </ul>
            </div>                      
        </div>
        <div class="row">
            <div class="col-md-12">
                <p class="copyright">2021 © perpetuitycapit, All rights reserved Built with <img src="{{asset('front/images/love-icon.png')}}" alt=""> in India <small>IN</small> </p>
            </div>
        </div>
    </div>
</div>
    <!-- footer -->


</body>
    <!-- jquery start -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{asset('front/js/bootstrap.js')}}"></script>
    <script src="{{asset('front/js/owl.carousel.js')}}"></script>
    <script src="{{asset('front/js/jquery-ui.js')}}"></script>
    <script src="{{asset('front/js/function.js?v'.time())}}"></script>
    <script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script src="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.js')}}"></script>
    <script src="{{asset('admin/plugins/alertify/alertify.js')}}"></script>
    <script type="text/javascript" src="{{asset('front/js/axios.min.js')}}"></script>     
 </html>


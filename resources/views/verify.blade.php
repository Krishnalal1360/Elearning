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
   


<div class="px-4 py-5 my-5 text-center">
    <img class="d-block mx-auto mb-4" src="/docs/5.2/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57">
    <h1 class="display-5 fw-bold">Centered hero</h1>
    <div class="col-lg-6 mx-auto">
      <p class="lead mb-4">Quickly design and customize responsive mobile-first sites with Bootstrap, the world’s most popular front-end open source toolkit, featuring Sass variables and mixins, responsive grid system, extensive prebuilt components, and powerful JavaScript plugins.</p>
      <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">        
        @if($studentdata->email_verified == 0)
            <button type="button" class="btn btn-primary btn-verify  btn-lg px-4 gap-3" data-sid="{{ base64_encode(base64_encode($studentdata->id)) }}">Verify</button>
        @else
            <button type="button" class="btn btn-primary btn-verified  btn-lg px-4 gap-3">Verified</button>
        @endif
        <button type="button" class="btn btn-outline-secondary btn-lg px-4">Cancel</button>
      </div>
    </div>
  </div>         
  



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
    <script type="text/javascript">
        $('body').on('click', '.btn-verify', function (e) {
        var data;
        data = new FormData();
        data.append( 'sid', $(this).data("sid") );
             
        if (data){     
          jQuery.ajax({          
                url: "{{ route('student.email.verication.verified') }}",
                method: 'post',                 
                //data : data,
                processData: false,
                contentType: false,
                dataType: 'json',
                data : {                 
                    "sid": $(this).data("sid"), 
                    "_token": jQuery('meta[name="csrf_token"]').attr('content')
                },
                success: function(data){            
                console.log(data);  
                if(data.success == true){
                   // window.location.href = student_list;
                }else{
                    
                }        
              }
          });
        } 
           
    });
    </script>
 </html>


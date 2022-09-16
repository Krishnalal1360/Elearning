<?php
    $url_segment = \Request::segment(1);
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="profile" href="http://gmpg.org/xfn/11">
		<title>@yield('title')</title>
		<link rel="icon" href="{{ asset('admin/images/favicon.ico') }}" type="image/x-icon"/>
		<link rel="shortcut icon" type="image/x-icon" href="{{ asset('admin/images/favicon.ico') }}" />
	<!-- google fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet"> 
</head>
<body class="home">  
    @section('header')
    @show
    @yield('content')
<script type="text/javascript">
</script>
    @section('scripts')
    @show
    <style type="text/css">
		*, *::before, *::after { -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; outline: none; border: 0; }
		body { margin: 0; padding: 0; font-family: 'Roboto', sans-serif; font-size: 16px; line-height: 24px; background: #fff;}
		h2,h3,h4{margin: 0; padding: 0;font-weight: 700; color: #000; margin-bottom: 10px;}
		p{padding: 0; margin:  0 0 10px 0; font-size: 16px; color: #000; font-weight: 400; line-height: 24px;}
		.container { max-width: 1200px; width: 100%; margin: 0 auto; padding: 0 15px; position: relative; z-index: 1; }
		.eazy-electrical-main .logo{ padding: 20px 0;}
		.eazy-electrical-main .logo img{ width: 200px; }
		.eazy-electrical-block h2{font-size: 30px; margin-top: 10px; line-height: 34px;}
		.eazy-electrical-block h3{font-size: 24px; margin-top: 20px; line-height: 24px;}
		.eazy-electrical-block h4{font-size: 18px;margin-top: 16px; line-height: 24px; }
		.eazy-electrical-block h4
		.eazy-electrical-block ul{padding-left: 40px; margin: 16px 0;}
		.eazy-electrical-block ul li{font-size: 16px; line-height: 24px; list-style-type: disc;}
	</style>
</body>
</html>
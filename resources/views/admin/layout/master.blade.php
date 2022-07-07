<!doctype html>
<html lang="en" dir="ltr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">


	<!-- <link rel="icon" href="favicon.ico" type="image/x-icon"/>
		<link rel="shortcut icon" type="image/x-icon" href="favicon.ico" /> -->

	<!-- Title -->
	<title>
		@if(Auth::guard('admin')->user()->role == 1)
			Super Admin
		@else
			Admin
		@endif
	</title>
	<link rel="icon" type="image/x-icon" href="{{asset('admin/images/favicon.ico')}}">
	<link rel="stylesheet" href="{{asset('admin/fonts/fonts/font-awesome.min.css?v='.time())}}">
	<!-- Font Family-->
	<link href="https://fonts.googleapis.com/css2?family=Muli:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<!-- Custom Select -->
    <!-- Date Picker Plugin -->
   <link href="{{asset('admin/plugins/datatable/dataTables.bootstrap4.min.css?v='.time())}}" rel="stylesheet" />
   <link href="{{asset('admin/plugins/datatable/jquery.dataTables.min.css?v='.time())}}" rel="stylesheet" />
   <link href="{{asset('admin/plugins/datatable/fixedColumns.dataTables.min.css?v='.time())}}" rel="stylesheet" />   
   <link href="{{asset('admin/plugins/accordion/accordion.css?v='.time())}}" rel="stylesheet" />
   <link href="{{asset('admin/plugins/select2/select2.min.css?v='.time())}}" rel="stylesheet" />
	
	<!-- Bootstrap Css -->
	<link href="{{asset('admin/plugins/bootstrap-4.1.3/css/bootstrap.min.css?v='.time())}}" rel="stylesheet" />

	<!-- Dashboard Css -->	
	<link href="{{asset('admin/css/admin-custom.css?v='.time())}}" rel="stylesheet" />
	<link href="{{asset('admin/css/dashboard.css?v='.time())}}" rel="stylesheet" />

	<!-- Sidemenu Css -->
	<link href="{{asset('admin/plugins/toggle-sidebar/sidemenu.css?v='.time())}}" rel="stylesheet" />

	<!-- Custom scroll bar css-->
	<link href="{{asset('admin/plugins/scroll-bar/jquery.mCustomScrollbar.css?v='.time())}}" rel="stylesheet" />
	
  <!-- Responsive Tab Css -->
	<link rel="stylesheet" type="text/css" href="{{asset('admin/css/easy-responsive-tabs.css?v='.time())}} " />
	
		<!-- Color Css -->
    <link href="{{asset('admin/css/color.css?v='.time())}}" rel="stylesheet" />
    <link href="{{asset('admin/plugins/alertify/alertify.css?v='.time())}}" rel="stylesheet" />
    
</head>

<body class="app sidebar-mini">
	<div class="page">
		<div class="page-main">
			@include('admin.partial.nav-bar')
			<!-- Sidebar menu-->
			<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
			@include('admin.partial.side-bar')

			@yield('content')
		</div>

		<!--footer-->
				@include('admin.partial.footer')
			<!-- End Footer-->
	</div>
	<!-- Dashboard Core -->
	@include('admin.partial.script')
	@yield('scripts')
</body>

</html>














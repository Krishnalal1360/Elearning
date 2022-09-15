<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">

		<meta name="msapplication-TileColor" content="#0f75ff">
		<meta name="theme-color" content="#9d37f6">
		<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
		<meta name="apple-mobile-web-app-capable" content="yes">
		<meta name="mobile-web-app-capable" content="yes">
		<meta name="HandheldFriendly" content="True">
		<meta name="MobileOptimized" content="320">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<link rel="icon" href="{{ asset('admin/images/favicon.ico') }}" type="image/x-icon"/>
		<link rel="shortcut icon" type="image/x-icon" href="{{ asset('admin/images/favicon.ico') }}" />

		<!-- Title -->
		<title>Admisure Admin | Dashboard</title>
		<link rel="stylesheet" href="{{ asset('admin/fonts/fonts/font-awesome.min.css?v='.time()) }}">

		<!-- Font Family-->
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">


		<!-- Bootstrap Css -->
		<link href="{{ asset('admin/plugins/bootstrap-4.1.3/css/bootstrap.min.css?v='.time()) }}" rel="stylesheet" />

		<!-- Dashboard Css -->
		<link href="{{ asset('admin/css/dashboard.css?v='.time()) }}" rel="stylesheet" />
		<link href="{{ asset('admin/css/admin-custom.css?v='.time()) }}" rel="stylesheet" />

		<!-- Sidemenu Css -->
		<link href="{{ asset('admin/plugins/toggle-sidebar/sidemenu.css?v='.time()) }}" rel="stylesheet" />

		<!-- Custom scroll bar css-->
		<link href="{{ asset('admin/plugins/scroll-bar/jquery.mCustomScrollbar.css?v='.time()) }}" rel="stylesheet" />

		<!---Font icons-->
		<link href="{{ asset('admin/plugins/iconfonts/plugin.css?v='.time()) }}" rel="stylesheet" />

		<!--DataTable CSS-->
		<link href="{{ asset('admin/plugins/datatable/jquery.dataTables.min.css?v='.time()) }}" rel="stylesheet" />


		<!--Crop CSS-->
		  <link rel="stylesheet" href="{{ asset('admin/css/croppie.css?v='.time()) }}">

		<!--Multitselect CSS-->
		  <!-- <link rel="stylesheet" href="{{ asset('admin/css/multiselect.css') }}"> -->
		  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />
		  <!-- <link rel="stylesheet" href="https://harshniketseta.github.io/popupMultiSelect/dist/stylesheets/multiselect.min.css"> -->
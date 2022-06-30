@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
				<li class="breadcrumb-item" aria-current="page">Dashboard</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Dashboard</h1>
        
        <!-- Filter End-->
        <div class="card min-h-800">          
          <div class="card-body">
            <h2 style="text-align: center; margin-top: 50px;">Welcome To E-Learning Admin</h2>
          </div>
        </div>
        <!-- //Table -->
        <!--// MAIN BODY CONTENT -->
	</div>
</div>
@endsection
@section('scripts')
@include('admin.scripts.home')
<!-- <script type="text/javascript" src="{{asset('js/admin/home.js?v='.time())}}"></script> -->
@endsection

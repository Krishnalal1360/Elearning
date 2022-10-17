@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
				<li class="breadcrumb-item" aria-current="page">Contact Us Management</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Help Center List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5">
            <h2>Help Center List</h2>
          </div>
          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_help_center">Total No of Help Center: 0</p>
            <div class="">
              <table id="help-center-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Sent Date <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Email <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Mobile <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Subject <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Message <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th style="color: #323B4F;">Action </th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
        <!-- //Table -->
        <!--// MAIN BODY CONTENT -->
	</div>
</div>
@endsection
@section('scripts')
@include('admin.scripts.help')
@endsection
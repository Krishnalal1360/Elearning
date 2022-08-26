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
        <h1>Contact Us List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5">
            <h2>Contact Us List</h2>
          </div>
          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_contact">Total No of Contact: 0</p>
            <div class="">
              <table id="contact-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Value <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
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
@include('admin.scripts.contact')
@endsection
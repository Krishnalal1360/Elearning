@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
				<li class="breadcrumb-item" aria-current="page">Banner Management</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Banner List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5">
            <h2>Banner List</h2>
            <div class="filter-group">
              <a href="{{route('admin.banners.add')}}" ><button type="button" class="btn btn-primary add-btn add-btn-sm"><i class="fa fa-plus-circle"></i>Add Banner</button></a>
            </div>
          </div>        

          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_category">Total No of Banners: 0</p>
            <div class="">
              <table id="banners-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>                    
                    <th>Sl. No. <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Image <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Sequence <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Status <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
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
@include('admin.scripts.banner')
@endsection
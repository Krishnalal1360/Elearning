@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
				<li class="breadcrumb-item" aria-current="page">Test Series Management</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Test Series List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5"> 
            <h2>Test Series List</h2>
            <div class="filter-group">
              <a href="{{route('admin.test_series.add')}}" ><button type="button" class="btn btn-primary add-btn add-btn-sm"><i class="fa fa-plus-circle"></i>Add Test Series</button></a>
            </div>
          </div>
          <div class="card-body">
            	<input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for category or test series name..." id="name_filter" name="name_filter"/>
          </div> 

          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_test_series">Total No of Test Series: 0</p>
            <div class="">
              <table id="test-series-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Test Series Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Category Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Image <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Description <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>No Of Tests <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Subjects <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Validity <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Price <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Action </th>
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
@include('admin.scripts.test_series')
@endsection

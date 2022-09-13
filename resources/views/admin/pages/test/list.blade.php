@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" ><a href="{{route('admin.test_series.list')}}">Test Series Management</a></li>
				<li class="breadcrumb-item" aria-current="page">Test Management</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Test List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5"> 
            <h2>Test List ({{$test_series_name}})</h2>
            @if($transaction == 0)
            <div class="filter-group">
              <a href="{{route('admin.test_series.test.add', $id)}}" ><button type="button" class="btn btn-primary add-btn add-btn-sm"><i class="fa fa-plus-circle"></i>Add Test</button></a>
            </div>
            @endif
          </div>
          <div class="card-body">
            	<input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for subject or test name..." id="name_filter" name="name_filter"/>
          </div> 

          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_test">Total No of Test: 0</p>
            <div class="">
              <table id="test-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Test Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Subject Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Test Duration <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>No Of Test Questions <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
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
@include('admin.scripts.test')
<script type="text/javascript">
  var testSeriesId = "{{$id}}";
</script>
@endsection

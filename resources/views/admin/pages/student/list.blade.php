@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
				<li class="breadcrumb-item" aria-current="page">Students</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Students</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5">
            <h2>Students</h2>
            <div class="filter-group">
              <a href="{{route('admin.student.add')}}" ><button type="button" class="btn btn-primary add-btn add-btn-sm"><i class="fa fa-plus-circle"></i>Add Student</button></a>
            </div>
          </div>
          <div class="card-body">
            	<input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for student name or phone..." id="name_filter" name="name_filter"/>
          </div> 

          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_batch">Total No of Student: 0</p>
            <div class="">
              <table id="student-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Name<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Phone<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Email<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Category<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Standard/Class<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Degree Type<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Collage Name<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Registration Date<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Status<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th style="color: #323B4F;">Action</th>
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
@include('admin.scripts.student')
@endsection

@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
				<li class="breadcrumb-item" aria-current="page">Study Material Management</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Study Material List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5"> 
            <h2>Study material List</h2>
            <div class="filter-group">
              <a href="{{route('admin.studymaterial.add')}}" ><button type="button" class="btn btn-primary add-btn add-btn-sm"><i class="fa fa-plus-circle"></i>Add Study material</button></a>
            </div>
          </div> 
          <div class="card">
            <div class="card-body">
              <div class="form-row filter-row">
                  <div class="form-group col-md-3">
                    <select  id="category_filter" name="category_filter" data-id="1" class="form-control input-sm search_filter filters select_category">
                      <option value="" selected>Select Category</option>
                      @if($category)
                        @foreach($category as $cat)
                          <option value="{{$cat->id}}">{{$cat->name}}</option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <select  id="batch_filter" name="batch_filter"  data-id="1" class="form-control input-sm search_filter filters select_batch">
                      <option value="" selected>Select Batch</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <select  id="subject_filter" name="subject_filter"  class="form-control input-sm search_filter filters select_subject">
                      <option value="" selected>Select Subject</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <select  id="chapter_filter" name="chapter_filter" class="form-control input-sm search_filter">
                      <option value="" selected>Select Chapter</option>
                    </select>
                  </div>
                  <div class="form-group col-md-2">
                    <select  id="class_filter" name="class_filter" class="form-control input-sm search_filter">
                      <option value="" selected>Select Class</option>
                    </select>
                  </div>
                </div>
            </div>
          </div> 
          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_class">Total No of Study material: 0</p>
            <div class="">
              <table id="studymaterial-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Sl. No. <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Category <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Batch <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Subject <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Chapter <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Class <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Pdf link <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Youtube link <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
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
@include('admin.scripts.studymaterial')
@endsection

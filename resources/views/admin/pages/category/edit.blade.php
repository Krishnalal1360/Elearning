@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.category.list')}}">Category Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Category Edit</li>
						</ol>
					</div>
            <h1>Edit Category</h1>
            <!-- Edit category -->
            <form id="category_edit_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input cat_name" placeholder="Category Name" value="{{$category->name}}" />
                    <p class="text-danger name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="js-ExamType form-control form_input">
                      <option value="1" @if($category->is_active == 1){{'selected'}}@endif>Active</option>
                      <option value="0" @if($category->is_active == 0){{'selected'}}@endif>Inactive</option>
                    </select>
                  </div>

                  <input type="hidden" name="edit_id" value="{{$category->id}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger category_edit_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_category">Update</button>
                    <a href="{{route('admin.category.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                  </div>

              </div>
            </div>
            </div>
            <!-- //Edit Category -->
            <!--// MAIN BODY CONTENT -->
		</div>
	</div>
@endsection
@section('scripts')
@include('admin.scripts.category')
<!-- <script type="text/javascript" src="{{asset('js/admin/category.js?v='.time())}}"></script> -->
@endsection
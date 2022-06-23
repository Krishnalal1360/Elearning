@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.batch.list')}}">Batch Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Batch Add</li>
						</ol>
					</div>
            <h1>Add Batch</h1>
            <!-- Add batch -->
            <form id="batch_add_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category_type_id" class="js-ExamType form-control form_input">
                      <option value="">Select Category</option>
                      @if($category)
                        @foreach($category as $category)
                          <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                      @endif
                    </select>
                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="batch_id" class="form-label">Batch <span class="text-danger">*</span></label>
                    <select name="batch_id" class="js-ExamType form-control form_input">
                      <option value="">Select Category</option>
                      @if($category)
                        @foreach($category as $category)
                          <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                      @endif
                    </select>
                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Batch Name <span class="text-danger">*</span></label>
                    <input type="text" name="batch_name" class="form-control form_input" placeholder="Batch Name"/>
                    <p class="text-danger batch_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-12">
                    <label for="batchName" class="form-label">Batch Description <span class="text-danger">*</span></label>
                    <textarea name="batch_desc" class="form-control form_input"></textarea>
                    <p class="text-danger batch_desc" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="text" name="start_date" class="form-control form_input" placeholder="DD-MM-YYYY" id="start_date" />
                    <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="text" name="end_date" class="form-control form_input" placeholder="DD-MM-YYYY" id="end_date" />
                    <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="text" name="price" class="form-control form_input price" placeholder="price" />
                    <p class="text-danger price" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="col-lg-6">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="package-image">
                          <label for="" class="form-label">Add Image</label>
                          <div class="row">
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <label class="img-wrapper" for="logo_upload">
                                  <img src="{{asset('admin/images/no-picture.png')}}" alt=""/>
                                  <input type="file" class="d-none " name="avatar" id="logo_upload">
                                </label>
                              </div>
                            </div>
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <h6 class="img-title">
                                  Please add proper image
                                </h6>
                                <p class="img-size-desc">
                                  Recommended Size: 250px to 250px.
                                </p>
                                <p class="img-size-desc">
                                  Supported Formats: JPG, JPEG, PNG.
                                </p>
                              </div>
                            </div>
                          </div>
                          <p class="text-danger add_image" style="font-style: italic; font-size: small;"></p>
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="test-footer col-lg-12">
                    <p class="text-danger batch_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 add_brand">Create</button>
                    <a href="{{route('admin.batch.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                  </div>

              </div>
            </div>
            </div>
            <!-- //Add test practice set -->
            <!--// MAIN BODY CONTENT -->
		</div>
	</div>
@endsection
@section('scripts')
<script type="text/javascript" src="{{asset('js/admin/batch.js?v='.time())}}"></script>
@endsection
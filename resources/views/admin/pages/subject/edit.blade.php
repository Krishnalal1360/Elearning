@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.subject.list')}}">Subject Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Subject Edit</li>
						</ol>
					</div>
            <h1>Edit Subject</h1>
            <!-- Edit subject -->
            <form id="subject_edit_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Batch Name <span class="text-danger">*</span></label>
                    <select name="batch_name" class="js-ExamType form-control form_input">
                      <option value="">Select Batch</option>
                      @foreach($batch as $val)
                        <option value="{{$val->id}}" @if($val->id == $subject->batch_id){{'selected'}}@endif>{{$val->batch_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger batch_name" style="font-style: italic; font-size: small;"></p>
                  </div>
                  
                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input sub_name" placeholder="Subject Name" value="{{$subject->subject_name}}" />
                    <p class="text-danger name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="js-ExamType form-control form_input">
                      <option value="1" @if(1 == $subject->is_active){{'selected'}}@endif>Active</option>
                      <option value="0" @if(0 == $subject->is_active){{'selected'}}@endif>Inactive</option>
                    </select>
                  </div>

                  <div class="col-lg-6">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="package-image">
                          <label for="" class="form-label">Edit Image (click the box for select image)</label>
                          <div class="row">
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <label class="img-wrapper" for="logo_upload">
                                  @if($subject->subject_image == '')
                                  <img src="{{asset('admin/images/no-picture.png')}}" alt=""/>
                                  @else
                                  <img src="{{asset('admin/images/subject/thumbnail')}}/{{$subject->subject_image}}" alt=""/>
                                  @endif
                                  <input type="file" class="d-none " name="subject_image" id="logo_upload">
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

                  <input type="hidden" name="edit_id" value="{{$subject->id}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger subject_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_subject">Update</button>
                    <a href="{{route('admin.subject.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
@include('admin.scripts.subject')
@endsection
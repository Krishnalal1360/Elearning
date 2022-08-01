@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.banners.list')}}">Category Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Category Edit</li>
						</ol>
					</div>
            <h1>Edit Category</h1>
            <!-- Edit category -->
            <form id="banner_edit_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-6">
                    <label for="sequence_number" class="form-label">Sequence Number <span class="text-danger">*</span></label>
                    <input type="number" name="sequence_number" id="sequence_number" class="form-control form_input cat_name" placeholder="Enter sequence number" min="{{$banners->banner_sequence}}" value="{{ $banners->banner_sequence }}" />
                    <p class="text-danger sequence_number" style="font-style: italic; font-size: small;"></p>
                  </div>                  
                  <div class="form-group col-lg-6">
                    <label for="image_status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="image_status" id="image_status" class="js-ExamType form-control form_input">
                      <option @if($banners->is_active == 1) selected="selected" @endif value="1">Active</option>
                      <option @if($banners->is_active == 0) selected="selected" @endif value="0">Inactive</option>
                    </select>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="banner_image" class="form-label">Upload Image <span class="text-danger">*</span></label>
                    @if($banners->banner_image == '')
                      <img src="{{asset('admin/images/no-picture.png')}}" alt=""/>
                    @else
                      <img src="{{url('storage/banner_image')}}/{{$banners->banner_image}}" alt=""/>
                    @endif
                    <input type="file" accept=".jpg, .jpeg, .png"  name="banner_image" id="banner_image" class="form-control form_input" placeholder="Upload banner image here..." />
                    <p class="text-danger banner_image" style="font-style: italic; font-size: small;"></p>
                  </div>
                  

                  <input type="hidden" name="edit_id" value="{{$banners->id}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger banner_edit_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_banner">Update</button>
                    <a href="{{route('admin.banners.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
@include('admin.scripts.banner')
@endsection
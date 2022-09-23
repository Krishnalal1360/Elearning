@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.studymaterial.list')}}">Study material Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Study material Add</li>
						</ol>
					</div>
            <h1>Add Study material</h1>
            <!-- Add class -->
            <form id="study_material_form_add_frm" enctype="multipart/form-data">
            <div class="card">
              <div class="card-body">
                <div class="row">

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <select name="category_name" id="category_name"  class="js-ExamType form-control form_input select_category">
                      <option value="">Select Category</option>
                      @foreach($category as $val)
                        <option value="{{$val->id}}">{{$val->name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger category_name" style="font-style: italic; font-size: small;"></p>
                  </div>


                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Batch Name <span class="text-danger">*</span></label>
                    <select name="batch_name" id="batch_name" class="js-ExamType form-control form_input select_batch">
                      <option value="">Select Batch</option>                      
                    </select>
                    <p class="text-danger batch_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <select name="subject_name" class="js-ExamType form-control form_input select_subject" id="subject_name">
                      <option value="">Select Subject</option>
                    </select>
                    <p class="text-danger subject_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Chapter Name <span class="text-danger">*</span></label>
                    <select name="chapter_name" class="js-ExamType form-control form_input select_chapter" id="chapter_name">
                      <option value="">Select Chapter</option>
                    </select>
                    <p class="text-danger chapter_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Class Name <span class="text-danger">*</span></label>
                    <select name="class_name" class="js-ExamType form-control form_input select_chapter" id="class_name">
                      <option value="">Select Class</option>
                    </select>
                    <p class="text-danger class_name" style="font-style: italic; font-size: small;"></p>
                  </div> 
                  <div class="form-group col-lg-4">
                    <label for="pdf_file" class="form-label">Pdf Link (Only Google Drive Link)<span class="text-danger">*</span></label>
                    <input type="text" name="pdf_link" id="pdf_link" class="form-control form_input" placeholder="Upload Pdf Link Here..." />
                    <p class="text-danger pdf_link" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <!-- <div class="form-group col-lg-4">
                    <label for="pdf_file" class="form-label">Upload Pdf <span class="text-danger">*</span></label>
                    <input type="file" accept="application/pdf"  name="pdf_file" id="pdf_file" class="form-control form_input" placeholder="Upload Pdf here..." />
                    <p class="text-danger pdf_file" style="font-style: italic; font-size: small;"></p>
                  </div> -->
                 

                  <div class="form-group col-lg-4">
                    <label for="youtube_link" class="form-label">Youtube Link <span class="text-danger">*</span></label>
                    <input type="text" name="youtube_link" id="youtube_link" class="form-control form_input" placeholder="Class Join Link"/>
                    <p class="text-danger youtube_link" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="js-ExamType form-control form_input">
                      <option value="1">Active</option>
                      <option value="0">Inactive</option>
                    </select>
                    <p class="text-danger status" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <input type="hidden" name="edit_id" id="edit_id" value="0">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger studymaterial_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <p id="success_msg" style="display: none;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 add_study_material">Create</button>
                    <a href="{{route('admin.studymaterial.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
@include('admin.scripts.studymaterial')
@endsection
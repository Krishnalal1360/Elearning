@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.studymaterial.list')}}">Study material Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Study material Edit</li>
						</ol>
					</div>
            <h1>Edit Study material</h1>
            <!-- Edit class -->
            <form id="study_material_form_add_frm" enctype="multipart/form-data">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <select name="category_name" id="category_name"  class="js-ExamType form-control form_input select_category">
                      <option value="">Select Category</option>
                      @foreach($category as $val)
                        <option value="{{$val->id}}" @if($val->id == $studymaterial->category_id){{'selected'}}@endif >{{$val->name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger category_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Batch Name <span class="text-danger">*</span></label>
                    <select name="batch_name" id="batch_name" class="js-ExamType form-control form_input select_batch">
                      <option value="">Select Batch</option>
                      @foreach($batch as $val)
                        <option value="{{$val->id}}" @if($val->id == $studymaterial->batch_id){{'selected'}}@endif>{{$val->batch_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger batch_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <select name="subject_name" class="js-ExamType form-control form_input select_subject" id="subject_name">
                      <option value="">Select Subject</option>
                      @foreach($subject as $val)
                        <option value="{{$val->id}}" @if($val->id == $studymaterial->subject_id){{'selected'}}@endif>{{$val->subject_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger subject_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Chapter Name <span class="text-danger">*</span></label>
                    <select name="chapter_name" class="js-ExamType form-control form_input select_chapter" id="chapter_name">
                      <option value="">Select Chapter</option>
                      @foreach($chapter as $val)
                        <option value="{{$val->id}}" @if($val->id == $studymaterial->chapter_id){{'selected'}}@endif>{{$val->chapter_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger chapter_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Class Name <span class="text-danger">*</span></label>
                    <select name="class_name" class="js-ExamType form-control form_input select_chapter" id="class_name">
                      <option value="">Select Class</option>
                       @foreach($class as $val)
                        <option value="{{$val->id}}" @if($val->id == $studymaterial->class_id){{'selected'}}@endif>{{$val->class_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger class_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="youtube_link" class="form-label">Pdf Link (Only Google Drive Link) <span class="text-danger">*</span></label>
                    <input type="text" name="pdf_link" id="pdf_link" class="form-control form_input" placeholder="Upload Pdf Link Here..." value="{{ $studymaterial->pdf_file}}" />
                    <p class="text-danger pdf_link" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <!-- <div class="form-group col-lg-4">
                    <label for="pdf_file" class="form-label">Upload Pdf <span class="text-danger">*</span></label>
                    <input type="file" accept="application/pdf"  name="pdf_file" id="pdf_file" class="form-control form_input" placeholder="Upload Pdf here..."  />
                    <p class="text-danger pdf_file" style="font-style: italic; font-size: small;"></p>
                    @if($studymaterial->pdf_file !='')                    
                    <div class="mt-2"> 
                      <label for="pdf_file" class="form-label">View Uploaded Pdf</label>
                      <a href="{{ asset('admin/images/studymaterials_pdf').'/'.$studymaterial->pdf_file  }}" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
                    </div>
                    @endif
                    
                  </div> -->
                 

                  <div class="form-group col-lg-4">
                    <label for="youtube_link" class="form-label">Youtube Link <span class="text-danger">*</span></label>
                    <input type="text" name="youtube_link" id="youtube_link" class="form-control form_input" placeholder="Class Join Link" value="{{ $studymaterial->youtube_link}}" />
                    <p class="text-danger youtube_link" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status"  class="js-ExamType form-control form_input">
                      <option value="1" @if(1 == $studymaterial->is_active){{'selected'}}@endif>Active</option>
                      <option value="0" @if(0 == $studymaterial->is_active){{'selected'}}@endif>Inactive</option>
                    </select>
                    <p class="text-danger status" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <input type="hidden" id="edit_id" name="edit_id" value="{{$studymaterial->id}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger studymaterial_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_study_material">Update</button>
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
@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.subject.list')}}">Subject Management</a></li>
              <li class="breadcrumb-item" ><a href="{{route('admin.subject.chapter.list', $id)}}">Chapter Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Chapter Add</li>
						</ol>
					</div>
            <h1>Chapter Add</h1>
            <!-- Add Chapter -->
            <form id="chapter_add_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <input type="text" name="subject_name" class="form-control form_input" placeholder="Subject Name" value="{{$subject->subject_name}}" readonly />
                    <p class="text-danger subject_name" style="font-style: italic; font-size: small;"></p>
                    <input type="hidden" name="subject_id" value="{{$id}}">
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Chapter Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input chap_name" placeholder="Chapter Name"/>
                    <p class="text-danger name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <input type="hidden" name="edit_id" value="0">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger chapter_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 add_chapter">Create</button>
                    <a href="{{route('admin.subject.chapter.list', $id)}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
@include('admin.scripts.chapter')
<script type="text/javascript">
  var chapter_list = "{{route('admin.subject.chapter.list', $id)}}";
  var subjectid = "{{$id}}";
</script>
@endsection
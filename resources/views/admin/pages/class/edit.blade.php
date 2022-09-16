@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.class.list')}}">Class Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Class Edit</li>
						</ol>
					</div>
            <h1>Edit Class</h1>
            <!-- Edit class -->
            <form id="class_edit_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Batch Name <span class="text-danger">*</span></label>
                    <select name="batch_name" class="js-ExamType form-control form_input select_batch">
                      <option value="">Select Batch</option>
                      @foreach($batch as $val)
                        <option value="{{$val->id}}" @if($val->id == $class->batch_id){{'selected'}}@endif>{{$val->batch_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger batch_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <select name="subject_name" class="js-ExamType form-control form_input select_subject" id="subject_name">
                      <option value="">Select Subject</option>
                      @foreach($subject as $val)
                        <option value="{{$val->id}}" @if($val->id == $class->subject_id){{'selected'}}@endif>{{$val->subject_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger subject_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Chapter Name <span class="text-danger">*</span></label>
                    <select name="chapter_name" class="js-ExamType form-control form_input select_chapter" id="chapter_name">
                      <option value="">Select Chapter</option>
                      @foreach($chapter as $val)
                        <option value="{{$val->id}}" @if($val->id == $class->chapter_id){{'selected'}}@endif>{{$val->chapter_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger chapter_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Class Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input class_name" placeholder="Class Name" value="{{$class->class_name}}" />
                    <p class="text-danger name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Class Date Time <span class="text-danger">*</span></label>
                    <input type="text" name="class_date_time" class="form-control form_input class_date" placeholder="DD-MM-YYYY HH:MM" id="class_date_time_edit" value="{{date('d-m-Y H:i', strtotime($class->class_date_time))}}" />
                    <p class="text-danger class_date_time" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Class Join Link <span class="text-danger">*</span></label>
                    <input type="text" name="class_join_link" class="form-control form_input" placeholder="Class Join Link" value="{{$class->class_link}}" />
                    <p class="text-danger class_join_link" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="js-ExamType form-control form_input">
                      <option value="1" @if(1 == $class->is_active){{'selected'}}@endif>Active</option>
                      <option value="0" @if(0 == $class->is_active){{'selected'}}@endif>Inactive</option>
                    </select>
                  </div>

                  <input type="hidden" name="edit_id" value="{{$class->id}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger class_edit_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_class">Update</button>
                    <a href="{{route('admin.class.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
<script type="text/javascript">
  var batchstart = "{{date('Y-m-d', strtotime($select_batch->start_date))}}";
  var batchend = "{{date('Y-m-d', strtotime($select_batch->end_date))}}";
  $(document).ready(function() {
    var start = "{{$select_batch->start_date}}";
    var end = "{{$select_batch->end_date}}";
    $("#class_date_time_edit").datetimepicker({ 
      format: 'd-m-Y H:i',
      minDate: start, 
      maxDate: end, 
      step:1,
      changeMonth: true,
      changeYear: true,
      todayHighlight: true,
    });
  })
  // $(document).ready(function() {
  //   $('.xdsoft_prev').hide();
  // })
</script>
@include('admin.scripts.class')
@endsection
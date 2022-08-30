@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.test_series.list')}}">Test Series Management</a></li>
              <li class="breadcrumb-item" ><a href="{{route('admin.test_series.test.list', $test_id)}}">Test Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Test Edit</li>
						</ol>
					</div>
            <h1>Edit Test ({{$test->getTestSeries->test_series_name}})</h1>
            <!-- Edit Test -->
            <form id="test_edit_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <select name="subject" class="js-ExamType form-control form_input">
                      <option value="">Select Subject</option>
                      @foreach($subject as $val)
                        <option value="{{$val->id}}" @if($test->test_series_subject_id == $val->id){{'selected'}}@endif>{{$val->all_subject_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger subject" style="font-style: italic; font-size: small;"></p>
                    <input type="hidden" name="test_series_id" value="{{$test_id}}">
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Test Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input test_name" placeholder="Test Name" value="{{$test->test_name}}" />
                    <p class="text-danger name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Test Duration (In Munites)<span class="text-danger">*</span></label>
                    <input type="text" name="test_duration" class="form-control form_input test_duration1" placeholder="Test Duration" value="{{$test->test_duration}}"/>
                    <p class="text-danger test_duration" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Test Questions Number<span class="text-danger">*</span></label>
                    <input type="text" name="test_questions_number" class="form-control form_input test_questions_number1" placeholder="No Of Test Question" value="{{$test->no_of_questions}}"/>
                    <p class="text-danger test_questions_number" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <input type="hidden" name="edit_id" value="{{$test->id}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger test_edit_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_test">Update</button>
                    <a href="{{route('admin.test_series.test.list', $test_id)}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
@include('admin.scripts.test')
<script type="text/javascript">
  var test_list = "{{route('admin.test_series.test.list', $test_id)}}";
  var testSeriesId = "{{$test_id}}";
</script>
@endsection
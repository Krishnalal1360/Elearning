@extends('admin.layout.master')
<style>
.ckeditorhtml ul{
	list-style-type: disc !important;
}
.ckeditorhtml  li{
	display: list-item !important;
  text-align: initial !important;
}
.ckeditorhtml ol{
  list-style-type: decimal !important;
}

</style>
@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" ><a href="{{route('admin.test_series.list')}}">Test Series Management</a></li>
        <li class="breadcrumb-item" ><a href="{{route('admin.test_series.test.list', base64_encode($test_series_id))}}">Test Management</a></li>
        <li class="breadcrumb-item" ><a href="{{route('admin.test_series.test.question.list', $test_id)}}">Question Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Question Details</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Question Details ({{$test_name}})</h2>
          <div class="filter-group">
            <a href="{{route('admin.test_series.test.question.edit', base64_encode($question->id))}}"><button class="btn edit-btn fs-14"><i class="fa fa-pencil"></i> Edit</button></a>
          </div>
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6 ">
                <ul class="details-list">
                  @if($question->ckeditor_image != NULL)
                  <li>
                    <label>Image:</label>
                    <img src="{{asset('admin/question/ckeditor_image')}}/{{$question->ckeditor_image}}" height=100px weight=100px>
                  </li>
                  @endif
                  <li>
                    <label>Question:</label>
                    <!-- <span class="ckeditorhtml">{!! html_entity_decode($question->questions) !!}</span> -->
                    <span>{!!$question->questions!!}</span>
                  </li>
                  <li>
                    <label>Option 1:</label>
                    <span>{!!$question->getAnswer->option1!!}</span>
                  </li> 
                  <li>
                    <label>Option 2:</label>
                    <span>{!!$question->getAnswer->option2!!}</span>
                  </li> 
                  <li>
                    <label>Option 3:</label>
                    <span>{!!$question->getAnswer->option3!!}</span>
                  </li> 
                  <li>
                    <label>Option 4:</label>
                    <span>{!!$question->getAnswer->option4!!}</span>
                  </li> 
                  <li>
                    <label>Correct Answer:</label>
                    <span>
                      @if($question->getAnswer->answer == 1)
                        {!!$question->getAnswer->option1!!}
                      @elseif($question->getAnswer->answer == 2)
                        {!!$question->getAnswer->option2!!}
                      @elseif($question->getAnswer->answer == 3)
                        {!!$question->getAnswer->option3!!}
                      @else
                        {!!$question->getAnswer->option4!!}
                      @endif
                    </span>
                  </li>               
                </ul>
              </div>
            </div>
          </div>

          <div class="test-footer">
            <a href="{{route('admin.test_series.test.question.list', $test_id)}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
<script type="text/javascript">
  var testid = "{{$test_id}}";
</script>
@endsection
@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" ><a href="{{route('admin.test_series.list')}}">Test Series Management</a></li>
        <li class="breadcrumb-item" ><a href="{{route('admin.test_series.test.list', $test_series_id)}}">Test Management</a></li>
				<li class="breadcrumb-item" aria-current="page">Question Management</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Question List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5"> 
            <h2>Question List ({{$test_name}})</h2>
            @if($transaction == 0)
            <div class="filter-group">
              <a href="{{route('admin.test_series.test.question.add', $test_id)}}" class="add_ques"><button type="button" class="btn btn-primary add-btn add-btn-sm"><i class="fa fa-plus-circle"></i>Add Question</button></a>
            </div>
            @endif
          </div>
          <div class="card-body">
            	<input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for question name..." id="name_filter" name="name_filter"/>
          </div> 

          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_question">Total No of Question: 0</p>
            <div class="">
              <table id="question-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Question <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th style="color: #323B4F;">Action </th>
                  </tr>
                </thead>
                
              </table>
            </div>
          </div>
        </div>
        <!-- //Table -->
        <!--// MAIN BODY CONTENT -->
	</div>
</div>
@endsection
@section('scripts')
@include('admin.scripts.question')
<script type="text/javascript">
  var testId = "{{$test_id}}";
  var test_question_count = "{{$test_question_count}}";
  var question_count = "{{$question_count}}";
  $( document ).ready(function() {
    if(question_count == test_question_count) {
      $('.add_ques').hide();
    } else {
      $('.add_ques').show();
    }
  });
</script>
@endsection

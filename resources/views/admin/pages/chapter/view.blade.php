@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" ><a href="{{route('admin.subject.list')}}">Subject Management</a></li>
        <li class="breadcrumb-item" aria-current="page"><a href="{{route('admin.subject.chapter.list', $subject_id)}}">Chapter Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Chapter View</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Chapter Details</h2>
          <!-- @if($transaction == 0) -->
          <div class="filter-group">
            <a href="{{route('admin.subject.chapter.edit', base64_encode($chapter->id))}}"><button class="btn edit-btn fs-14"><i class="fa fa-pencil"></i> Edit</button></a>
          </div>
          <!-- @endif -->
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6">
                <ul class="details-list">
                  <li>
                    <label>Chapter Name:</label>
                    <span>{{$chapter->chapter_name}}</span>
                  </li>
                  <li>
                    <label>Subject Name:</label>
                    <span>{{$chapter->getSubject->subject_name}}</span>
                  </li>               
                </ul>
              </div>
            </div>
          </div>

          <div class="test-footer">
            <a href="{{route('admin.subject.chapter.list', $subject_id)}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
<script type="text/javascript">
  var subjectid = "{{$subject_id}}";
</script>
@endsection
@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" aria-current="page"><a href="{{route('admin.subject.list')}}">Subject Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Subject View</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Subject Details</h2>
          <!-- @if($transaction == 0) -->
          <div class="filter-group">
            <a href="{{route('admin.subject.edit', base64_encode($subject->id))}}"><button class="btn edit-btn fs-14"><i class="fa fa-pencil"></i> Edit</button></a>
          </div>
          <!-- @endif -->
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6">
                <ul class="details-list">
                  <li>
                    <label>Batch Name:</label>
                    <span>{{$subject->getBatch->batch_name}}</span>
                  </li>
                  <li>
                    <label>Subject Name:</label>
                    <span>{{$subject->subject_name}}</span>
                  </li>
                  <li>
                    <label>Status:</label>
                    <span>
                      @if($subject->is_active == 1)
                        Active
                      @else
                        Inactive
                      @endif
                    </span>
                  </li>
                  <li>
                    <label>Image:</label>
                    <span>
                      @if($subject->subject_image != '')
                        <img src="{{asset('admin/images/subject/thumbnail')}}/{{$subject->subject_image}}">
                      @else
                        <img src="{{asset('admin/images/no-image.png')}}" height='40px' weight='40px'>
                      @endif
                    </span>
                  </li>               
                </ul>
              </div>
            </div>
          </div>

          <div class="test-footer">
            <a href="{{route('admin.subject.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
@endsection
@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" aria-current="page"><a href="{{route('admin.help.list')}}">Contact Us Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Help Center View</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Help Center Details</h2>
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6">
                <ul class="details-list">
                  <li>
                    <label>Name:</label>
                    <span>{{$help->name}}</span>
                  </li>
                  <li>
                    <label>Email:</label>
                    <span>{{$help->email}}</span>
                  </li>
                  <li>
                    <label>Mobile:</label>
                    <span>+91-{{$help->mobile}}</span>
                  </li>
                  <li>
                    <label>Subject:</label>
                    <span>{{$help->subject}}</span>
                  </li>
                  <li>
                    <label>Message:</label>
                    <span>{{$help->message}}</span>
                  </li>
                  <li>
                    <label>Sent Message:</label>
                    <span>{{date('Y-m-d', strtotime($help->created_at))}}</span>
                  </li>             
                </ul>
              </div>
            </div>
          </div>

          <div class="test-footer">
            <a href="{{route('admin.help.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
@endsection
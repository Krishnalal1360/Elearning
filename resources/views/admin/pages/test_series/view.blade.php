@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" aria-current="page"><a href="{{route('admin.test_series.list')}}">Test Series Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Test Series View</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Test Series Details</h2>
          @if($transaction == 0)
          <div class="filter-group">
            <a href="{{route('admin.test_series.edit', base64_encode($test_series->id))}}"><button class="btn edit-btn fs-14"><i class="fa fa-pencil"></i> Edit</button></a>
          </div>
          @endif
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6">
                <ul class="details-list">
                  <li>
                    <label>Test Series Name:</label>
                    <span>{{$test_series->test_series_name}}</span>
                  </li>
                  <li>
                    <label>Category:</label>
                    <span>{{$test_series->name}}</span>
                  </li>
                  <li>
                    <label>Subjects:</label>
                    <span>{{$test_series->subjects}}</span>
                  </li>
                  <li>
                    <label>Test Series Decription:</label>
                    <span>{{$test_series->test_series_description}}</span>
                  </li>
                  <li>
                    <label>Validity:</label>
                    <span>{{date('d-m-Y', strtotime($test_series->validity))}}</span>
                  </li>
                  <li>
                    <label>No Of Test:</label>
                    <span>{{$test_series->no_of_test}}</span>
                  </li>
                  <li>
                    <label>Maximum Test Attempt:</label>
                    <span>{{$test_series->max_test_attempt}}</span>
                  </li>
                  @if($test_series->paid_type == 0)
                  <li>
                    <label>Price:</label>
                    <span>Free</span>
                  </li>
                  @else
                  <li>
                    <label>Price:</label>
                    <span>{{$test_series->test_series_price}}</span>
                  </li>
                  @if($test_series->test_series_discount_price > 0)
                  <li>
                    <label>Discount Price:</label>
                    <span>{{$test_series->test_series_discount_price}}</span>
                  </li>
                  @endif
                  @endif
                  <li>
                    <label>Status:</label>
                    <span>
                      @if($test_series->is_active == 1)
                        Active
                      @else
                        Inactive
                      @endif
                    </span>
                  </li>               
                </ul>
              </div>
            </div>
          </div>

          <div class="test-footer">
            <a href="{{route('admin.test_series.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
@endsection
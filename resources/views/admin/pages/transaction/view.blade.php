@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" aria-current="page"><a href="{{route('admin.transaction.list')}}">Transaction Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Transaction View</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Transaction Details</h2>
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6">
                <ul class="details-list">
                  <li>
                    <label>Transaction Id:</label>
                    <span>{{$transaction->transaction_id}}</span>
                  </li>
                  <li>
                    <label>Student Name:</label>
                    <span>{{$transaction->getStudent->full_name}}</span>
                  </li>
                  <li>
                    <label>Email:</label>
                    <span>{{$transaction->getStudent->email}}</span>
                  </li>
                  <li>
                    <label>Phone Number:</label>
                    <span>{{$transaction->getStudent->mobile}}</span>
                  </li>
                  @if($transaction->product_type == 1)
                  <li>
                    <label>Batch Name:</label>
                    <span>{{$transaction->getBatch->batch_name}}</span>
                  </li>
                  <li>
                    <label>Start Date:</label>
                    <span>{{date('d-m-Y', strtotime($transaction->getBatch->start_date))}}</span>
                  </li>
                  <li>
                    <label>End Date:</label>
                    <span>{{date('d-m-Y', strtotime($transaction->getBatch->end_date))}}</span>
                  </li>
                  @else
                  <li>
                    <label>Test Series Name:</label>
                    <span>{{$transaction->getTestSeries->test_series_name}}</span>
                  </li>
                  <li>
                    <label>Start Date:</label>
                    <span>{{date('d-m-Y', strtotime($transaction->getTestSeries->start_date))}}</span>
                  </li>
                  <li>
                    <label>End Date:</label>
                    <span>{{date('d-m-Y', strtotime($transaction->getTestSeries->end_date))}}</span>
                  </li>
                  @endif
                  <li>
                    <label>Subscription Date:</label>
                    <span>{{date('d-m-Y', strtotime($transaction->paid_date))}}</span>
                  </li>
                  @if($transaction->paid_type == 1)
                  <li>
                    <label>Expiration Date:</label>
                    <span>{{date('d-m-Y', strtotime($transaction->expiry_date))}}</span>
                  </li>
                  <li>
                    <label>Amount Paid:</label>
                    <span>{{$transaction->paid_amount}} /-</span>
                  </li>
                  <li>
                    <label>Subscription Type:</label>
                    @if($transaction->subscription_type == 1)
                      <span>Monthly</span>
                    @elseif($transaction->subscription_type == 2)
                      <span>Half Yearly</span>
                    @else
                      <span>Annual</span>
                    @endif
                  </li>
                  <li>
                    <label>Subscription Mode:</label>
                    @if($transaction->subscription_mode == 1)
                      <span>Live</span>
                    @elseif($transaction->subscription_mode == 2)
                      <span>Live + Video</span>
                    @else
                      <span>Video</span>
                    @endif
                  </li>
                  @else
                  <li>
                    <label>Amount Paid:</label>
                    <span>Free</span>
                  </li>
                  @endif            
                </ul>
              </div>
            </div>
          </div>

          <div class="test-footer">
            <a href="{{route('admin.transaction.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
@endsection
@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" aria-current="page"><a href="{{route('admin.batch.list')}}">Batch Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Batch View</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Batch Details</h2>
          <!-- @if($transaction == 0) -->
          <div class="filter-group">
            <a href="{{route('admin.batch.edit', base64_encode($batch->id))}}"><button class="btn edit-btn fs-14"><i class="fa fa-pencil"></i> Edit</button></a>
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
                    <span>{{$batch->batch_name}}</span>
                  </li>
                  <li>
                    <label>Category:</label>
                    <span>{{$batch->name}}</span>
                  </li>
                  <li>
                    <label>Batch Decription:</label>
                    <span>{{$batch->batch_desc}}</span>
                  </li>
                  <li>
                    <label>Start Date:</label>
                    <span>{{date('d-m-Y', strtotime($batch->start_date))}}</span>
                  </li>
                  <li>
                    <label>End Date:</label>
                    <span>{{date('d-m-Y', strtotime($batch->end_date))}}</span>
                  </li>
                  @if($batch->paid_type == 0)
                  <li>
                    <label>Price:</label>
                    <span>Free</span>
                  </li>
                  @else
                  <li>
                    <label>Price:</label>
                    <span>{{$batch->batch_price}}</span>
                  </li>
                  @if($batch->batch_discount_price > 0)
                  <li>
                    <label>Discount Price:</label>
                    <span>{{$batch->batch_discount_price}}</span>
                  </li>
                  @endif
                  @endif
                  <li>
                    <label>Status:</label>
                    <span>
                      @if($batch->is_active == 1)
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
          @if($batch->paid_type == 0)
          <div class="test-footer">
            <a href="{{route('admin.batch.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
          @endif
        </div>
        @if($batch->paid_type == 1)
        <div class="card-header pt-5">
          <h3>Subscription Details</h3>
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6">
                <h1>Live Class</h1>
                <ul class="details-list">
                  <li>
                    <label>Monthly</label>
                    <span>
                      @if(isset($batch_payment_live->monthly))
                        {{$batch_payment_live->monthly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>
                  <li>
                    <label>Half Yearly</label>
                    <span>
                      @if(isset($batch_payment_live->half_yearly))
                        {{$batch_payment_live->half_yearly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>
                  <li>
                    <label>Yearly</label>
                    <span>
                      @if(isset($batch_payment_live->yearly))
                        {{$batch_payment_live->yearly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>  
                </ul>
                <hr>
                <h1>Video</h1>
                <ul class="details-list">
                  <li>
                    <label>Monthly</label>
                    <span>
                      @if(isset($batch_payment_video->monthly))
                        {{$batch_payment_video->monthly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>
                  <li>
                    <label>Half Yearly</label>
                    <span>
                      @if(isset($batch_payment_video->half_yearly))
                        {{$batch_payment_video->half_yearly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>
                  <li>
                    <label>Yearly</label>
                    <span>
                      @if(isset($batch_payment_video->yearly))
                        {{$batch_payment_video->yearly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>  
                </ul>
                <hr>
                <h1>Live Class + Video</h1>
                <ul class="details-list">
                  <li>
                    <label>Monthly</label>
                    <span>
                      @if(isset($batch_payment_live_video->monthly))
                        {{$batch_payment_live_video->monthly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>
                  <li>
                    <label>Half Yearly</label>
                    <span>
                      @if(isset($batch_payment_live_video->half_yearly))
                        {{$batch_payment_live_video->half_yearly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>
                  <li>
                    <label>Yearly</label>
                    <span>
                      @if(isset($batch_payment_live_video->yearly))
                        {{$batch_payment_live_video->yearly}}
                      @else
                        N/A
                      @endif
                    </span>
                  </li>  
                </ul>
              </div>
            </div>
          </div>
          <div class="test-footer">
            <a href="{{route('admin.batch.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
        @endif
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
@endsection
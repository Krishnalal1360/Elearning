@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.student.list')}}">Student Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">View Student</li>
						</ol>
					</div>
          <h1>View Student</h1>
          <!-- Add batch -->            
          <div class="card">
            <div class="card-header pt-5">
              <h2>Personal Details</h2>
              <div class="filter-group">
                <a href="{{route('admin.student.edit', base64_encode($studentsData->id))}}"><button class="btn edit-btn fs-14"><i class="fa fa-pencil"></i> Edit</button></a>
              </div>
            </div>
            <div class="card-body pt-3">
                <div class="details-box mb-7">
                  <div class="card-body">
                    <div class="row"> 
                      <div class="col-lg-6">
                          <ul class="details-list">
                            <li>
                              <label>Student Username</label>
                              <span>{{ isset($studentsData->uname) ? $studentsData->uname : ' ' }}</span>
                            </li>
                            <li>
                              <label>Student Name</label>
                              <span>{{isset($studentsData->full_name) ? $studentsData->full_name : ' ' }}</span>
                            </li>
                            <li>
                              <label>Student Email</label>
                              <span>{{isset($studentsData->email) ? $studentsData->email : ' '}}</span>
                            </li>
                            <li>
                              <label>Student Contact Number</label>
                              <span>{{isset($studentsData->mobile) ? $studentsData->mobile : ' '}}</span>
                            </li>
                            <li>
                              <label>Student Login Status</label>
                              <span>{{isset($studentsData->status) ? $studentsData->status : 'Not logged'}}</span>
                            </li>                   
                          </ul>
                        </div>
                      </div>
                   </div>
            </div>
          </div>
          <div class="card-header pt-5">
            <h3>Education Details</h3>
          </div>
          <div class="card-body pt-3">
            <div class="details-box mb-7">
              <div class="row">
                <div class="col-lg-6">
                  <ul class="details-list">
                    <li>
                      <label>Educational Board</label>
                      <span>{{isset($studentsData->educational_board) ? $studentsData->educational_board : ' '}}</span>
                    </li>
                    <li>
                      <label>College Name</label>
                      <span>{{isset($studentsData->college_name) ? $studentsData->college_name : ' '}}</span>
                    </li>                        
                  </ul>
                </div>
              </div>
            </div>
            <br><br>
            <h3>Batch Details</h3>
            <div class="details-box mb-7">
              <div class="table-responsive">
                <table id="student-manager-g" class="table card-table table-border-top table-center text-nowrap outline-border details-box mb-5">
                  <thead>
                    <tr>
                      <th>Batch Name</th>
                      <th>Start Date</th>
                      <th>End date</th>
                      <th>Paid Type</th>
                      <th>Subscription Type</th>
                      <th>Subscription Mode</th>
                      <th>Amount</th>
                      <th>Paid Date</th>
                      <th>Expiry Date</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if($batchtransdata->count()>0)
                    @foreach ($batchtransdata as $item)
                    <tr>
                      <td>{{$item->getBatchApi->batch_name}}</td>
                      <td>{{date('d-m-Y', strtotime($item->getBatchApi->start_date))}}</td>
                      <td>{{date('d-m-Y', strtotime($item->getBatchApi->end_date))}}</td>
                      <td>
                      @if($item->paid_type == 1)
                        Paid
                      @else
                        Free
                      @endif
                      </td>
                      <td>
                      @if($item->subscription_type == 1)
                        Monthly
                      @elseif($item->subscription_type == 2)
                        Half Yearly
                      @elseif($item->subscription_type == 3)
                        Yearly
                      @else
                        Free Unlimited
                      @endif
                      </td>
                      <td>
                      @if($item->subscription_mode == 1)
                        Live
                      @elseif($item->subscription_mode == 2)
                        Live + Video
                      @elseif($item->subscription_mode == 3)
                        Video
                      @else
                        All
                      @endif
                      </td>
                      <td>
                        @if($item->paid_type == 1)
                          ₹ {{$item->paid_amount}}
                        @else
                          Nil
                        @endif
                      </td>
                      <td>{{date('d-m-Y', strtotime($item->paid_date))}}</td>
                      <td>
                        @if($item->paid_type == 1)
                          {{date('d-m-Y', strtotime($item->expiry_date))}}
                        @else
                          Nil
                        @endif
                      </td>
                      <td>
                        @if($item->is_validity == 1)
                          Subscribed
                        @else
                          Subscription Over
                        @endif
                      </td>
                    </tr>
                    @endforeach  
                    @else
                    <td colspan="10">No data found</td>
                    @endif 
                  </tbody> 
                </table>
              </div>
            </div>
            <br><br>
            <h3>Test Series Details</h3>
            <div class="details-box mb-7">
              <div class="table-responsive">
               <table id="student-manager-g" class="table card-table table-border-top table-center text-nowrap outline-border details-box mb-5">
                <thead>
                  <tr>
                    <th>Test Series Name</th>
                    <th>Paid Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @if($testseriestransdata->count()>0)
                  @foreach ($testseriestransdata as $testdata)
                  <tr>
                    <td>{{$testdata->getTestSeriesApi->test_series_name}}</td>
                    <td>
                      @if($testdata->paid_type == 1)
                        Paid
                      @else
                        Free
                      @endif
                    </td>
                    <td>
                      @if($item->paid_type == 1)
                        ₹ {{$item->paid_amount}}
                      @else
                        Nil
                      @endif
                    </td>
                    <td>
                      @if($item->is_validity == 1)
                        Subscribed
                      @else
                        Subscription Over
                      @endif
                    </td>
                  </tr>
                  @endforeach 
                  @else
                  <td colspan="4">No data found</td>
                  @endif 
                </tbody>
              </table>
              </div>
            </div>
          </div>      
          <div class="card-header pt-5">
            <h3>Other Details</h3>
          </div>
          <div class="card-body pt-3">
              <div class="details-box mb-7">
                <div class="row">
                  <div class="col-lg-6">
                    <ul class="details-list">
                      <li>
                        <label>Category</label>
                        <span>{{ isset($studentsData->getCategory['name']) ? $studentsData->getCategory['name'] : ' ' }}</span>
                      </li>
                      <li>
                        <label>Standard/Class</label>
                        <span>{{isset($studentsData->getStandard['class_name']) ? $studentsData->getStandard['class_name'] : ' ' }}</span>
                      </li>
                      <li>
                        <label>Degree Type</label>
                        <span>{{ isset($studentsData->getDegree['degree_name']) ? $studentsData->getDegree['degree_name'] : ' ' }}</span>
                      </li>
                      <li>
                        <label>Trade</label>
                        <span>{{ isset($studentsData->getTrade['trade_name']) ? $studentsData->getTrade['trade_name'] : ' '}}</span>
                      </li>  
                    </ul>
                  </div>
                </div>
              </div>
              <div class="test-footer">
                <a href="{{route('admin.student.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-medium  mt-6 fs-14"> Back </a>
              </div>
          </div> 
        </div>            
      </div>           
		</div>
	</div>
@endsection
@section('scripts')
@include('admin.scripts.student')
@endsection
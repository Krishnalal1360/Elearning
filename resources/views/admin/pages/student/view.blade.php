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
              </div>
              <div class="card-header pt-5">
                <h3>Batch Details</h3>
              </div>
              <div class="card-body pt-3">
                <div class="details-box mb-7">
                  <div class="row">
                    <div class="col-lg-12">
                      <table id="student-manager-g" class="stripe row-border order-column  no-footer">
                        <thead>
                          <tr>
                            <th>Batch Name<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Start Date<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>End date<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Paid Type<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Subscription Type<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Subscription Mode<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Amount<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Paid Date<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Expiry Date<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Status<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                          </tr>
                        </thead>
                        <tbody>
                          @if($batchtransdata->count()>0)
                          @foreach ($batchtransdata as $item)
                          <tr>
                            <td>{{$item->getBatchApi->batch_name}}</td>
                            <td>{{date('d-m-Y', strtotime($item->getBatchApi->start_date))}}</td>
                            <td>{{date('d-m-Y', strtotime($item->getBatchApi->end_date))}}</td>
                            @if($item->paid_type == 1)
                            <td>Paid</td>
                            @else
                            <td>Free</td>
                            @endif
                            @if($item->subscription_type == 1)
                            <td>Monthly</td>
                            @endif
                            @if($item->subscription_type == 2)
                            <td>Half Yearly</td>
                            @endif
                            @if($item->subscription_type == 3)
                            <td>Yearly</td>
                            @endif
                            @if($item->subscription_mode == 1)
                            <td>Live</td>
                            @endif
                            @if($item->subscription_mode == 2)
                            <td>Live + Video</td>
                            @endif
                            @if($item->subscription_mode == 3)
                            <td>Video</td>
                            @endif
                            <td>{{$item->paid_amount}}</td>
                            <td>{{date('d-m-Y', strtotime($item->paid_date))}}</td>
                            <td>{{date('d-m-Y', strtotime($item->expiry_date))}}</td>
                            @if($item->is_validity == 1)
                            <td>Active</td>
                            @else
                            <td>InActive</td>
                            @endif
                          </tr>
                          @endforeach  
                          @else
                          <td>No data found</td>
                          @endif 
                        </tbody>
                        
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-header pt-5">
                <h3>Test Series Details</h3>
              </div>
              <div class="card-body pt-3">
                <div class="details-box mb-7">
                  <div class="row">
                    <div class="col-lg-12">
                      <table id="student-manager-g" class="stripe row-border order-column  no-footer">
                        <thead>
                          <tr>
                            <th>Test Series Name<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Paid Type<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Amount<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                            <th>Status<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                          </tr>
                        </thead>
                        <tbody>
                         
                          @if($testseriestransdata->count()>0)
                          @foreach ($testseriestransdata as $testdata)
                          <tr>
                            <td>{{$testdata->getTestSeriesApi->test_series_name}}</td>
                            @if($testdata->paid_type == 1)
                            <td>Paid</td>
                            @else
                            <td>Free</td>
                            @endif
                            <td>{{$item->paid_amount}}</td>
                            @if($testdata->is_validity == 1)
                            <td>Active</td>
                            @else
                            <td>InActive</td>
                            @endif
                          </tr>
                          @endforeach 
                          @else
                          <td>No data found</td>
                          @endif 
                        </tbody>
                        
                      </table>
                    </div>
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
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
                <h3>Personal Details</h3>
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
<<<<<<< HEAD
                          <span>{{isset($studentsData->educational_board) ? $studentsData->educational_board : ' '}}</span>
                        </li>
                        <li>
                          <label>College Name</label>
                          <span>{{isset($studentsData->college_name) ? $studentsData->college_name : ' '}}</span>
=======
                          <span>{{($studentsData->educational_board) ? $studentsData->educational_board : ' '}}</span>
                        </li>
                        <li>
                          <label>College Name</label>
                          <span>{{($studentsData->college_name) ? $studentsData->college_name : ' '}}</span>
>>>>>>> 33f9050 (Issue fixed in Student)
                        </li>
                      </ul>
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
                          <label>Batch Name</label>
                          <span>{{ isset($studentsData->getBatch['batch_name']) ? $studentsData->getBatch['batch_name'] : ' '}}</span>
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
<script type="text/javascript" src="{{asset('js/admin/student.js?v='.time())}}"></script>
@endsection
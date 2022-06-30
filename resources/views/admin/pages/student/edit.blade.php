@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.batch.list')}}">Student Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Student Edit</li>
						</ol>
					</div>
            <h1>Edit Student</h1>            
            <!-- Add batch -->
            <form id="batch_add_frm">
            <div class="card">
              <div class="card-body">
                <div class="row"> 
                  <div class="form-group col-lg-6">
                    <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" id="firstName" name="first_name" class="form-control form_input" placeholder="First Name" value="{{ isset($studentsData->first_name) ? $studentsData->first_name : ''}}" />
                    <p class="text-danger first_name" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" id="lastName" name="last_name" class="form-control form_input" placeholder="Last Name" value="{{isset($studentsData->last_name) ? $studentsData->last_name : ' '}}" />                  
                    <p class="text-danger last_name" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="emailAddress" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" id="emailAddress" name="email_address" class="form-control form_input" placeholder="Email Address" value="{{isset($studentsData->email) ?  $studentsData->email : ' '}}" readonly="readonly" /> 
                    <p class="text-danger email_address" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="phoneNumber" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" id="phoneNumber" name="phone_number" class="form-control form_input" placeholder="Phone Number" value="{{isset($studentsData->mobile) ? $studentsData->mobile : ' ' }}" />                    
                    <p class="text-danger phone_number" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="educationalBoard" class="form-label">Educational Board <span class="text-danger">*</span></label>
                    <input type="text" id="educationalBoard" name="educational_board" class="form-control form_input" placeholder="Educational Board" value="{{isset($studentsData->educational_board) ? $studentsData->educational_board : ' ' }}" />                    
                    <p class="text-danger educational_board" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="collegeName" class="form-label">College Name <span class="text-danger">*</span></label>
                    <input type="text" id="collegeName" name="college_name" class="form-control form_input" placeholder="College Name" value="{{isset($studentsData->college_name) ? $studentsData->college_name : ' ' }}" />                    
                    <p class="text-danger college_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category_type_id" id="category_type_id" class="js-ExamType form-control form_input select_category">
                      <option value="">Select Category</option>                      
                      @if($categories)
                        @foreach($categories as $category)
                          <option value="{{$category->id}}" @if($category->id == $studentsData->category_id ) selected="selected" @endif >{{$category->name}}</option>
                        @endforeach
                      @endif
                    </select>
                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="batch_id" class="form-label">Batch </label>
                    <select name="batch_id" id="batch_id" class="js-ExamType form-control form_input">
                      @if(isset($studentsData->batch_id))
                        <option value="{{$studentsData->batch_id}}">{{ isset($studentsData->getBatch['batch_name']) ? $studentsData->getBatch['batch_name'] : 'No Data Found' }}</option>
                      @else
                        <option value="" disabled="disabled">No Data Found</option>
                      @endif                
                    </select>
                    <p class="text-danger" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="standard" class="form-label">Standard/Class <span class="text-danger">*</span></label>
                    <select name="standard" id="standard" class="js-ExamType form-control form_input standard_type">
                      <option value="">Standard/Class</option> 
                      @if($classType)
                        @foreach($classType as $item)
                          <option value="{{$item->id}}" @if($item->id == $studentsData->class_type_id ) selected="selected" @endif >{{$item->class_name}}</option>
                        @endforeach
                      @endif                     
                    </select>
                    <p class="text-danger standard_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-4">
                    <label for="degreeType" class="form-label">Degree Type </label>
                    <select name="degree_type" id="degreeType" class="js-ExamType form-control form_input degree_type">
                      @if(isset($studentsData->degree_type_id))
                        <option value="{{$studentsData->degree_type_id}}">{{ isset($studentsData->getDegree['degree_name']) ? $studentsData->getDegree['degree_name'] : 'No Data Found'}}</option>
                      @else
                        <option value="" disabled="disabled">No Data Found</option>
                      @endif                       
                    </select>
                    <p class="text-danger degree_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-4">
                    <label for="trade" class="form-label">Trade </label>
                    <select name="trade" id="trade" class="js-ExamType form-control form_input" >
                       @if(isset($studentsData->trade_type_id))
                        <option value="{{$studentsData->trade_type_id}}">{{ isset($studentsData->getTrade['trade_name']) ? $studentsData->getTrade['trade_name'] : 'No Data Found'}}</option>
                      @else
                        <option value="" disabled="disabled">No Data Found</option>
                      @endif 
                    </select>
                    <p class="text-danger degree_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>                

                  <div class="test-footer col-lg-12">
                    <input type="hidden" name="edit_id" id="edit_id" value="{{$studentsData->id}}">
                    <p class="text-danger batch_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 add_student">Update</button>
                    <a href="{{route('admin.student.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                  </div>

              </div>
            </div>
            </div>
            <!-- //Add test practice set -->
            <!--// MAIN BODY CONTENT -->
		</div>
	</div>
@endsection
@section('scripts')
@include('admin.scripts.student')
<!-- <script type="text/javascript" src="{{asset('js/admin/student.js?v='.time())}}"></script> -->
@endsection
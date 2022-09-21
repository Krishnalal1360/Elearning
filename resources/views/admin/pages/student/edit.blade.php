@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.student.list')}}">Student Management</a></li>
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
                    <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" id="first_name" name="first_name" class="form-control form_input" placeholder="First Name" value="{{ isset($studentsData->first_name) ? $studentsData->first_name : ''}}" />
                    <p class="text-danger first_name" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" id="last_name" name="last_name" class="form-control form_input" placeholder="Last Name" value="{{isset($studentsData->last_name) ? $studentsData->last_name : ' '}}" />                  
                    <p class="text-danger last_name" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="email_address" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email_address" name="email_address" class="form-control form_input" placeholder="Email Address" value="{{isset($studentsData->email) ?  $studentsData->email : ' '}}" readonly="readonly" /> 
                    <p class="text-danger email_address" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" id="phone_number" name="phone_number" class="form-control form_input" placeholder="Phone Number" value="{{isset($studentsData->mobile) ? $studentsData->mobile : ' ' }}" pattern="[1-9]{1}[0-9]{9}" maxlength="10" />                    
                    <p class="text-danger phone_number" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="educational_board" class="form-label">Educational Board <span class="text-danger">*</span></label>
                    <input type="text" id="educational_board" name="educational_board" class="form-control form_input" placeholder="Educational Board" value="{{isset($studentsData->educational_board) ? $studentsData->educational_board : ' ' }}" />                    
                    <p class="text-danger educational_board" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="college_name" class="form-label">College Name <span class="text-danger">*</span></label>
                    <input type="text" id="college_name" name="college_name" class="form-control form_input" placeholder="College Name" value="{{isset($studentsData->college_name) ? $studentsData->college_name : ' ' }}" />                    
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
                    <label for="employeeName" class="form-label">Batch</label>
                    <select name="batch_id" id="batch_id" class="js-ExamType form-control">
                      <option value="">Select Batch</option>
                      @if(count($batchData) > 0)
                        @foreach($batchData as $batch)
                          <option value="{{$batch->id}}" @if($batch->id == $batchId ) selected="selected" @endif >{{$batch->batch_name}}</option>
                        @endforeach
                      @endif                     
                      </select>
                    <p class="text-danger batch_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6 subscribe" style="display: none;">
                    <label for="batchName" class="form-label">Subscribe Start Date <span class="text-danger">*</span></label>
                    <input type="text" name="start_date" class="form-control" placeholder="DD-MM-YYYY" id="start_date" value="@if($batchStartDate != ''){{date('d-m-Y', strtotime($batchStartDate))}}@endif" />
                    <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6 subscribe" style="display: none;">
                    <label for="batchName" class="form-label">Subscribe End Date <span class="text-danger">*</span></label>
                    <input type="text" name="end_date" class="form-control end_date1" placeholder="DD-MM-YYYY" id="end_date" value="@if($batchEndDate != ''){{date('d-m-Y', strtotime($batchEndDate))}}@endif"/>
                    <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="standard" class="form-label">Standard/Class <span class="text-danger">*</span></label>
                    <select name="standard" id="standard" class="js-ExamType form-control form_input">
                      <option value="">Standard/Class</option> 
                      @if($classType)
                        @foreach($classType as $item)
                          <option value="{{$item->id}}" @if($item->id == $studentsData->class_type_id ) selected="selected" @endif >{{$item->class_name}}</option>
                        @endforeach
                      @endif                     
                    </select>
                    <p class="text-danger standard_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="degreeType" class="form-label">Degree Type </label>
                    <select name="degree_type" id="degreeType" class="js-ExamType form-control form_input">
                      <option value="">Degree Type</option> 
                      @if($degreeType)
                        @foreach($degreeType as $item)
                          <option value="{{$item->id}}" @if($item->id == $studentsData->degree_type_id ) selected="selected" @endif>{{$item->degree_name}}</option>
                        @endforeach
                      @endif                       
                    </select>
                    <p class="text-danger degree_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="trade" class="form-label">Trade </label>
                    <select name="trade" id="trade" class="js-ExamType form-control form_input" >
                      <option value="">Trade Type</option> 
                      @if($tradeType)
                        @foreach($tradeType as $item)
                          <option value="{{$item->id}}" @if($item->id == $studentsData->trade_type_id ) selected="selected" @endif>{{$item->trade_name}}</option>
                        @endforeach
                      @endif 
                    </select>
                    <p class="text-danger degree_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>                

                  <div class="test-footer col-lg-12">
                    <input type="hidden" name="edit_id" id="edit_id" value="{{$studentsData->id}}">
                    <input type="hidden" name="ed" id="ed" value="0">
                    <p class="text-danger student_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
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
<script type="text/javascript">
  $( document ).ready(function() {
    var batchId = "{{$batchId}}";
    if(batchId != 0){
        var edit_id = $('#edit_id').val();
        $('.subscribe').show();
        $('#start_date').addClass('form_input');
        $('#end_date').addClass('form_input');
        $.ajax({          
          url: get_batch_days,
          method: 'post',                 
          data : {batch_id: batchId, edit_id: edit_id},
          headers: {
              'X-CSRF-TOKEN': csrf_token,
              '_token': csrf_token
          },
          success: function(data){  
          if(data.success == true){
              $('#ed').val(data.result.end_date);
              $('#start_date').val(data.result.start_date);
              $('#end_date').val(data.result.end_date);
              if(data.result.paid_type == 0) {
                  $('#end_date').prop('disabled', true);
              } else {
                  $('#end_date').prop('disabled', false);
              }
              $("#start_date").datepicker({ 
                dateFormat: 'dd-mm-yy',
                minDate: data.result.startMin, 
                maxDate: data.result.startMax, 
                changeMonth: true,
                changeYear: true,
                todayHighlight: true,
            }).on( "change", function() {
              $("#end_date").datepicker( "option", "minDate", getDays( this ) );
            });

            $("#end_date").datepicker({ 
                dateFormat: 'dd-mm-yy',
                minDate: data.result.endMin, 
                maxDate: data.result.endMax,
                changeMonth: true,
                changeYear: true,
                todayHighlight: true,
            }).on( "change", function() {
              // console.log(getDate( this ));
              $("#start_date").datepicker( "option", "maxDate", getDays( this ) );
            });
            // console.log(data.result.startMin);
            // console.log(data.result.startMax);
            // console.log(data.result.endMin);
            // console.log(data.result.endMax);
          }       
        }
      });
    }else{
        $('.subscribe').hide();
        $('#start_date').removeClass('form_input');
        $('#end_date').removeClass('form_input');
    }
  });
  // $("#start_date").datepicker({ 
  //     dateFormat: 'dd-mm-yy',
  //     // minDate: 0, 
  //     changeMonth: true,
  //     changeYear: true,
  //     todayHighlight: true,
  // }).on( "change", function() {
  //   $("#end_date").datepicker( "option", "minDate", getDays( this ) );
  // });

  // $("#end_date").datepicker({ 
  //     dateFormat: 'dd-mm-yy',
  //     // minDate: 9, 
  //     changeMonth: true,
  //     changeYear: true,
  //     todayHighlight: true,
  // }).on( "change", function() {
  //   $("#start_date").datepicker( "option", "maxDate", getDays( this ) );
  // });

  function getDays( element ) {
    var date;
    try {
        var date1 = element.value;
        var newdate = date1.split("-").reverse().join("-");
        date1 = new Date(newdate);
        date2 = new Date();
        var milli_secs = date1.getTime() - date2.getTime();
        // Convert the milli seconds to Days 
        var dayss = milli_secs / (1000 * 3600 * 24);
        var days = Math.round(Math.abs(dayss))
        if(milli_secs < 0) {
          days = parseInt(days);
          date = '-'+days;
        } else {
          date = days;
        }
        
    } catch( error ) {
      date = null;
    }
    console.log(date);
    return date;
  }
</script>
@endsection
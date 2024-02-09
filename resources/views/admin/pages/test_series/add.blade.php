@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.test_series.list')}}">Test Series Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Test Series Add</li>
						</ol>
					</div>
            <h1>Add Test Series</h1>
            <!-- Add Test Series -->
            <form id="test_series_add_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <select name="category_name" class="js-ExamType form-control form_input category_name1">
                       <option value="">Select Category</option>
                      @foreach($categorys as $val)
                        <option value="{{$val->id}}">{{$val->name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger category_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="employeeName" class="form-label">Subjects Name <span class="text-danger">*</span></label>
                    <select name="subject_name[]" class="js-ExamType form-control subject_name1" multiple="multiple">
                      <!-- <option value="">Select Subject</option> -->
                      @foreach($allSubjects as $val)
                        <option value="{{$val->id}}">{{$val->subject_name}}</option>
                      @endforeach
                    </select>
                    <p class="text-danger subject_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">Test Series Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input test_series_name" placeholder="Test Series Name"/>
                    <p class="text-danger name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-12">
                    <label for="batchName" class="form-label">Test Series Description <span class="text-danger">*</span></label>
                    <textarea name="test_series_description" class="form-control form_input test_series_description1"></textarea>
                    <p class="text-danger test_series_description" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="text" name="start_date" class="form-control form_input" placeholder="DD-MM-YYYY" id="start_date" />
                    <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="text" name="validity" class="form-control form_input validity1" placeholder="DD-MM-YYYY" id="validity" />
                    <p class="text-danger validity" style="font-style: italic; font-size: small;"></p>
                  </div>

                  {{-- <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Validity <span class="text-danger">*</span></label>
                    <input type="text" name="validity" class="form-control form_input" placeholder="DD-MM-YYYY" id="validity" />
                    <p class="text-danger validity" style="font-style: italic; font-size: small;"></p>
                  </div> --}}

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Maximum Test Attempt <span class="text-danger">*</span></label>
                    <input type="text" name="maximum_test_attempt" class="form-control form_input maximum_test_attempt1" placeholder="Maximum Test Attempt"/>
                    <p class="text-danger maximum_test_attempt" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6 paidt">
                    <label for="employeeName" class="form-label">Paid Type <span class="text-danger">*</span></label>
                    <select name="paid_type" class="js-ExamType form-control form_input paid_type">
                      <option value="0">Free</option>
                      <option value="1">Paid</option>
                    </select>
                  </div>

                  <div class="form-group col-lg-4 paid" style="display: none;">
                    <label for="batchName" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="text" name="price" class="form-control price1" placeholder="Price" />
                    <p class="text-danger price" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4 paid" style="display: none;">
                    <label for="batchName" class="form-label">Discount Price</label>
                    <input type="text" name="discount_price" class="form-control discount_price1" placeholder="Discount Price" />
                    <p class="text-danger discount_price" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="col-lg-6">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="package-image">
                          <label for="" class="form-label">Add Image (click the box for select image)</label>
                          <div class="row">
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <label class="img-wrapper" for="logo_upload">
                                  <img src="{{asset('admin/images/no-picture.png')}}" alt=""/>
                                  <input type="file" class="d-none " name="test_series_image" id="logo_upload">
                                </label>
                              </div>
                            </div>
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <h6 class="img-title">
                                  Please add proper image
                                </h6>
                                <p class="img-size-desc">
                                  Recommended Size: 250px to 250px.
                                </p>
                                <p class="img-size-desc">
                                  Supported Formats: JPG, JPEG, PNG.
                                </p>
                              </div>
                            </div>
                          </div>
                          <p class="text-danger add_image" style="font-style: italic; font-size: small;"></p>
                        </div>
                      </div>
                    </div>

                  </div>

                  <input type="hidden" name="edit_id" value="0">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger test_series_add_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 add_test_series">Create</button>
                    <a href="{{route('admin.test_series.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
@include('admin.scripts.test_series')
<script type="text/javascript">
 $("#start_date").datepicker({ 
      dateFormat: 'dd-mm-yy',
      minDate: 0, 
      changeMonth: true,
      changeYear: true,
      todayHighlight: true,
  }).on( "change", function() {
    $("#validity").datepicker( "option", "minDate", getDays( this ) );
  });

  $("#validity").datepicker({ 
      dateFormat: 'dd-mm-yy',
      minDate: 9, 
      changeMonth: true,
      changeYear: true,
      todayHighlight: true,
  }).on( "change", function() {
    // console.log(getDate( this ));
    $("#start_date").datepicker( "option", "maxDate", getDays( this ) );
  });

  function getDays( element ) {
    var date;
    try {
        var date1 = element.value;
        var newdate = date1.split("-").reverse().join("-");
        date1 = new Date(newdate);
        date2 = new Date();
        var milli_secs = date1.getTime() - date2.getTime();
        console.log(milli_secs);
        // Convert the milli seconds to Days 
        var days = milli_secs / (1000 * 3600 * 24);
        var days = Math.round(Math.abs(days))
        date = days;
    } catch( error ) {
      date = null;
    }
    return date;
  }
  // $("#validity").datepicker({ 
  //     dateFormat: 'dd-mm-yy',
  //     minDate: 0, 
  //     changeMonth: true,
  //     changeYear: true,
  //     todayHighlight: true,
  // })
</script>
@endsection
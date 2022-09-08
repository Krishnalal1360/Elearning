@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.batch.list')}}">Batch Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Batch Edit</li>
						</ol>
					</div>
            <h1>Edit Batch</h1>
            <!-- Edit batch -->
            <form id="batch_edit_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category" class="js-ExamType form-control form_input category1">
                      <option value="">Select Category</option>
                      @if($category)
                        @foreach($category as $category)
                          <option value="{{$category->id}}" @if($category->id == $batch->cat_id){{'selected'}}@endif>{{$category->name}}</option>
                        @endforeach
                      @endif
                    </select>
                    <p class="text-danger category" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Batch Name <span class="text-danger">*</span></label>
                    <input type="text" name="batch_name" class="form-control form_input" placeholder="Batch Name" value="{{$batch->batch_name}}" />
                    <p class="text-danger batch_name" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-12">
                    <label for="batchName" class="form-label">Batch Description <span class="text-danger">*</span></label>
                    <textarea name="batch_description" class="form-control form_input">{{$batch->batch_desc}}</textarea>
                    <p class="text-danger batch_description" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="text" name="start_date" class="form-control form_input" placeholder="DD-MM-YYYY" id="start_date" value="{{date('d-m-Y', strtotime($batch->start_date))}}" />
                    <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="text" name="end_date" class="form-control form_input" placeholder="DD-MM-YYYY" id="end_date" value="{{date('d-m-Y', strtotime($batch->end_date))}}"/>
                    <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6 paidt">
                    <label for="employeeName" class="form-label">Paid Type <span class="text-danger">*</span></label>
                    <select name="paid_type" class="js-ExamType form-control form_input paid_type">
                      <option value="0" @if(0 == $batch->paid_type){{'selected'}}@endif>Free</option>
                      <option value="1"  @if(1 == $batch->paid_type){{'selected'}}@endif>Paid</option>
                    </select>
                  </div>

                  <div class="form-group col-lg-4 paid" style="display: none;">
                    <label for="batchName" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="text" name="price" class="form-control price1" placeholder="Price" value="{{$batch->batch_price}}" />
                    <p class="text-danger price" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4 paid" style="display: none;">
                    <label for="batchName" class="form-label">Discount Price</label>
                    <input type="text" name="discount_price" class="form-control discount_price1" placeholder="Discount Price" value="{{$batch->batch_discount_price}}"/>
                    <p class="text-danger discount_price" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="col-lg-6">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="package-image">
                          <label for="" class="form-label">Edit Image (click the box for select image)</label>
                          <div class="row">
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <label class="img-wrapper" for="logo_upload">
                                  @if($batch->batch_image == '')
                                  <img src="{{asset('admin/images/no-picture.png')}}" alt=""/>
                                  @else
                                  <img src="{{asset('admin/images/batch')}}/{{$batch->batch_image}}" alt=""/>
                                  @endif
                                  <input type="file" class="d-none " name="batch_image" id="logo_upload">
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

                  <div class="accordion-content col-lg-12 paid" style="display: none;">
                      <div class="panel-group1" id="accordion2">
                          <!-- panel for seo -->
                          <div class="panel panel-default mb-4">
                              <div class="panel-heading1 ">
                                  <h4 class="panel-title1">
                                      <a class="accordion-toggle collapsed" data-toggle="collapse"
                                          data-parent="#accordion2" href="#collapseFive" aria-expanded="false">Subscription Details</a>
                                  </h4>
                              </div>
                              <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                  <div class="panel-body">
                                      <h3>Live Class</h3>
                                      <div class="form-group">
                                          <label class="form-label">Monthly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_monthly1 accod" name="live_class_monthly" placeholder="Live Class Monthly Price" value="@if(isset($batch_payment_live->monthly)){{$batch_payment_live->monthly}}@endif" />
                                          <p class="text-danger live_class_monthly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Monthly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_monthly_promotion1 accod" name="live_class_monthly_promotion" placeholder="Live Class Monthly Promotional Text" value="@if(isset($batch_payment_live->monthly_promotional_text)){{$batch_payment_live->monthly_promotional_text}}@endif"/>
                                          <p class="text-danger live_class_monthly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Half Yearly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_half_yearly1 accod" name="live_class_half_yearly" placeholder="Live Class Half Yearly Price" value="@if(isset($batch_payment_live->half_yearly)){{$batch_payment_live->half_yearly}}@endif" />
                                          <p class="text-danger live_class_half_yearly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Half Yearly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_half_yearly_promotion1 accod" name="live_class_half_yearly_promotion" placeholder="Live Class Half Yearly Promotional Text" value="@if(isset($batch_payment_live->half_yearly_promotional_text)){{$batch_payment_live->half_yearly_promotional_text}}@endif"/>
                                          <p class="text-danger live_class_half_yearly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Yearly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_yearly1 accod" name="live_class_yearly" placeholder="Live Class Yearly Price" value="@if(isset($batch_payment_live->yearly)){{$batch_payment_live->yearly}}@endif" />
                                          <p class="text-danger live_class_yearly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Yearly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_yearly_promotion1 accod" name="live_class_yearly_promotion" placeholder="Live Class Yearly Promotional Text" value="@if(isset($batch_payment_live->yearly_promotional_text)){{$batch_payment_live->yearly_promotional_text}}@endif"/>
                                          <p class="text-danger live_class_yearly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                  </div>
                                  <div class="panel-body">
                                      <h3>Video</h3>
                                      <div class="form-group">
                                          <label class="form-label">Monthly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control video_monthly1 accod" name="video_monthly" placeholder="Video Monthly Price" value="@if(isset($batch_payment_video->monthly)){{$batch_payment_video->monthly}}@endif" />
                                          <p class="text-danger video_monthly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Monthly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control video_monthly_promotion1 accod" name="video_monthly_promotion" placeholder="Video Monthly Promotional Text" value="@if(isset($batch_payment_video->monthly_promotional_text)){{$batch_payment_video->monthly_promotional_text}}@endif"/>
                                          <p class="text-danger video_monthly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Half Yearly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control video_half_yearly1 accod" name="video_half_yearly" placeholder="Video Half Yearly Price" value="@if(isset($batch_payment_video->half_yearly)){{$batch_payment_video->half_yearly}}@endif"/>
                                          <p class="text-danger video_half_yearly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Half Yearly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control video_half_yearly_promotion1 accod" name="video_half_yearly_promotion" placeholder="Video Half Yearly Promotional Text" value="@if(isset($batch_payment_video->half_yearly_promotional_text)){{$batch_payment_video->half_yearly_promotional_text}}@endif"/>
                                          <p class="text-danger video_half_yearly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Yearly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control video_yearly1 accod" name="video_yearly" placeholder="Video Yearly Price" value="@if(isset($batch_payment_video->yearly)){{$batch_payment_video->yearly}}@endif"/>
                                          <p class="text-danger video_yearly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Yearly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control video_yearly_promotion1 accod" name="video_yearly_promotion" placeholder="Video Yearly Promotional Text" value="@if(isset($batch_payment_video->yearly_promotional_text)){{$batch_payment_video->yearly_promotional_text}}@endif"/>
                                          <p class="text-danger video_yearly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                  </div>
                                  <div class="panel-body">
                                      <h3>Live Class + Video</h3>
                                      <div class="form-group">
                                          <label class="form-label">Monthly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_video_monthly1 accod" name="live_class_video_monthly" placeholder="Live Class Video Monthly Price" value="@if(isset($batch_payment_live_video->monthly)){{$batch_payment_live_video->monthly}}@endif"/>
                                          <p class="text-danger live_class_video_monthly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Monthly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_video_monthly_promotion1 accod" name="live_class_video_monthly_promotion" placeholder="Live Class Video Monthly Promotional Text" value="@if(isset($batch_payment_live_video->monthly_promotional_text)){{$batch_payment_live_video->monthly_promotional_text}}@endif"/>
                                          <p class="text-danger live_class_video_monthly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Half Yearly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_video_half_yearly1 accod" name="live_class_video_half_yearly" placeholder="Live Class Video Half Yearly Price" value="@if(isset($batch_payment_live_video->half_yearly)){{$batch_payment_live_video->half_yearly}}@endif"/>
                                          <p class="text-danger live_class_video_half_yearly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Half Yearly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_video_half_yearly_promotion1 accod" name="live_class_video_half_yearly_promotion" placeholder="Live Class Video Half Yearly Promotional Text" value="@if(isset($batch_payment_live_video->half_yearly_promotional_text)){{$batch_payment_live_video->half_yearly_promotional_text}}@endif" />
                                          <p class="text-danger live_class_video_half_yearly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Yearly <span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_video_yearly1 accod" name="live_class_video_yearly" placeholder="Live Class Video Yearly Price" value="@if(isset($batch_payment_live_video->yearly)){{$batch_payment_live_video->yearly}}@endif" disabled />
                                          <p class="text-danger live_class_video_yearly" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                      <div class="form-group">
                                          <label class="form-label">Yearly Promotional Text<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control live_class_video_yearly_promotion1 accod" name="live_class_video_yearly_promotion" placeholder="Live Class Video Yearly Promotional Text" value="@if(isset($batch_payment_live_video->yearly_promotional_text)){{$batch_payment_live_video->yearly_promotional_text}}@endif" />
                                          <p class="text-danger live_class_video_yearly_promotion" style="font-style: italic; font-size: small;"></p>
                                      </div>
                                  </div>
                              </div>
                              <!-- seo end -->
                          </div>
                      </div>
                  </div>
                  <input type="hidden" name="edit_id" value="{{$batch->id}}">
                  <input type="hidden" name="live_class_video_yearly_hidden" class="live_class_video_yearly_hidden" value="@if(isset($batch_payment_live_video->yearly)){{$batch_payment_live_video->yearly}}@endif">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger batch_edit_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_batch">Update</button>
                    <a href="{{route('admin.batch.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                  </div>

              </div>
            </div>
            </div>
            <!-- //Edit batch -->
            <!--// MAIN BODY CONTENT -->
		</div>
	</div>
@endsection
@section('scripts')
@include('admin.scripts.batch')
<!-- <script type="text/javascript" src="{{asset('js/admin/batch.js?v='.time())}}"></script> -->
<script type="text/javascript">
  $( document ).ready(function() {
    var paid_type = "{{$batch->paid_type}}";
    var live_class_video_yearly = $('.live_class_video_yearly1').val();
    var price = $('.price1').val();
    var discount_price = $('.discount_price1').val();
    if(paid_type == 1){
        $('.paid').show();
        $('.price1').addClass('form_input');
        $('.accod').addClass('form_input');
        $('.paidt').removeClass('col-lg-6');
        $('.paidt').addClass('col-lg-4');
    }else{
        $('.paid').hide();
        $('.price1').removeClass('form_input');
        $('.accod').removeClass('form_input');
        $('.paidt').removeClass('col-lg-4');
        $('.paidt').addClass('col-lg-6');
    }
    if(live_class_video_yearly == '') {
      if(discount_price > 0) {
        $('.live_class_video_yearly1').val(discount_price);
        $('.live_class_video_yearly_hidden').val(discount_price);
      } else {
        if(price > 0) {
          $('.live_class_video_yearly1').val(price);
          $('.live_class_video_yearly_hidden').val(price);
        } else {
          $('.live_class_video_yearly1').val('');
          $('.live_class_video_yearly_hidden').val('');
        }
      }
    }
  });
  $("#start_date").datepicker({ 
      dateFormat: 'dd-mm-yy',
      minDate: 0, 
      changeMonth: true,
      changeYear: true,
      todayHighlight: true,
  }).on( "change", function() {
    $("#end_date").datepicker( "option", "minDate", getDays( this ) );
  });

  $("#end_date").datepicker({ 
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
</script>
@endsection
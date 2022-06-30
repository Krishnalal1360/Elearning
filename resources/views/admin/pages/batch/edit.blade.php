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

                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="text" name="start_date" class="form-control form_input" placeholder="DD-MM-YYYY" id="start_date" value="{{date('d-m-Y', strtotime($batch->start_date))}}" />
                    <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="text" name="end_date" class="form-control form_input" placeholder="DD-MM-YYYY" id="end_date" value="{{date('d-m-Y', strtotime($batch->end_date))}}"/>
                    <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="batchName" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="text" name="price" class="form-control form_input price1" placeholder="price" value="{{$batch->batch_price}}" />
                    <p class="text-danger price" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="col-lg-6">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="package-image">
                          <label for="" class="form-label">Edit Image</label>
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
                  <input type="hidden" name="edit_id" value="{{$batch->id}}">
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
  $("#start_date").datepicker({ 
      dateFormat: 'dd-mm-yy',
      minDate: 0, 
      changeMonth: true,
      changeYear: true,
      todayHighlight: true,
  });

  $("#end_date").datepicker({ 
      dateFormat: 'dd-mm-yy',
      minDate: 0, 
      changeMonth: true,
      changeYear: true,
      todayHighlight: true,
  });
</script>
@endsection
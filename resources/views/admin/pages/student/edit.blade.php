@extends('admin.layout.master')

@section('content')
    <div class="app-content  my-3 my-md-5">
        <div class="side-app">
            <div class="page-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.student.list') }}">Student Management</a></li>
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
                                <label for="first_name" class="form-label">First Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="first_name" name="firstName" class="form-control form_input"
                                    placeholder="First Name"
                                    value="{{ isset($studentsData->first_name) ? $studentsData->first_name : '' }}" />
                                <p class="text-danger first_name" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="last_name" class="form-label">Last Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="last_name" name="lastName" class="form-control form_input"
                                    placeholder="Last Name"
                                    value="{{ isset($studentsData->last_name) ? $studentsData->last_name : ' ' }}" />
                                <p class="text-danger last_name" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="email_address" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" id="email_address" name="emailAddress" class="form-control form_input"
                                    placeholder="Email Address"
                                    value="{{ isset($studentsData->email) ? $studentsData->email : ' ' }}"
                                    readonly="readonly" />
                                <p class="text-danger email_address" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="phone_number" class="form-label">Phone Number <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="phone_number" name="phoneNumber" class="form-control form_input"
                                    placeholder="Phone Number"
                                    value="{{ isset($studentsData->mobile) ? $studentsData->mobile : ' ' }}"
                                    pattern="[1-9]{1}[0-9]{9}" maxlength="10" />
                                <p class="text-danger phone_number" style="font-style: italic; font-size: small;"></p>
                            </div>

                            <div class="form-group col-lg-6">
                                <label for="educational_board" class="form-label">Educational Board <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="educational_board" name="educationalBoard"
                                    class="form-control form_input" placeholder="Educational Board"
                                    value="{{ isset($studentsData->educational_board) ? $studentsData->educational_board : ' ' }}" />
                                <p class="text-danger educational_board" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="college_name" class="form-label">College Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="college_name" name="collegeName" class="form-control form_input"
                                    placeholder="College Name"
                                    value="{{ isset($studentsData->college_name) ? $studentsData->college_name : ' ' }}" />
                                <p class="text-danger college_name" style="font-style: italic; font-size: small;"></p>
                            </div>

                            {{-- <div class="form-group col-lg-12">
                    <label for="batchDetails" class="form-label">Batch Details </label>
                  </div> --}}

                            {{-- <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category_type_id" id="category_type_id" class="js-ExamType form-control form_input select_category">
                      <option value="">Select Category</option>                      
                      @if ($categories)
                        @foreach ($categories as $category)
                          <option value="{{$category->id}}" @if ($category->id == $studentsData->category_id) selected="selected" @endif >{{$category->name}}</option>
                        @endforeach
                      @endif
                    </select>
                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6">
                    <label for="employeeName" class="form-label">Batch</label>
                    <select name="batch_id" id="batch_id" class="js-ExamType form-control">
                      <option value="">Select Batch</option>
                      @if (count($batchData) > 0)
                        @foreach ($batchData as $batch)
                          <option value="{{$batch->id}}" @if ($batch->id == $batchId) selected="selected" @endif >{{$batch->batch_name}}</option>
                        @endforeach
                      @endif                     
                      </select>
                    <p class="text-danger batch_id" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <div class="form-group col-lg-6 subscribe" style="display: none;">
                    <label for="batchName" class="form-label">Subscribe Start Date <span class="text-danger">*</span></label>
                    <input type="text" name="start_date" class="form-control" placeholder="DD-MM-YYYY" id="start_date" value="@if ($batchStartDate != ''){{date('d-m-Y', strtotime($batchStartDate))}}@endif" />
                    <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6 subscribe" style="display: none;">
                    <label for="batchName" class="form-label">Subscribe End Date <span class="text-danger">*</span></label>
                    <input type="text" name="end_date" class="form-control end_date1" placeholder="DD-MM-YYYY" id="end_date" value="@if ($batchEndDate != ''){{date('d-m-Y', strtotime($batchEndDate))}}@endif"/>
                    <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                  </div> --}}


                            {{-- Section for Multiple Batch start --}}
                            @foreach ($transactionData as $key => $item)
                                <div class="details-box row w-100 m-3">
                                    <div class="col-lg-6 mb-2">
                                        <label for="employeeName" class="form-label">Category :
                                            {{ $item->getCategory->name }} <span class="text-danger"> *</span></label>
                                        <select name="category_type_id[]" id="edit_category_type_id_{{ $key + 1 }}"
                                            class="js-ExamType form-control form_input select_multiple_category_edit">
                                            <option value="">Select Category</option>
                                            @if ($categories)
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" {{-- {{ $item->expiry_date >= date('Y-m-d') == false ? 'disabled' : '' }} --}}
                                                        @if ($category->id == $item->category_id) selected="selected" @endif>
                                                        {{ $category->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <p class="text-danger category_type_id"
                                            style="font-style: italic; font-size: small;"></p>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <label for="employeeName" class="form-label">Batch :
                                            {{ $item->getBatch->batch_name }}</label>
                                        <select name="batch_ids[]" id="edit_batch_id_{{ $key + 1 }}"
                                            class="js-ExamType form-control select_multiple_batch">
                                            <option value="">Select Batch</option>
                                            @if (count($allBatchs) > 0)
                                                @foreach ($allBatchs as $key => $batch)
                                                    <option value="{{ $batch->id }}" {{-- {{ $item->expiry_date >= date('Y-m-d') == false ? 'disabled' : '' }} --}}
                                                        @if ($batch->id == $item->getBatch->id) selected="selected" @endif>
                                                        {{ $batch->batch_name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <p class="text-danger batch_id" style="font-style: italic; font-size: small;"></p>
                                    </div>
                                    <div class="form-group col-lg-6 mb-2">
                                        <label for="batchName" class="form-label">Subscribe Start Date <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="start_dates[]" class="form-control"
                                            placeholder="DD-MM-YYYY" id="start_date_{{ $key + 1 }}"
                                            {{ $item->expiry_date >= date('Y-m-d') == false ? 'readonly' : '' }}
                                            value="{{ $item->paid_date != '' ? date('d-m-Y', strtotime($item->paid_date)) : '' }}" />
                                        <p class="text-danger start_date" style="font-style: italic; font-size: small;">
                                        </p>
                                    </div>

                                    <div class="form-group col-lg-6 mb-2">
                                        <label for="batchName" class="form-label">Subscribe End Date <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="end_dates[]" class="form-control end_date1"
                                            placeholder="DD-MM-YYYY" id="end_date_{{ $key + 1 }}"
                                            {{ $item->expiry_date >= date('Y-m-d') == false ? 'readonly' : '' }}
                                            value="{{ $item->expiry_date != '' ? date('d-m-Y', strtotime($item->expiry_date)) : '' }}" />
                                        {{-- {{date('d-m-Y', strtotime($item->expiry_date))}} --}}
                                        <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                                    </div>
                                    <input type="hidden" name="transaction_id[]" value="{{ $item->id }}"
                                        {{ $item->expiry_date >= date('Y-m-d') == false ? 'disabled' : '' }}>
                                    <a
                                        class="remove_field m-3 btn btn-sm btn-outline-warning {{ $item->expiry_date >= date('Y-m-d') == false ? 'd-none' : '' }}">Remove</a>
                                </div>
                            @endforeach

                            {{-- Section for multiple batch end --}}

                            <div class="form-group col-lg-12" id="new_new_batch">

                            </div>
                            <input type="hidden" value="{{ $transactionData->count() }}" id="total_new_batch"
                                name="total_new_batch[]">


                            {{-- Section For Add more Batch Start --}}
                            <div class="form-group col-lg-3">
                                <a class="btn add-btn add-btn-sm fs-12 add_more_batch">
                                    <button type="button" class="btn btn-primary add-btn add-btn-sm">
                                        <i class="fa fa-plus-circle"></i>Add more Batch
                                    </button>
                                </a>
                            </div>
                            {{-- Section For Add more Batch End --}}

                            {{-- Section for Test Series start --}}
                            @foreach ($testSeriesTransactionData as $key => $item)
                                <div class="details-box row w-100 m-3">
                                    <div class="form-group col-lg-6">
                                        <label for="testName" class="form-label">Test Series :
                                            {{ $item->getTestSeries->test_series_name }}</label>
                                        <select name="test_series_ids[]" id="edit_test_series_id_{{ $key + 1 }}"
                                            class="js-ExamType form-control form_input select_multiple_test_series_edit">
                                            <option value="">Select Test Series </option>
                                            @if ($testseries)
                                                @foreach ($testseries as $test)
                                                    <option value="{{ $test->id }}"
                                                        @if ($test->id == $item->test_series_id) selected="selected" @endif>
                                                        {{ $test->test_series_name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <p class="text-danger test_series_id"
                                            style="font-style: italic; font-size: small;">
                                        </p>
                                    </div>


                                    <div class="form-group col-lg-6 mb-2">
                                        <label for="batchName" class="form-label">Subscribe Start Date <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="test_series_start_dates[]" class="form-control"
                                            placeholder="DD-MM-YYYY" id="test_series_start_date_{{ $key + 1 }}"
                                            {{ $item->expiry_date >= date('Y-m-d') == false ? 'readonly' : '' }}
                                            value="{{ $item->paid_date != '' ? date('d-m-Y', strtotime($item->paid_date)) : '' }}" />
                                        <p class="text-danger start_date" style="font-style: italic; font-size: small;">
                                        </p>
                                    </div>

                                    <div class="form-group col-lg-6 mb-2">
                                        <label for="batchName" class="form-label">Subscribe End Date <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="test_series_end_dates[]"
                                            class="form-control end_date1" placeholder="DD-MM-YYYY"
                                            id="test_series_end_date_{{ $key + 1 }}"
                                            {{ $item->expiry_date >= date('Y-m-d') == false ? 'readonly' : '' }}
                                            value="{{ $item->expiry_date != '' ? date('d-m-Y', strtotime($item->expiry_date)) : '' }}" />
                                        <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                                    </div>
                                    <div>
                                        <a
                                            class="test_series_prev_remove_field mt-6 btn btn-sm btn-outline-warning {{ $item->expiry_date >= date('Y-m-d') == false ? 'd-none' : '' }}">Remove</a>
                                    </div>
                                </div>
                            @endforeach

                            {{-- Section for multiple test series end --}}

                            <div class="form-group col-lg-12" id="new_new_test_series">

                            </div>
                            <input type="hidden" value="{{ $testSeriesTransactionData->count() }}" id="total_new_test_series"
                                name="total_new_test_series[]">


                            {{-- Section For Add more Test Series Start --}}
                            <div class="form-group col-lg-3">
                                <a class="btn add-btn add-btn-sm fs-12 add_more_test_series">
                                    <button type="button" class="btn btn-primary add-btn add-btn-sm">
                                        <i class="fa fa-plus-circle"></i>Add more Test Series
                                    </button>
                                </a>
                            </div>
                            {{-- Section For Add more Test Series End --}}

                            {{-- Section for Test Series Start --}}
                            {{-- <div class="form-group col-lg-12">
                                <label for="testSeries" class="form-label">Test Series </label>
                                <select name="test_series_id[]" class="js-ExamType form-control test_series_id"
                                    id="test_series_id" multiple="multiple">
                                    <option value="">Select Test Series</option>
                                    @if ($testseries)
                                        @foreach ($testseries as $testseries)
                                            <option value="{{ $testseries->id }}"
                                                @if (in_array($testseries->id, $testSeriesId)) {{ 'selected' }} @endif>
                                                {{ $testseries->test_series_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-danger test_series_id" style="font-style: italic; font-size: small;"></p>
                            </div> --}}
                            {{-- Section for Test Series End --}}
                            <div class="form-group col-lg-12"></div>
                            <div class="form-group col-lg-4">
                                <label for="standard" class="form-label">Standard/Class <span
                                        class="text-danger">*</span></label>
                                <select name="standard" id="standard"
                                    class="js-ExamType form-control form_input standard_type">
                                    <option value="">Standard/Class</option>
                                    @if ($classType)
                                        @foreach ($classType as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($item->id == $studentsData->class_type_id) selected="selected" @endif>
                                                {{ $item->class_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-danger standard" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-4">
                                <label for="degreeType" class="form-label">Degree Type </label>
                                <select name="degree_type" id="degree_type"
                                    class="js-ExamType form-control degree_type1">
                                    <option value="">Degree Type</option>
                                    @if ($degreeType)
                                        @foreach ($degreeType as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($item->id == $studentsData->degree_type_id) selected="selected" @endif>
                                                {{ $item->degree_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-danger degree_type" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-4">
                                <label for="trade" class="form-label">Trade </label>
                                <select name="trade" id="trade" class="js-ExamType form-control">
                                    <option value="">Trade Type</option>
                                    @if ($tradeType)
                                        @foreach ($tradeType as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($item->id == $studentsData->trade_type_id) selected="selected" @endif>
                                                {{ $item->trade_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-danger trade" style="font-style: italic; font-size: small;"></p>
                            </div>

                            <div class="test-footer col-lg-12">
                                <input type="hidden" name="edit_id" id="edit_id" value="{{ $studentsData->id }}">
                                <input type="hidden" name="ed" id="ed" value="0">
                                <p class="text-danger student_add_error"
                                    style="font-style: italic; font-size: small; text-align: center;"></p>
                                <button type="button"
                                    class="btn btn-primary btn-streach font-book mt-6 fs-14 add_student">Update</button>
                                <a href="{{ route('admin.student.list') }}"
                                    class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- //Add test practice set -->
                <!--// MAIN BODY CONTENT -->
        </div>
    </div>
    <input type="hidden" name="remove_test_series_id[]" class="remove_test_series_id">
@endsection
@section('scripts')
    @include('admin.scripts.student')
    <script type="text/javascript">
        $(document).ready(function() {
            var batchId = "{{ $batchId }}";
            if (batchId != 0) {
                var edit_id = $('#edit_id').val();
                $('.subscribe').show();
                $('#start_date').addClass('form_input');
                $('#end_date').addClass('form_input');
                $.ajax({
                    url: get_batch_days,
                    method: 'post',
                    data: {
                        batch_id: batchId,
                        edit_id: edit_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        if (data.success == true) {
                            $('#ed').val(data.result.end_date);
                            $('#start_date').val(data.result.start_date);
                            $('#end_date').val(data.result.end_date);
                            if (data.result.paid_type == 0) {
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
                            }).on("change", function() {
                                $("#end_date").datepicker("option", "minDate", getDays(this));
                            });

                            $("#end_date").datepicker({
                                dateFormat: 'dd-mm-yy',
                                minDate: data.result.endMin,
                                maxDate: data.result.endMax,
                                changeMonth: true,
                                changeYear: true,
                                todayHighlight: true,
                            }).on("change", function() {
                                // console.log(getDate( this ));
                                $("#start_date").datepicker("option", "maxDate", getDays(this));
                            });
                            // console.log(data.result.startMin);
                            // console.log(data.result.startMax);
                            // console.log(data.result.endMin);
                            // console.log(data.result.endMax);
                        }
                    }
                });
            } else {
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

        function getDays(element) {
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
                if (milli_secs < 0) {
                    days = parseInt(days);
                    date = '-' + days;
                } else {
                    date = days;
                }

            } catch (error) {
                date = null;
            }
            console.log(date);
            return date;
        }

        // Add More Batch
        $('body').on('click', '.add_more_batch', function(e) {
            if (confirm("Do you want to Add Another Batch?")) {
                var batch_no = parseInt($('#total_new_batch').val()) + 1;

                var categories = <?php echo json_encode($categories); ?>;

                var new_input = '';

                new_input += `
            <div class="details-box row m-1 w-100" id='new_${batch_no}'>
                <div class="form-group col-lg-6 mb-2">
                    <label for="employeeName" class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category_type_id[]" id="edit_category_type_id_${batch_no}" class="js-ExamType form-control form_input select_multiple_category_edit">
                        <option value="">Select Category</option>`;
                for (var i = 0; i < categories.length; i++) {
                    new_input += `<option value="${categories[i].id}">${categories[i].name}</option>`;
                }
                new_input += `
                    </select>
                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;"></p>
                </div>
        `;

                new_input += ` 
                    <div class="col-lg-6 mb-2">
                        <label for="employeeName" class="form-label">Batch</label>
                        <select name="batch_ids[]" id="edit_batch_id_${batch_no}" class="js-ExamType form-control select_multiple_batch">
                        <option value="">Select Batch</option>                      
                        </select>
                        <p class="text-danger batch_id" style="font-style: italic; font-size: small;"></p>
                    </div>
                    <div class="form-group col-lg-6 subscribe_${batch_no}">
                        <label for="batchName" class="form-label">Subscribe Start Date <span class="text-danger">*</span></label>
                        <input type="text" name="start_dates[]" class="form-control" placeholder="DD-MM-YYYY" id="start_date_${batch_no}" />
                        <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                    </div>

                    <div class="form-group col-lg-6 subscribe_${batch_no}">
                        <label for="batchName" class="form-label">Subscribe End Date <span class="text-danger">*</span></label>
                        <input type="text" name="end_dates[]" class="form-control end_date1" placeholder="DD-MM-YYYY" id="end_date_${batch_no}" />
                        <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                    </div>
                    <a class="remove_field m-3 btn btn-sm btn-outline-warning">Remove</a> 
                </div>      
            </div>
        `;

                $('#new_new_batch').append(new_input);
                $('#total_new_batch').val(batch_no);
            }
        });

        // Add more batch Start (Multiple Batch)
        $(document).on('change', '.select_multiple_category_edit', function() {
            var category_id = $(this).val();
            var multiple_cat_id = $(this).attr("id");
            var multiple_category_id = multiple_cat_id.replace("edit_category_type_id_", "");

            if (multiple_category_id != '') {
                $.ajax({
                    url: get_batch_list,
                    method: 'post',
                    data: {
                        "catId": category_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        let new_batch_id = '#edit_batch_id_' + multiple_category_id;
                        let start_date = '#start_date_' + multiple_category_id;
                        let end_date = '#end_date_' + multiple_category_id;

                        var html = '';
                        $(start_date).removeClass('form_input');
                        $(end_date).removeClass('form_input');
                        $('#ed').val('');
                        $(start_date).val('');
                        $(end_date).val('');
                        $(end_date).prop('disabled', false);
                        if (data.result.length == 0) {
                            $(new_batch_id).html('<option value=""> Select Batch </option>');
                        } else {
                            html += '<option value="">Select Batch</option>';
                            $.each(data.result, function(i, item) {
                                html += '<option value="' + item.id + '">' + item
                                    .batch_name + '</option>';
                            });
                            $(new_batch_id).html(html).show();
                        }
                        // $(subscribe).show();
                    }
                });
            } else {
                $(new_batch_id).html('<option value=""> Select Batch </option>');
            }
        });

        //user click on remove
        $(document).on("click", ".remove_field", function(e) {
            e.preventDefault();
            if (confirm("Do you want to Remove this Batch?")) {
                var removeFieldCount = $('.remove_field').length;
                if (removeFieldCount > 1) {
                    $(this).parent('div').remove();
                } else {
                    $(this).parent('div').remove();
                    // $('.remove_field').addClass('d-none');
                }
            }
        });

        // Add More Test Series
        $('body').on('click', '.add_more_test_series', function(e) {
            if (confirm("Do you want to Add Another Test Series?")) {
                var test_series = parseInt($('#total_new_test_series').val()) + 1;

                var testseries = <?php echo json_encode($testseries); ?>;

                var new_input = '';

                var today = new Date().toISOString().split('T')[0];

                new_input += `
                <div class="details-box row m-1 w-100" id='new_${test_series}'>
                  <div class="form-group col-lg-6 mb-2">
                    <label for="employeeName" class="form-label">Test Series <span class="text-danger">*</span></label>
                      <select name="test_series_ids[]" id="test_series_id_${test_series}" class="js-ExamType form-control form_input select_multiple_test_series">
                        <option value="">Select Test Series</option>
                `;

                for (var i = 0; i < testseries.length; i++) {
                    new_input += `
                    <option value="${testseries[i].id}">${testseries[i].test_series_name}</option>
                `;
                }

                new_input += `
                    </select>
                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;"></p>
                    </div>
                `;

                new_input += ` 
                    <div class="form-group col-lg-6 subscribe_${test_series}" style="display: none;">
                        <label for="testName" class="form-label">Subscribe Start Date <span class="text-danger">*</span></label>
                        <input type="text" name="test_series_start_dates[]" class="form-control test_series_start_date" placeholder="DD-MM-YYYY" id="test_series_start_date_${test_series}" />
                        <p class="text-danger test_series_start_date" style="font-style: italic; font-size: small;"></p>
                    </div>

                    <div class="form-group col-lg-6 subscribe_${test_series}" style="display: none;">
                        <label for="testName" class="form-label">Subscribe End Date <span class="text-danger">*</span></label>
                        <input type="text" name="test_series_end_dates[]" class="form-control end_date1 test_series_end_date" placeholder="DD-MM-YYYY" id="test_series_end_date_${test_series}" />
                        <p class="text-danger test_series_end_date" style="font-style: italic; font-size: small;"></p>
                    </div>
                    <div class="form-group col-lg-12" >
                        <a class="test_series_remove_field  btn btn-sm btn-outline-warning" data-id="${test_series}">Remove</a> 
                    </div>
                </div>
            </div>
        `;
                $('#new_new_test_series').append(new_input);
                $('#total_new_test_series').val(test_series);
                // $(".test_series_start_date").datepicker({
                //     dateFormat: 'dd-mm-yy',
                //     minDate: 0,
                //     changeMonth: true,
                //     changeYear: true,
                //     todayHighlight: true,
                // });

                // $(".test_series_end_date").datepicker({
                //     dateFormat: 'dd-mm-yy',
                //     minDate: 9,
                //     changeMonth: true,
                //     changeYear: true,
                //     todayHighlight: true,
                // });
            }
        });

        //user click on remove
        $(document).on("click", ".test_series_remove_field", function(e) {
            e.preventDefault();
            if (confirm("Do you want to Remove this Test Series?")) {
                $(this).parent('div').parent('div').remove();
                $('.remove_test_series_id').val($(this).data('id'));
            }
        });
        $(document).on("click", ".test_series_prev_remove_field", function(e) {
            e.preventDefault();
            if (confirm("Do you want to Remove this Test Series?")) {
                $(this).parent('div').parent('div').remove();
                $('.remove_test_series_id').val($(this).data('id'));
            }
        });
    </script>
@endsection

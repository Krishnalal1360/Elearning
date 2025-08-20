@extends('admin.layout.master')

@section('content')
    <div class="app-content  my-3 my-md-5">
        <div class="side-app">
            <div class="page-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.student.list') }}">Student Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student Add</li>
                </ol>
            </div>
            <h1>Add Student</h1>
            <!-- Add batch -->
            <form id="batch_add_frm">
                <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                <div class="card">
                    <div class="card-body">
                        <div class="row">

                            <div class="form-group col-lg-6">
                                <label for="first_name" class="form-label">First Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="first_name" name="firstName" class="form-control form_input"
                                    placeholder="First Name" />
                                <p class="text-danger first_name" style="font-style: italic; font-size: small;"></p>
                            </div>

                            <div class="form-group col-lg-6">
                                <label for="last_name" class="form-label">Last Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="last_name" name="lastName" class="form-control form_input"
                                    placeholder="Last Name" />
                                <p class="text-danger last_name" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="email_address" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" id="email_address" name="emailAddress" class="form-control form_input"
                                    placeholder="Email Address" />
                                <p class="text-danger email_address" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="phone_number" class="form-label">Phone Number <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="phone_number" name="phoneNumber" class="form-control form_input"
                                    pattern="[1-9]{1}[0-9]{9}" maxlength="10" placeholder="Phone Number" />
                                <p class="text-danger phone_number" style="font-style: italic; font-size: small;"></p>
                            </div>

                            <div class="form-group col-lg-6">
                                <label for="educational_board" class="form-label">Educational Board <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="educational_board" name="educationalBoard"
                                    class="form-control form_input" placeholder="Educational Board" />
                                <p class="text-danger educational_board" style="font-style: italic; font-size: small;"></p>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="college_name" class="form-label">College Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="college_name" name="collegeName" class="form-control form_input"
                                    placeholder="College Name" />
                                <p class="text-danger college_name" style="font-style: italic; font-size: small;"></p>
                            </div>

                            {{-- Section For Batch Start --}}
                            <div class="details-box row w-100 m-3">
                                <div class="form-group col-lg-6">
                                    <label for="employeeName" class="form-label">Category <span
                                            class="text-danger">*</span></label>
                                    <select name="category_type_id" id="category_type_id"
                                        class="js-ExamType form-control form_input select_category">
                                        <option value="">Select Category</option>
                                        @if ($category)
                                            @foreach ($category as $each_category)
                                                <option value="{{ $each_category->id }}">{{ $each_category->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;">
                                    </p>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label for="employeeName" class="form-label">Batch</label>
                                    <select name="batch_id" id="batch_id" class="js-ExamType form-control">
                                        <option value="">Select Batch</option>
                                    </select>
                                    <p class="text-danger batch_id" style="font-style: italic; font-size: small;"></p>
                                </div>

                                <div class="form-group col-lg-6 subscribe" style="display: none;">
                                    <label for="batchName" class="form-label">Subscribe Start Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="start_date" class="form-control"
                                        placeholder="DD-MM-YYYY" id="start_date" />
                                    <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                                </div>

                                <div class="form-group col-lg-6 subscribe" style="display: none;">
                                    <label for="batchName" class="form-label">Subscribe End Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="end_date" class="form-control end_date1"
                                        placeholder="DD-MM-YYYY" id="end_date" />
                                    <p class="text-danger end_date" style="font-style: italic; font-size: small;"></p>
                                </div>

                            </div>
                            {{-- Section For Batch Start --}}

                            <div class="form-group col-lg-12" id="new_new_batch">

                            </div>
                            <input type="hidden" value="1" id="total_new_batch" name="total_new_batch[]">


                            {{-- Section For Add more Batch Start --}}
                            <div class="form-group col-lg-3">
                                <a class="btn add-btn add-btn-sm fs-12 add_more_batch">
                                    <button type="button" class="btn btn-primary add-btn add-btn-sm">
                                        <i class="fa fa-plus-circle"></i>Add more Batch
                                    </button>
                                </a>
                            </div>
                            {{-- Section For Add more Batch End --}}

                            {{-- Section For Test Series Start --}}
                            <div class="details-box row w-100 m-3">
                                <div class="form-group col-lg-6">
                                    <label for="employeeName" class="form-label">Test Series</label>
                                    <select name="test_series_id" id="test_series_id" class="js-ExamType form-control">
                                        <option value="">Select Test Series</option>
                                        @if ($testseries)
                                            @foreach ($testseries as $each_testseries)
                                                <option value="{{ $each_testseries->id }}">
                                                    {{ $each_testseries->test_series_name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <p class="text-danger test_series_id" style="font-style: italic; font-size: small;">
                                    </p>
                                </div>

                                <div class="form-group col-lg-6 subscribe">
                                    <label for="batchName" class="form-label">Subscribe Start Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="test_series_start_date" class="form-control"
                                        placeholder="DD-MM-YYYY" id="test_series_start_date" />
                                    <p class="text-danger test_series_start_date"
                                        style="font-style: italic; font-size: small;"></p>
                                </div>

                                <div class="form-group col-lg-6 subscribe">
                                    <label for="batchName" class="form-label">Subscribe End Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="test_series_end_date"
                                        class="form-control test_series_end_date1" placeholder="DD-MM-YYYY"
                                        id="test_series_end_date" />
                                    <p class="text-danger test_series_end_date"
                                        style="font-style: italic; font-size: small;"></p>
                                </div>

                            </div>
                            {{-- Section For Test Series Start --}}

                            <div class="form-group col-lg-12" id="new_new_test_series">

                            </div>
                            <input type="hidden" value="1" id="total_new_test_series"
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
                                            <option value="{{ $testseries->id }}">{{ $testseries->test_series_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-danger test_series_id" style="font-style: italic; font-size: small;"></p>
                            </div> --}}
                            {{-- Section for Test Series End --}}
                            <div class="col-lg-12"></div>
                            <div class="form-group col-lg-4">
                                <label for="standard" class="form-label">Standard/Class <span
                                        class="text-danger">*</span></label>
                                <select name="standard" id="standard"
                                    class="js-ExamType form-control form_input standard_type">
                                    <option value="">Standard/Class</option>
                                    @if ($classType)
                                        @foreach ($classType as $item)
                                            <option value="{{ $item->id }}">{{ $item->class_name }}</option>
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
                                            <option value="{{ $item->id }}">{{ $item->degree_name }}</option>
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
                                            <option value="{{ $item->id }}">{{ $item->trade_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-danger trade" style="font-style: italic; font-size: small;"></p>
                            </div>

                            <div class="test-footer col-lg-12">
                                <input type="hidden" name="edit_id" id="edit_id" value="0">
                                <input type="hidden" name='ed' id="ed" value="0">
                                <p id="success_msg" style="display: none;"></p>
                                <p class="text-danger student_add_error"
                                    style="font-style: italic; font-size: small; text-align: center;"></p>
                                <button type="button" id="batch_add_frm"
                                    class="btn btn-primary btn-streach font-book mt-6 fs-14 add_student">Create</button>
                                <a href="{{ route('admin.student.list') }}"
                                    class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
            <!-- //Add test practice set -->
            <!--// MAIN BODY CONTENT -->
        </div>
    </div>
@endsection
@section('scripts')
    @include('admin.scripts.student')
    <script type="text/javascript">
        function getDays(element) {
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
            } catch (error) {
                date = null;
            }
            return date;
        }

        // Add More Batch
        $('body').on('click', '.add_more_batch', function(e) {
            if (confirm("Do you want to Add Another Batch?")) {
                var batch_no = parseInt($('#total_new_batch').val()) + 1;

                var categories = <?php echo json_encode($category); ?>;

                var new_input = '';

                new_input += `
            <div class="details-box row m-1 w-100" id='new_${batch_no}'>
                <div class="form-group col-lg-6 mb-2">
                    <label for="employeeName" class="form-label">Category <span class="text-danger">*</span></label>
                      <select name="category_type_ids[]" id="category_type_id_${batch_no}"  class="js-ExamType form-control form_input select_multiple_category">
                        <option value="">Select Category</option>
        `;

                for (var i = 0; i < categories.length; i++) {
                    new_input += `
                <option value="${categories[i].id}">${categories[i].name}</option>
            `;
                }

                new_input += `
                    </select>
                    <p class="text-danger category_type_id" style="font-style: italic; font-size: small;"></p>
                </div>
        `;

                new_input += ` 
                    <div class="col-lg-6 mb-2">
                        <label for="employeeName" class="form-label">Batch</label>
                        <select name="batch_ids[]" id="batch_id_${batch_no}" class="js-ExamType form-control select_multiple_batch">
                        <option value="">Select Batch</option>                      
                        </select>
                        <p class="text-danger batch_id" style="font-style: italic; font-size: small;"></p>
                    </div>
                    <div class="form-group col-lg-6 subscribe_${batch_no}" style="display: none;">
                        <label for="batchName" class="form-label">Subscribe Start Date <span class="text-danger">*</span></label>
                        <input type="text" name="start_dates[]" class="form-control" placeholder="DD-MM-YYYY" id="start_date_${batch_no}" />
                        <p class="text-danger start_date" style="font-style: italic; font-size: small;"></p>
                    </div>

                    <div class="form-group col-lg-6 subscribe_${batch_no}" style="display: none;">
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

        //user click on remove
        $(document).on("click", ".remove_field", function(e) {
            e.preventDefault();
            if (confirm("Do you want to Remove this Batch?")) {
                $(this).parent('div').remove();
            }
        });

        // Add More Test Series
        $('body').on('click', '.add_more_test_series', function(e) {
            if (confirm("Do you want to Add Another Test Series?")) {
                var test_series = parseInt($('#total_new_test_series').val()) + 1;

                var testseries = <?php echo json_encode($testseries); ?>;

                var new_input = '';

                new_input += `
                <div class="details-box row m-1 w-100" id='new_${test_series}'>
                  <div class="form-group col-lg-6 mb-2">
                    <label for="employeeName" class="form-label">Test Series <span class="text-danger">*</span></label>
                      <select name="test_series_ids[]" id="test_series_id_${test_series}"  class="js-ExamType form-control form_input select_multiple_test_series">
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
                        <a class="test_series_remove_field  btn btn-sm btn-outline-warning">Remove</a> 
                    </div>
                </div>  
            </div>
        `;
                $('#new_new_test_series').append(new_input);
                $('#total_new_test_series').val(test_series);

                $(".test_series_start_date").datepicker({ 
                    dateFormat: 'dd-mm-yy',
                    minDate: 0, 
                    changeMonth: true,
                    changeYear: true,
                    todayHighlight: true,
                }).on( "change", function() {
                    $(".test_series_end_date").datepicker( "option", "minDate", getDays( this ) );
                });

                $(".test_series_end_date").datepicker({ 
                    dateFormat: 'dd-mm-yy',
                    minDate: 9, 
                    changeMonth: true,
                    changeYear: true,
                    todayHighlight: true,
                }).on( "change", function() {
                    $(".test_series_start_date").datepicker( "option", "maxDate", getDays( this ) );
                });
            }
        });

        //user click on remove
        $(document).on("click", ".test_series_remove_field", function(e) {
            e.preventDefault();
            if (confirm("Do you want to Remove this Test Series?")) {
                $(this).parent('div').parent('div').remove();
            }
        });
    </script>
@endsection

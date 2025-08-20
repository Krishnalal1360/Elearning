<script>
    $(document).ready(function() {
        //==========================Coupon List Page Start===============================//
        var dataTable = $('#student-manager').DataTable({
            scrollY: false,
            scrollX: true,
            scrollCollapse: true,
            order: [
                [6, "desc"]
            ],
            fixedColumns: {
                leftColumns: 0,
                rightColumns: 1
            },
            'processing': true,
            'serverSide': true,
            'serverMethod': 'post',
            'ajax': {
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                'url': student_list,
                'data': function(data) {
                    // Read values
                    var name_filter = $('#name_filter').val();

                    // Append to data
                    data.name_filter = name_filter;

                }
            },
            "drawCallback": function(settings) {
                // Here the response
                var response = settings.json;
                console.log(response);
                $('.total_batch').html('Total No of Batch: ' + response.iTotalDisplayRecords);
            },
            'columns': [{
                    data: 'full_name'
                },
                {
                    data: 'mobile'
                },
                {
                    data: 'email'
                },
                {
                    data: 'name'
                },
                {
                    data: 'class_type_id'
                },
                {
                    data: 'degree_type_id'
                },
                {
                    data: 'college_name'
                },
                {
                    data: 'created_at'
                },
                {
                    data: 'is_active'
                },
                {
                    data: 'action'
                },
            ],
            'columnDefs': [{
                'targets': [8],
                /* column index */
                'orderable': false,
                /* true or false */
            }]
        });

        $('body').on('keyup', '.name_search_filter', function() {
            dataTable.draw();
        });
        jQuery(document).on('change', '.standard_type', function() {
            var classTypeID = $(this).val();
            if (typeof classTypeID !== "undefined" && classTypeID) {
                jQuery.ajax({
                    url: get_degree_type_by_class_types_id,
                    method: 'post',
                    data: {
                        "classTypeID": classTypeID
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        var html = '';
                        console.log(data.result);
                        if (data.result.length === 0) {
                            $('#degree_type').removeClass('form_input');
                            // html += '<option value=""> No Data Found </option>';   
                            // jQuery('body').find("select#degreeType").prop('selectedIndex', 0);            
                            // jQuery('body').find("#degreeType").html(html).attr('disabled', 'disabled');
                            // jQuery('body').find("select#trade").prop('selectedIndex', 0);
                            // jQuery('body').find("#trade").html(html).attr('disabled', 'disabled'); 
                        } else {
                            $('#degree_type').addClass('form_input');
                            // html += '<option value="">Degree Type</option>'; 
                            // jQuery.each(data.result, function(i, item) { 
                            //     html += '<option value="'+ item.id +'" data-classtypeid="'+ item.class_type_id +'">'+ item.degree_name +'</option>';
                            // });
                            // jQuery('#degreeType').removeAttr('disabled'); 
                            // jQuery("#degreeType").html(html).show(); 
                            // jQuery('body').find("select#trade").prop('selectedIndex', 0);
                            // jQuery('body').find("#trade").html(html).attr('disabled', 'disabled'); 
                        }
                    }
                });
            }
        });
        jQuery(document).on('change', '.degree_type1', function() {
            var degreeTypeID = $(this).val();
            var classTypeID = $(this).find(':selected').data("classtypeid");
            if (typeof degreeTypeID !== "undefined" && degreeTypeID && classTypeID !== 'undefined' &&
                classTypeID) {
                jQuery.ajax({
                    url: get_trade_type_by_degree_types_id,
                    method: 'post',
                    data: {
                        "classTypeID": classTypeID,
                        "degreeTypeID": degreeTypeID
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        var html = '';
                        console.log(data.result)
                        if (data.result.length === 0) {
                            $('#trade').removeClass('form_input');
                            // html += '<option value=""> No Data Found </option>';  
                            // jQuery("select#trade").prop('selectedIndex', 0);             
                            // jQuery("#trade").html(html).attr('disabled', 'disabled');
                        } else {
                            $('#trade').addClass('form_input');
                            // html += '<option value="">Trade</option>'; 
                            // jQuery.each(data.result, function(i, item) {
                            //     html += '<option value="'+ item.id +'">'+ item.trade_name +'</option>';
                            // });
                            // jQuery('#trade').removeAttr('disabled'); 
                            // jQuery("#trade").html(html).show();  
                        }
                    }
                });
            }
        });
        $(document).on('change', '.select_category', function() {
            var catId = $(this).val();
            console.log('catId :', catId);
            if (catId != '') {
                $.ajax({
                    url: get_batch_list,
                    method: 'post',
                    data: {
                        "catId": catId
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        var html = '';
                        $('.subscribe').hide();
                        $('#start_date').removeClass('form_input');
                        $('#end_date').removeClass('form_input');
                        $('#ed').val('');
                        $('#start_date').val('');
                        $('#end_date').val('');
                        $('#end_date').prop('disabled', false);
                        if (data.result.length == 0) {
                            $("#batch_id").html('<option value=""> Select Batch </option>');
                        } else {
                            html += '<option value="">Select Batch</option>';
                            $.each(data.result, function(i, item) {
                                html += '<option value="' + item.id + '">' + item
                                    .batch_name + '</option>';
                            });
                            $("#batch_id").html(html).show();
                        }
                    }
                });
            } else {
                $("#batch_id").html('<option value=""> Select Batch </option>');
            }
        });
        $('body').on('change', '#batch_id', function() {
            if ($(this).val() > 0) {
                $('.subscribe').show();
                $('#start_date').addClass('form_input');
                $('#end_date').addClass('form_input');
                var edit_id = $('#edit_id').val();
                $.ajax({
                    url: get_batch_days,
                    method: 'post',
                    data: {
                        batch_id: $(this).val(),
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
                            // Prevent duplicate calendar instances
                            if ($('#start_date').data('datepicker')) {
                                $('#start_date').datepicker('destroy');
                            }
                            if ($('#end_date').data('datepicker')) {
                                $('#end_date').datepicker('destroy');
                            }
                            $("#start_date").datepicker({
                                dateFormat: 'dd-mm-yy',
                                minDate: data.result.startMin,
                                maxDate: data.result.startMax,
                                changeMonth: true,
                                changeYear: true,
                                todayHighlight: true,
                            }).on("change", function() {
                                $("#end_date").datepicker("option", "minDate",
                                    getDays(this));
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
                                $("#start_date").datepicker("option", "maxDate",
                                    getDays(this));
                            });
                        }
                    }
                });
            } else {
                $('.subscribe').hide();
                $('#start_date').removeClass('form_input');
                $('#end_date').removeClass('form_input');
            }

        })
        $('body').on('change', '#category_type_id, #start_date, #end_date, #standard, #degreeType, #trade',
            function() {
                $('#' + $(this).attr('name')).css('border', '1px solid #e8ebf3');
                $('.' + $(this).attr('name')).html('');
            })
        $('body').on('click',
            '#first_name, #last_name, #email_address, #phone_number, #educational_board, #college_name',
            function() {
                $('#' + $(this).attr('name')).css('border', '1px solid #e8ebf3');
                $('.' + $(this).attr('name')).html('');
            })
        // $('body').on('click', '.add_student', function(e) {
        //     e.preventDefault();
        //     var data;
        //     data = new FormData();
        //     var err = 0;
        //     data.append('firstName', $('#first_name').val());
        //     data.append('lastName', $('#last_name').val());
        //     data.append('emailAddress', $('#email_address').val());
        //     data.append('phoneNumber', $('#phone_number').val());
        //     data.append('educationalBoard', $('#educational_board').val());
        //     data.append('collegeName', $('#college_name').val());
        //     data.append('category_type_id', $('#category_type_id').val());
        //     data.append('standard', $('#standard').val());
        //     data.append('degreeType', $('#degree_type').val());
        //     data.append('trade', $('#trade').val());
        //     data.append('edit_id', $('#edit_id').val());
        //     data.append('batch_id', $('#batch_id').val());
        //     if ($('#test_series_id').val() != '') {
        //         data.append('test_series_id', $('#test_series_id').val());
        //     }
        //     if ($('#batch_id').val() != '') {
        //         data.append('start_date', $('#start_date').val());
        //         data.append('end_date', $('#end_date').val());
        //         data.append('ed', $('#ed').val());
        //     }


        //     console.log('data', data);
        //     var strData = $("#batch_add_frm").serialize();
        //     console.log('strData', strData);

        //     var that = $(this);
        //     that.attr('disabled', true);
        //     $(".form_input").each(function(item) {
        //         if ($(this).val() == '') {
        //             err = 1;
        //             $(this).css('border', '1px solid #f00');
        //             $('.' + $(this).attr('name')).html($(this).attr('name').replace('_', ' ')
        //                 .replace('_', ' ').replace('[]', ' ') + ' is required');
        //         }
        //     });
        //     if (err == 0) {
        //         jQuery.ajax({
        //             url: student_save,
        //             type: 'POST',
        //             // data: data,
        //             //data: strData.toString(),
        //             data: strData,
        //             processData: false,
        //             contentType: false,
        //            // dataType: 'text',
        //             headers: {
        //                 'X-CSRF-TOKEN': csrf_token,
        //                 '_token': csrf_token
        //             },
        //             success: function(data) {
        //                 if (data.status == 200) {
        //                     Swal.fire({
        //                         title: data.message,
        //                         confirmButtonColor: '#3085d6',
        //                         confirmButtonText: 'Ok'
        //                     }).then((result) => {
        //                         if (result.value) {
        //                             window.location.href = student_list;
        //                         }
        //                     });
        //                 } else {
        //                     $('.student_add_error').html(data.message);
        //                     that.attr('disabled', false);
        //                     if (typeof data.message.phoneNumber != "undefined" && data
        //                         .message.phoneNumber[0].length > 0) {
        //                         $('.phone_number').html(data.message.phoneNumber[0]).show();
        //                     } else {
        //                         $('.phone_number').html('').hide();
        //                     }
        //                 }
        //             },
        //             error: function(data) {
        //                 $('.student_add_error').html(data.message);
        //                 that.attr('disabled', false);
        //             }
        //         });
        //     } else {
        //         that.attr('disabled', false);
        //     }
        // });

        $('body').on('click', '.add_student', function(e) {
            e.preventDefault();
            var data = $("#batch_add_frm").serialize();
            var err = 0;

            var that = $(this);
            that.attr('disabled', true);
            $(".form_input").each(function(item) {
                if ($(this).val() == '') {
                    err = 1;
                    $(this).css('border', '1px solid #f00');
                    $('.' + $(this).attr('name')).html($(this).attr('name').replace('_', ' ')
                        .replace('_', ' ').replace('[]', ' ') + ' is required');
                }
            });
            if (err == 0) {
                $.ajax({
                    type: "post",
                    url: student_save,
                    data: data,
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        if (data.status == 200) {
                            Swal.fire({
                                title: data.message,
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Ok'
                            }).then((result) => {
                                if (result.value) {
                                    window.location.href = student_list;
                                }
                            });
                        } else {
                            $('.student_add_error').html(data.message);
                            that.attr('disabled', false);
                            if (typeof data.message.phoneNumber != "undefined" && data
                                .message.phoneNumber[0].length > 0) {
                                $('.phone_number').html(data.message.phoneNumber[0]).show();
                            } else {
                                $('.phone_number').html('').hide();
                            }
                        }
                    },
                    error: function(data) {
                        $('.student_add_error').html(data.message);
                        that.attr('disabled', false);
                    }
                });
            } else {
                that.attr('disabled', false);
            }
        });

        $('body').on('click', '.change_status', function(e) {
            var data;
            data = new FormData();
            data.append('sid', $(this).data("sid"));
            data.append('status', $(this).data("status"));
            if (confirm("Do you want to change status?")) {
                if (data) {
                    jQuery.ajax({
                        url: student_change_status,
                        method: 'post',
                        data: data,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': csrf_token,
                            '_token': csrf_token
                        },
                        success: function(data) {
                            console.log(data);
                            if (data.success == true) {
                                window.location.href = student_list;
                            } else {

                            }
                        }
                    });
                }
            }
        });
        $('body').on('click', '.student_delete', function(e) {
            var data;
            data = new FormData();
            data.append('id', $(this).data("id"));
            if (confirm("Do you want to delete?")) {
                if (data) {
                    jQuery.ajax({
                        url: student_delete,
                        method: 'post',
                        data: data,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': csrf_token,
                            '_token': csrf_token
                        },
                        success: function(data) {
                            console.log(data);
                            if (data.success == true) {
                                window.location.href = student_list;
                            } else {

                            }
                        }
                    });
                }
            }
            return false;
        });

        // Add more batch Start (Multiple Batch)
        $(document).on('change', '.select_multiple_category', function() {
            var category_id = $(this).val();
            var multiple_cat_id = $(this).attr("id");
            var multiple_category_id = multiple_cat_id.replace("category_type_id_", "");
            console.log('multiple_category_id : ', multiple_category_id);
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
                        console.log('data is :', data);
                        let new_batch_id = '#batch_id_' + multiple_category_id;
                        let start_date = '#start_date_' + multiple_category_id;
                        let end_date = '#end_date_' + multiple_category_id;
                        let subscribe = '.subscribe_' + multiple_category_id;
                        var html = '';
                        $(start_date).removeClass('form_input');
                        $(end_date).removeClass('form_input');
                        $('#ed').val('');
                        $(start_date).val('');
                        $(end_date).val('');
                        $(end_date).prop('disabled', false);
                        if (data.result.length == 0) {
                            $(new_batch_id).html(
                                '<option value=""> Select Batch </option>');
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

        $('body').on('change', '.select_multiple_batch', function() {
            let batch_id = $(this).val();
            let multiple_bat_id = $(this).attr("id");
            // Support ids coming from both Add page (batch_id_#) and Edit page (edit_batch_id_#)
            let multiple_batch_id = multiple_bat_id.replace("batch_id_", "");
            multiple_batch_id = multiple_batch_id.replace("edit_batch_id_", "");

            let new_batch_id = '#batch_id_' + multiple_batch_id;
            let start_date = '#start_date_' + multiple_batch_id;
            let end_date = '#end_date_' + multiple_batch_id;
            // let ed = '#ed'+multiple_batch_id;
            let subscribe = '.subscribe_' + multiple_batch_id;

            if ($(this).val() > 0) {
                $(subscribe).show();
                $(start_date).addClass('form_input');
                $(end_date).addClass('form_input');
                let edit_id = $('#edit_id').val();
                $.ajax({
                    url: get_batch_days,
                    method: 'post',
                    data: {
                        batch_id: batch_id,
                        edit_id: edit_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        if (data.success == true) {
                            // $(ed).val(data.result.end_date);
                            $(start_date).val(data.result.start_date);
                            $(end_date).val(data.result.end_date);
                            if (data.result.paid_type == 0) {
                                $(end_date).prop('readonly', true);
                                //prop('disabled', true);
                            } else {
                                $(end_date).prop('readonly', false);
                                // $(end_date).prop('disabled', false);
                            }
                            // Destroy existing calendars if any
                            if ($(start_date).data('datepicker')) {
                                $(start_date).datepicker('destroy');
                            }
                            if ($(end_date).data('datepicker')) {
                                $(end_date).datepicker('destroy');
                            }
                            $(start_date).datepicker({
                                dateFormat: 'dd-mm-yy',
                                minDate: data.result.startMin,
                                maxDate: data.result.startMax,
                                changeMonth: true,
                                changeYear: true,
                                todayHighlight: true,
                            }).on("change", function() {
                                //$(end_date).datepicker("option", "minDate", getDays(this));
                            });

                            $(end_date).datepicker({
                                dateFormat: 'dd-mm-yy',
                                minDate: data.result.endMin,
                                maxDate: data.result.endMax,
                                changeMonth: true,
                                changeYear: true,
                                todayHighlight: true,
                            }).on("change", function() {
                                //$(start_date).datepicker("option", "maxDate",getDays(this));
                            });
                        }
                    }
                });
            } else {
                $(subscribe).hide();
                $(start_date).removeClass('form_input');
                $(end_date).removeClass('form_input');
            }

        });
        // Add more batch end

        //Fallback: initialize datepicker on focus for dynamically added batch date fields
        $(document).on('focus', 'input[id^="start_date_"]', function() {
            if (!$(this).data('datepicker')) {
                $(this).datepicker({
                    dateFormat: 'dd-mm-yy',
                    changeMonth: true,
                    changeYear: true,
                    todayHighlight: true,
                });
            }
        });
        $(document).on('focus', 'input[id^="end_date_"]', function() {
            if (!$(this).data('datepicker')) {
                $(this).datepicker({
                    dateFormat: 'dd-mm-yy',
                    changeMonth: true,
                    changeYear: true,
                    todayHighlight: true,
                });
            }
        });

        //Validation for Phone Number 
        document.getElementById('phone_number').addEventListener('keyup', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            let phoneValueLength = this.value.length;

            let greaterThanTen = (phoneValueLength !== 10) && (this.value !== '') ? 1 : 0;
            switch (greaterThanTen) {
                case 1:
                    $('.phone_number').text('* Please Enter 10 Digit Phone Number');
                    break;
                case 0:
                    $('.phone_number').text('');
                    break;
            }
        });

        // Add more test series Start (Multiple test series)

        $("#test_series_start_date").datepicker({ 
            dateFormat: 'dd-mm-yy',
            minDate: 0, 
            changeMonth: true,
            changeYear: true,
            todayHighlight: true,
        }).on( "change", function() {
            $("#test_series_end_date").datepicker( "option", "minDate", getDays( this ) );
        });

        $("#test_series_end_date").datepicker({ 
            dateFormat: 'dd-mm-yy',
            minDate: 9, 
            changeMonth: true,
            changeYear: true,
            todayHighlight: true,
        }).on( "change", function() {
            // console.log(getDate( this ));
            $("#test_series_start_date").datepicker( "option", "maxDate", getDays( this ) );
        });
        
        $('body').on('change', '.select_multiple_test_series', function() {
            let test_series_id = $(this).val();
            let multiple_bat_id = $(this).attr("id");
            let multiple_test_series_id = multiple_bat_id.replace("test_series_id_", "");

            let new_test_series_id = '#test_series_id_' + multiple_test_series_id;
            let start_date = '#test_series_start_date_' + multiple_test_series_id;
            let end_date = '#test_series_end_date_' + multiple_test_series_id;
            // let ed = '#ed'+multiple_test_series_id;
            let subscribe = '.subscribe_' + multiple_test_series_id;

            if ($(this).val() > 0) {
                $(subscribe).show();
                $(start_date).addClass('form_input');
                $(end_date).addClass('form_input');
                let edit_id = $('#edit_id').val();
                $.ajax({
                    url: get_test_series_days,
                    method: 'post',
                    data: {
                        test_series_id: test_series_id,
                        edit_id: edit_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data) {
                        if (data.success == true) {
                            // $(ed).val(data.result.end_date);
                            $(start_date).val(data.result.start_date);
                            $(end_date).val(data.result.end_date);
                            if (data.result.paid_type == 0) {
                                // $(end_date).prop('readonly', true);
                                //prop('disabled', true);
                            } else {
                                // $(end_date).prop('readonly', false);
                                // $(end_date).prop('disabled', false);
                            }
                            // Destroy existing calendars if any before reinit
                            if ($(start_date).data('datepicker')) {
                                $(start_date).datepicker('destroy');
                            }
                            if ($(end_date).data('datepicker')) {
                                $(end_date).datepicker('destroy');
                            }
                            $(start_date).datepicker({
                                dateFormat: 'dd-mm-yy',
                                minDate: data.result.startMin,
                                maxDate: data.result.startMax,
                                changeMonth: true,
                                changeYear: true,
                                todayHighlight: true,
                            }).on("change", function() {
                                $(end_date).datepicker("option", "minDate", getDays(this));
                            });

                            $(end_date).datepicker({
                                dateFormat: 'dd-mm-yy',
                                minDate: data.result.endMin,
                                maxDate: data.result.endMax,
                                changeMonth: true,
                                changeYear: true,
                                todayHighlight: true,
                            }).on("change", function() {
                                $(start_date).datepicker("option", "maxDate",getDays(this));
                            });
                        }
                    }
                });
            } else {
                $(subscribe).hide();
                $(start_date).removeClass('form_input');
                $(end_date).removeClass('form_input');
            }

        });
        // Add more test series end
    })
</script>

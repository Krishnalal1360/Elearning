<script>
$(document).ready(function(){
//==========================Test List Page Start===============================//
    var dataTable = $('#test-manager').DataTable({
        scrollY:        false,
        scrollX:        true,
        scrollCollapse: true,
        fixedColumns:{
            leftColumns: 0,
            rightColumns: 1
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post', 
        'ajax': {
            headers: {
                'X-CSRF-TOKEN': csrf_token,
                '_token' : csrf_token
            },
            'url':base_url+'admin/test-series/test/list/'+testSeriesId,
            'data': function(data) {
                // Read values
                var name_filter = $('#name_filter').val();
                // Append to data
                data.name_filter = name_filter; 
            }
        },
        "drawCallback": function (settings) { 
            // Here the response
            var response = settings.json;
            $('.total_test').html('Total No of Test: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'test_name' },
            { data: 'all_subject_name' },
            { data: 'test_duration' },
            { data: 'no_of_questions' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [4], /* column index */
            'orderable': false, /* true or false */
        }]
    });
    $('body').on('keyup', '.name_search_filter', function() {
        dataTable.draw();
    })
//==========================Test Add Start===============================//
    $('body').on('click', '.add_test', function(e) {
        e.preventDefault();
        var err = 0;
        var that = $(this);
        that.attr('disabled', true);
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            if($.trim($(this).val())=='') {
                err = 1;
                $(this).css('border', '1px solid #f00');   
                $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');                   
            }  
        }); 
        if($.trim($('.test_name').val()) == '') {
            err = 1;
            $('.test_name').css('border', '1px solid #f00'); 
            $('.name').html('name is required');
        } 
        if($.trim($('.test_duration1').val()) < 1) {
            err = 1;
            $('.test_duration1').css('border', '1px solid #f00'); 
            $('.test_duration').html('test duration value should be greater than zero');
        } 
        if($.trim($('.test_questions_number1').val()) < 1) {
            err = 1;
            $('.test_questions_number1').css('border', '1px solid #f00'); 
            $('.test_questions_number').html('test question number should be greater than zero');
        }        
        if(err == 0) {
            $.ajax({
                data : new FormData($('#test_add_frm')[0]),
                url: test_save_update,
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token' : csrf_token
                }, 
                contentType: false,
                processData: false,    
                dataType: 'JSON',
                success:function (data) {
                    if (data.status == 200) {
                        Swal.fire({
                        title: data.message,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                        }).then((result) => {
                            if (result.value) {
                                window.location.href= test_list;
                            }
                        })
                    } else {
                        $('.test_add_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.test_add_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
//==========================Test Edit Start===============================//
    $('body').on('click', '.edit_test', function(e) {
        e.preventDefault();
        var err = 0;
        var that = $(this);
        that.attr('disabled', true);
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            if($.trim($(this).val())=='') {
                err = 1;
                $(this).css('border', '1px solid #f00');   
                $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');                   
            }  
        });
        if($.trim($('.test_name').val()) == '') {
            err = 1;
            $('.test_name').css('border', '1px solid #f00'); 
            $('.name').html('name is required');
        } 
        if($.trim($('.test_duration1').val()) < 1) {
            err = 1;
            $('.test_duration1').css('border', '1px solid #f00'); 
            $('.test_duration').html('test duration value should be greater than zero');
        } 
        if($.trim($('.test_questions_number1').val()) < 1) {
            err = 1;
            $('.test_questions_number1').css('border', '1px solid #f00'); 
            $('.test_questions_number').html('test question number should be greater than zero');
        }         
        if(err == 0) {
            $.ajax({
                data : new FormData($('#test_edit_frm')[0]),
                url: test_save_update,
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token' : csrf_token
                }, 
                contentType: false,
                processData: false,    
                dataType: 'JSON',
                success:function (data) {
                    if (data.status == 200){
                        Swal.fire({
                        title: data.message,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                        }).then((result) => {
                            if (result.value) {
                                window.location.href= test_list;
                            }
                        })
                    } else {
                        $('.test_edit_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.test_edit_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
    $('body').on('keyup', '.test_name', function() {
        $(this).css('border', '1px solid #e8ebf3');
        $('.'+$(this).attr('name')).html('');
    })
    $('.test_questions_number1, .test_duration1').keypress(function(e) {
        $('.'+$(this).attr('name')).html('');
        $(this).css('border', '1px solid #e8ebf3');
        var input_value = this.value;
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
            e.preventDefault();
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' should be digit');
            return false;
        }                            
    });
    $('body').on('keyup', '.test_questions_number1', function() {
        var test_question_count = $(this).val();
        if(test_question_count > 200) {
            $(this).val('');
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' should be maximum 200 questions');
        }
    })
//==========================Test Status Change Start========================//
    $('body').on('click', '.test_status', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: test_status,
                        type: "POST",
                        headers: {
                            'X-CSRF-TOKEN': csrf_token,
                            '_token' : csrf_token
                        }, 
                        success:function (data) {
                            if (data.status == 200) {
                                dataTable.draw();
                                Swal.fire(data.message);
                            } else {
                                Swal.fire(data.message);
                                that.attr('disabled', false);
                            }
                        }, error:function (data) { 
                            Swal.fire('Something is wrong, please try again');
                            that.attr('disabled', false);           
                        }
                    })
                }
            })   
    })
//==========================Test Delete Start===============================//
    $('body').on('click', '.test_delete', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Delete?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: test_delete,
                        type: "POST",
                        headers: {
                            'X-CSRF-TOKEN': csrf_token,
                            '_token' : csrf_token
                        }, 
                        success:function (data) {
                            if (data.status == 200) {
                                dataTable.draw();
                                Swal.fire(data.message);
                            } else {
                                Swal.fire(data.message);
                                that.attr('disabled', false);
                            }
                        }, error:function (data) { 
                            Swal.fire('Something is wrong, please try again');
                            that.attr('disabled', false);           
                        }
                    })
                }
            })   
    })
})
</script>
<script>
$(document).ready(function(){
//==========================Test Series List Page Start===============================//
    var dataTable = $('#test-series-manager').DataTable({
        scrollY:        false,
        scrollX:        true,
        scrollCollapse: true,
         fixedColumns:   {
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
            'url':test_series_list,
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
            $('.total_test_series').html('Total No of Test Series: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'test_series_name' },
            { data: 'name' },
            { data: 'test_series_image' },
            { data: 'test_series_description' },
            { data: 'subjects' },
            { data: 'no_of_test' },
            { data: 'validity' },
            { data: 'price' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [7,8], /* column index */
            'orderable': false, /* true or false */
        }]
    });
    $('body').on('keyup', '.name_search_filter', function() {
        dataTable.draw();
    })
    $('body').on('mouseover', '.more_subject', function(e) {
       var rowData = $(this).attr('data-title');
       $(this).children().next().html(rowData)
       //if (!$(this).children().next().is(':visible')) $(this).prev().show()
    }) 
//==========================Test Series Add Start===============================//
    $('body').on('change', '.paid_type', function() {
        var type = $(this).val();
        if(type == 1){
            $('.paid').show();
            $('.price1').addClass('form_input');
            $('.paidt').removeClass('col-lg-6');
            $('.paidt').addClass('col-lg-4');
        }else{
            $('.paid').hide();
            $('.price1').removeClass('form_input');
            $('.paidt').removeClass('col-lg-4');
            $('.paidt').addClass('col-lg-6');
        }
    })
    $('.price1').keypress(function(e) {
        $('.'+$(this).attr('name')).html('');
        $(this).css('border', '1px solid #e8ebf3');
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57) && (e.which != 46 || $(this).val().indexOf('.') != -1)) {
            e.preventDefault();
            var that = $(this);
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Test Series Price Should Be Digit');
            return false;
        }
        var number = ($(this).val().split('.'));
        if (number[1].length > 1) {
          e.preventDefault();
          err = 1;
          var price = parseFloat(that.val()) || 0;
          that.val(price.toFixed(2)); 
          return false; 
        }
    });
    $('.price1').keyup(function(e) {
        var that = $(this);
        e.preventDefault();
        var inputVal = that.val();
        if(inputVal != '') {
            if(inputVal.length == 1 && inputVal == '.') {
                $('.price1').css('border', '1px solid #f00');
                $('.price').html('Test Series Price Should Be Digit'); 
                $('.price1').val('');
                return false;
            }
        };
    });
    $('.discount_price1').keypress(function(e) {
        $('.'+$(this).attr('name')).html('');
        $(this).css('border', '1px solid #e8ebf3');
        var input_value = this.value;
        var price = $('.price1').val();
        if(price == '') {
            e.preventDefault();
            err = 1;
            $('.price1').css('border', '1px solid #f00');
            $('.price').html('Please Insert Price First');
            $(this).val('');
            return false;
        }
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57) && (e.which != 46 || $(this).val().indexOf('.') != -1)) {
            e.preventDefault();
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Test Series Discount Price Should Be Digit');
            return false;
        }   
        var number = ($(this).val().split('.'));
        if (number[1].length > 1) {
          e.preventDefault();
          err = 1;
          var price = parseFloat(input_value) || 0;
          $('.'+$(this).attr('name')).val(price.toFixed(2)); 
          return false; 
        }                          
    });
    $('.discount_price1').keyup(function(e) {
        var input_value = this.value;
        var price = $('.price1').val();
        var inputVal = that.val();
        if(inputVal != '') {
            if(inputVal.length == 1 && inputVal == '.') {
                $('.discount_price1').css('border', '1px solid #f00');
                $('.discount_price').html('Test Series Discount Price Should Be Digit'); 
                $('.discount_price1').val('');
                return false;
            }
        };
        if(parseInt(input_value) >= parseInt(price)){
            e.preventDefault();
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Test Series Discount Price Should Be Less From Batch Price'); 
            $(this).val('');
            return false; 
        }
    });
    $('body').on('keyup', '.test_series_description1', function() {
        $(this).css('border', '1px solid #e8ebf3'); 
        $('.'+$(this).attr('name')).html('');
    })
    // $('body').on('change', '.category_name1, .subject_name1', function() {
    //     $('#'+$(this).attr('name')).css('border', '1px solid #e8ebf3'); 
    //     $('.'+$(this).attr('name')).html('');
    // })
    $('.maximum_test_attempt1').keypress(function(e) {
        $('.'+$(this).attr('name')).html('');
        $(this).css('border', '1px solid #e8ebf3');
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57) && (e.which != 46 || $(this).val().indexOf('.') != -1)) {
            e.preventDefault();
            var that = $(this);
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Maximum Test Attempt1 Should Be Digit');
            return false;
        }
    });
    $('body').on('click', '.add_test_series', function(e) {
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
        if($.trim($('.subject_name1').val()) == '') {
            err = 1;
            $('.subject_name1').css('border', '1px solid #f00'); 
            $('.subject_name').html('please select subject name');
        }
        if(parseFloat($('.price1').val()) < parseFloat($('.discount_price1').val())) {
            err = 1;
            $('.discount_price1').css('border','1px solid #f00');
            $('.discount_price').html('discount price must be less then price');
        }       
        if(err == 0) {
            $.ajax({
                data : new FormData($('#test_series_add_frm')[0]),
                url: test_series_save_update,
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
                                window.location.href= test_series_list;
                            }
                        })
                    } else {
                        $('.test_series_add_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.test_series_add_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
//==========================Test Series Edit Start===============================//
    $('body').on('click', '.edit_test_series', function(e) {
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
        if($.trim($('.subject_name1').val()) == '') {
            err = 1;
            $('.subject_name1').css('border', '1px solid #f00'); 
            $('.subject_name').html('please select subject name');
        }  
        if(parseFloat($('.price1').val()) < parseFloat($('.discount_price1').val())) {
            err = 1;
            $('.discount_price1').css('border','1px solid #f00');
            $('.discount_price').html('discount price must be less then price');
        }              
        if(err == 0) {
            $.ajax({
                data : new FormData($('#test_series_edit_frm')[0]),
                url: test_series_save_update,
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
                                window.location.href= test_series_list;
                            }
                        })
                    } else {
                        $('.test_series_edit_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.test_series_edit_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
    $('body').on('keyup', '.test_series_name', function() {
        $(this).css('border', '1px solid #e8ebf3');
        $('.'+$(this).attr('name')).html('');
    })
    $('body').on('change', '#logo_upload', function () {
        $('.add_image').html('');
        var reader = new FileReader();
        reader.readAsDataURL(this.files[0]); 
        var that = $(this);
        reader.onload = function(e) {
            img = new Image();
            img.src = e.target.result;
            img.onload = function () {
                var height = this.height;
                var width = this.width;
                var imgData = e.target.result;
                var decode = imgData.split(';');
                var decodeAgain = decode[0].split('/').pop();
                if(decodeAgain == 'jpeg' || decodeAgain == 'png' || decodeAgain == 'jpg' ) {
                    if(width >= 250 && height >= 250) {
                        $('#logo_upload').parent().children().attr('src',e.target.result);
                    } else{
                        $('.add_image').html('** Recomended image size 250px X 250px');
                        that.val('');
                    }
                } else {
                    $('.add_image').html('** Image should be "Jpeg, Png, Jpg"');
                }
            };  
        }
    });
//==========================Test Series Status Change Start========================//
    $('body').on('click', '.test_series_status', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: test_series_status,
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
//==========================Test Series Delete Start===============================//
    $('body').on('click', '.test_series_delete', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Delete?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: test_series_delete,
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
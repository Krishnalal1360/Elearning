<script>
$(document).ready(function(){
//==========================Batch List Page Start===============================//
    var dataTable = $('#batch-manager').DataTable({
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
            'url':batch_list,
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
            $('.total_batch').html('Total No of Batch: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'batch_name' },
            { data: 'is_active' },
            // { data: 'is_publish' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [2], /* column index */
            'orderable': false, /* true or false */
        }]
    });
    $('body').on('keyup', '.name_search_filter', function() {
        dataTable.draw();
    })
//==========================Batch Add Start===============================//
    $('body').on('change', '.paid_type', function() {
        var type = $(this).val();
        if(type == 1){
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
    })
    var specialChars = "<>@!#$%^&*_+[]{}?:;|'\"\\,/~`-=.";
    var check = function(string){
        for(i = 0; i < specialChars.length;i++){
            if(string.indexOf(specialChars[i]) > -1){
                return true
            }
        }
        return false;
    }
    $('body').on('keyup', '.batch_name1', function(e) {
        var that = $(this).val();
        $(this).css('border', '1px solid #e8ebf3');
        $('.'+$(this).attr('name')).html('');
        var err = 0;
        var s = that.slice(-1);
        if(check(that) == true) {
            $(this).val(that.replace(s, '')); 
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Alphabet Numeric Only');
        }
    });
    // $('body').bind("cut copy paste", function(e) {
    //     e.preventDefault();
    // });
    $('.price1').keypress(function(e) {
        $('.'+$(this).attr('name')).html('');
        $(this).css('border', '1px solid #e8ebf3');
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57) && (e.which != 46 || $(this).val().indexOf('.') != -1)) {
            e.preventDefault();
            var that = $(this);
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Price Should Be Digit');
            return false;
        }
        if($(this).val().indexOf('.') != -1) {
            var number = ($(this).val().split('.'));
            if (number[1].length > 1) {
              e.preventDefault();
              err = 1;
              var price = parseFloat(that.val()) || 0;
              that.val(price.toFixed(2)); 
              return false; 
            }
        }
    });
    $('.price1').keyup(function(e) {
        var timeout;
        var delay = 1000;
        var that = $(this);
        e.preventDefault();
        var inputVal = that.val();
        if(inputVal != '') {
            if(inputVal.length == 1 && inputVal == '.') {
                $('.price1').css('border', '1px solid #f00');
                $('.price').html('Price Should Be Digit'); 
                $('.price1').val('');
                $('.live_class_video_yearly1').val('');
                $('.live_class_video_yearly_hidden').val('');
                return false;
            }
        }
        if(timeout) {
            clearTimeout(timeout);
        }
        timeout = setTimeout(function() {
            var input_value = that.val();
            var discount_price = $('.discount_price1').val();
            if(e.which != 8) {
                myFunction(input_value, discount_price);
            }
            if(discount_price == '') {
                $('.live_class_video_yearly1').val(input_value);
                $('.live_class_video_yearly_hidden').val(input_value);
            } else {
                $('.live_class_video_yearly1').val(discount_price);
                $('.live_class_video_yearly_hidden').val(discount_price);
            }
        }, delay);
    });
    function myFunction(input_value, discount_price) {
        if(parseInt(discount_price) >= parseInt(input_value)){
            $('.price1').css('border', '1px solid #f00');
            $('.price').html('Batch Price Should Be Grater Thab Batch Discount Price'); 
            $('.price1').val('');
            $('.live_class_video_yearly1').val('');
            $('.live_class_video_yearly_hidden').val('');
            return false; 
        }
    }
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
            $('.live_class_video_yearly1').val('');
            $('.live_class_video_yearly_hidden').val('');
            return false;
        }
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57) && (e.which != 46 || $(this).val().indexOf('.') != -1)) {
            e.preventDefault();
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Batch Discount Price Should Be Digit');
            return false;
        }   
        if($(this).val().indexOf('.') != -1) {
            var number = ($(this).val().split('.'));
            if (number[1].length > 1) {
              e.preventDefault();
              err = 1;
              var price = parseFloat(input_value) || 0;
              $('.'+$(this).attr('name')).val(price.toFixed(2)); 
              return false; 
            }  
        }                        
    });
    $('.discount_price1').keyup(function(e) {
        var input_value = this.value;
        var price = $('.price1').val();
        var inputVal = this.value;
        if(inputVal != '') {
            if(inputVal.length == 1 && inputVal == '.') {
                err = 1;
                $(this).css('border', '1px solid #f00');
                $('.'+$(this).attr('name')).html('Batch Discount Price Should Be Digit'); 
                $(this).val('');
                $('.live_class_video_yearly1').val('');
                $('.live_class_video_yearly_hidden').val('');
                return false;
            }
        }
        if(parseInt(input_value) >= parseInt(price)){
            e.preventDefault();
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Batch Discount Price Should Be Less From Batch Price'); 
            $(this).val('');
            $('.live_class_video_yearly1').val('');
            $('.live_class_video_yearly_hidden').val('');
            return false; 
        }
        if(input_value != '') {
            $('.live_class_video_yearly1').val($(this).val());
            $('.live_class_video_yearly_hidden').val($(this).val());
        } else {
            $('.live_class_video_yearly1').val(price);
            $('.live_class_video_yearly_hidden').val(price);
        } 
    });
    $('body').on('keypress', '.live_class_monthly1, .live_class_half_yearly1, .live_class_yearly1, .video_monthly1, .video_half_yearly1, .video_yearly1, .live_class_video_monthly1, .live_class_video_half_yearly1, .live_class_video_yearly1', function(e) {
        $('.'+$(this).attr('name')).html('');
        $(this).css('border', '1px solid #e8ebf3');
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57) && (e.which != 46 || $(this).val().indexOf('.') != -1)) {
            e.preventDefault();
            var that = $(this);
            err = 1;
            $(this).css('border', '1px solid #f00');
            $('.'+$(this).attr('name')).html('Price Should Be Digit');
            return false;
        }
        if($(this).val().indexOf('.') != -1) {
            var number = ($(this).val().split('.'));
            if (number[1].length > 1) {
              e.preventDefault();
              err = 1;
              var price = parseFloat(that.val()) || 0;
              that.val(price.toFixed(2)); 
              return false; 
            }
        }
    });
    $('body').on('keyup', '.live_class_monthly1, .live_class_half_yearly1, .live_class_yearly1, .video_monthly1, .video_half_yearly1, .video_yearly1, .live_class_video_monthly1, .live_class_video_half_yearly1, .live_class_video_yearly1', function(e) {
        var timeout;
        var timeout1;
        var delay = 1000;
        var delay1 = 100;
        var that = $(this);
        var inputVal = that.val();
        if(inputVal != '') {
            if(inputVal.length == 1 && inputVal == '.') {
                $(this).css('border', '1px solid #f00');
                $('.'+$(this).attr('name')).html('Subscription Price Should Be Digit'); 
                $(this).val('');
                return false;
            }
        }
        e.preventDefault();
        // if(timeout) {
        //     clearTimeout(timeout);
        // }
        // timeout = setTimeout(function() {
        //     var live_class_monthly = $('.live_class_monthly1').val();
        //     var live_class_half_yearly = $('.live_class_half_yearly1').val();
        //     var live_class_yearly = $('.live_class_yearly1').val();

        //     var video_monthly = $('.video_monthly1').val();
        //     var video_half_yearly = $('.video_half_yearly1').val();
        //     var video_yearly = $('.video_yearly1').val();

        //     var live_class_video_monthly = $('.live_class_video_monthly1').val();
        //     var live_class_video_half_yearly = $('.live_class_video_half_yearly1').val();
        //     var live_class_video_yearly = $('.live_class_video_yearly_hidden').val();
        //     if(e.which != 8) {
        //         //Live Class
        //         if(parseFloat(live_class_monthly) >= parseFloat(live_class_half_yearly) && live_class_half_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             if($('.'+that.attr('name') == 'live_class_monthly')) {
        //                 $('.'+that.attr('name')).html('Live Class Monthly Should Be Less Than Live Class Half Yearly'); 
        //             } else {
        //                 $('.'+that.attr('name')).html('Live Class Monthly Should Be Greater Than Live Class Half Yearly'); 
        //             }
        //             that.val('');
        //             return false;
        //         }
        //         if(live_class_monthly == '' && live_class_half_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             $('.live_class_monthly1').css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Live Class Monthly Price First');
        //             that.val('');
        //             return false;
        //         }
        //         if(parseFloat(live_class_half_yearly) >= parseFloat(live_class_yearly) && live_class_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             if($('.'+that.attr('name') == 'live_class_half_yearly')) {
        //                 $('.'+that.attr('name')).html('Live Class Half Yearly Should Be Less Than Live Class Yearly'); 
        //             } else {
        //                 $('.'+that.attr('name')).html('Live Class Half Yearly Should Be Greater Than Live Class Yearly'); 
        //             }
        //             that.val('');
        //             return false;
        //         }
        //         if(live_class_monthly == '' && live_class_half_yearly == '' && live_class_yearly > 0) {
        //             $('.live_class_monthly1').css('border', '1px solid #f00');
        //             $('.live_class_half_yearly1').css('border', '1px solid #f00');
        //             that.css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Live Class Monthly And Live Class Half Yealy Price First');
        //             that.val('');
        //             return false;
        //         }
        //         if(live_class_monthly == '' && live_class_half_yearly != '' && live_class_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             $('.live_class_monthly1').css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Live Class Monthly Price First');
        //             that.val('');
        //             return false;
        //         }
        //         if(live_class_monthly != '' && live_class_half_yearly == '' && live_class_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             $('.live_class_half_yearly1').css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Live Class Half Yealy Price First');
        //             that.val('');
        //             return false;
        //         }

        //         //Video
        //         if(parseFloat(video_monthly) >= parseFloat(video_half_yearly) && video_half_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             if($('.'+that.attr('name') == 'video_monthly')) {
        //                 $('.'+that.attr('name')).html('Video Monthly Should Be Less Than Video Half Yearly'); 
        //             } else {
        //                 $('.'+that.attr('name')).html('Video Monthly Should Be Greater Than Video Half Yearly'); 
        //             }
        //             that.val('');
        //             return false;
        //         }
        //         if(video_monthly == '' && video_half_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             $('.video_monthly1').css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Video Monthly Price First');
        //             that.val('');
        //             return false;
        //         }
        //         if(parseFloat(video_half_yearly) >= parseFloat(video_yearly) && video_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             if($('.'+that.attr('name') == 'video_half_yearly')) {
        //                 $('.'+that.attr('name')).html('Video Half Yearly Should Be Less Than Video Yearly'); 
        //             } else {
        //                 $('.'+that.attr('name')).html('Video Half Yearly Should Be Greater Than Video Yearly'); 
        //             }
        //             that.val('');
        //             return false;
        //         }
        //         if(video_monthly == '' && video_half_yearly == '' && video_yearly > 0) {
        //             $('.video_monthly1').css('border', '1px solid #f00');
        //             $('.video_half_yearly1').css('border', '1px solid #f00');
        //             that.css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Video Monthly And Video Half Yealy Price First');
        //             that.val('');
        //             return false;
        //         }
        //         if(video_monthly == '' && video_half_yearly != '' && video_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             $('.video_monthly1').css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Video Monthly Price First');
        //             that.val('');
        //             return false;
        //         }
        //         if(video_monthly != '' && video_half_yearly == '' && video_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             $('.video_half_yearly1').css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Video Half Yealy Price First');
        //             that.val('');
        //             return false;
        //         }

        //         //Live Class + Video
        //         if(parseFloat(live_class_video_monthly) >= parseFloat(live_class_video_half_yearly) && live_class_video_half_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             if($('.'+that.attr('name') == 'live_class_video_monthly')) {
        //                 $('.'+that.attr('name')).html('Live Class Video Monthly Should Be Less Than Live Class Video Half Yearly'); 
        //             } else {
        //                 $('.'+that.attr('name')).html('Live Class Video Monthly Should Be Greater Than Live Class Video Half Yearly'); 
        //             }
        //             that.val('');
        //             return false;
        //         }
        //         if(live_class_video_monthly == '' && live_class_video_half_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             $('.live_class_video_monthly1').css('border', '1px solid #f00');
        //             $('.'+that.attr('name')).html('Please Insert Live Class Video Monthly Price First');
        //             that.val('');
        //             return false;
        //         }
        //         if(parseFloat(live_class_video_half_yearly) >= parseFloat(live_class_video_yearly) && live_class_video_yearly > 0) {
        //             that.css('border', '1px solid #f00');
        //             if($('.'+that.attr('name') == 'video_half_yearly')) {
        //                 $('.'+that.attr('name')).html('Live Class Video Half Yearly Should Be Less Than Live Class Video Yearly'); 
        //             } else {
        //                 $('.'+that.attr('name')).html('Live Class Video Half Yearly Should Be Greater Than Live Class Video Yearly'); 
        //             }
        //             that.val('');
        //             return false;
        //         }
        //     }
        // }, delay);
        // if(timeoutt) {
        //     clearTimeout(timeoutt);
        // }
        // timeoutt = setTimeout(function() {
        //     var input_value = that.val();
        //     if(parseInt(input_value) == 0) {
        //         that.val('');
        //         return false;
        //     }
        // }, delay1);
    });
    $('body').on('keyup', '.batch_description1', function() {
        $(this).css('border', '1px solid #e8ebf3'); 
        $('.'+$(this).attr('name')).html('');
    })
    $('body').on('change', '.category1, #start_date, #end_date', function() {
        $('#'+$(this).attr('name')).css('border', '1px solid #e8ebf3'); 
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
    $('body').on('click', '.add_batch', function(e) {
        e.preventDefault();
        var err = 0;
        var that = $(this);
        that.attr('disabled', true);
        var count = 0;
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            if($.trim($(this).val())=='') {
                if($(this).hasClass('accod')) {
                    count++;
                }
                err = 1;
                $(this).css('border', '1px solid #f00');   
                $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');                   
            }  
        }); 
        if(count > 0) {
            if($('.accordion-toggle').hasClass('collapsed')) {
                $('.accordion-toggle').click();
            }
        }       
        if(err == 0) {
            $.ajax({
                data : new FormData($('#batch_add_frm')[0]),
                url: batch_save_update,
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
                                window.location.href= batch_list;
                            }
                        })
                    } else {
                        $('.batch_add_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.batch_add_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
//==========================Category Edit Start===============================//
    $('body').on('click', '.edit_batch', function(e) {
        e.preventDefault();
        var err = 0;
        var count = 0;
        var that = $(this);
        that.attr('disabled', true);
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            if($.trim($(this).val())=='') {
                if($(this).hasClass('accod')) {
                    count++;
                }
                err = 1;
                $(this).css('border', '1px solid #f00');  
                $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');                   
            }  
        });
        if(count > 0) {
            if($('.accordion-toggle').hasClass('collapsed')) {
                $('.accordion-toggle').click();
            }
        }          
        if(err == 0) {
            $.ajax({
                data : new FormData($('#batch_edit_frm')[0]),
                url: batch_save_update,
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
                                window.location.href= batch_list;
                            }
                        })
                    } else {
                        $('.batch_edit_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.batch_edit_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
//==========================Batch Status Change Start========================//
    $('body').on('click', '.batch_status', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: batch_status,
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
//==========================Batch Publish Start========================//
    $('body').on('click', '.batch_publish', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Publish Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: batch_publish,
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
//==========================Batch Delete Start===============================//
    $('body').on('click', '.batch_delete', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Delete?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: batch_delete,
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
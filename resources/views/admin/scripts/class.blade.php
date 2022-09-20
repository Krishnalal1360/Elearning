<script>
$(document).ready(function(){
//==========================Class List Page Start===============================//
    var dataTable = $('#class-manager').DataTable({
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
            'url':class_list,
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
            $('.total_class').html('Total No of Class: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'class_name' },
            { data: 'class_date_time' },
            { data: 'class_link' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [3], /* column index */
            'orderable': false, /* true or false */
        }]
    });
    $('body').on('keyup', '.name_search_filter', function() {
        dataTable.draw();
    })
    // $('body').bind("cut copy paste", function(e) {
    //     e.preventDefault();
    // })
//==========================Class Add Start===============================//
    $(document).on('change','.select_batch',function(){   
        var batchId = $(this).val();
        if (typeof batchId  !== "undefined" && batchId){     
          $.ajax({          
                url: get_subject_list,
                method: 'post',                 
                data : {                 
                    "batchId": batchId                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                var html = '';
                // $('.xdsoft_prev').hide();
                $('#start_date').val(data.sd);
                $('#end_date').val(data.ed);
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';               
                    $("#subject_name").html(html).attr('disabled', 'disabled');
                    $("#chapter_name").html(html).attr('disabled', 'disabled');
                }else{
                    html += '<option value="">Select Subject</option>'; 
                    $.each(data.result, function(i, item) {                    
                        html += '<option value="'+ item.id +'">'+ item.subject_name +'</option>';
                    });
                    $("#subject_name").html(html).attr('disabled', false);
                    html_chapter = '<option value="">Select Chapter</option>';
                    $("#chapter_name").html(html_chapter).attr('disabled', false);
                }          
              }
          });
          $.ajax({          
                url: get_batch_duration,
                method: 'post',                 
                data : {                 
                    "batchId": batchId                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                if(data.status == 200){
                    var start = data.start;
                    var end = data.end;
                    $("#class_date_time").datetimepicker({ 
                          format: 'd-m-Y H:i',
                          minDate: start, 
                          maxDate: end, 
                          step:1,
                          changeMonth: true,
                          changeYear: true,
                          todayHighlight: true,
                    });
                }        
              }
          });
        }
    });
    $(document).on('change','.select_subject',function(){   
        var subjectId = $(this).val();
        if (typeof subjectId  !== "undefined" && subjectId){     
          $.ajax({          
                url: get_chapter_list,
                method: 'post',                 
                data : {                 
                    "subjectId": subjectId                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                var html = '';
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';               
                    $("#chapter_name").html(html).attr('disabled', 'disabled');
                }else{
                    html += '<option value="">Select Chapter</option>'; 
                    $.each(data.result, function(i, item) {                    
                        html += '<option value="'+ item.id +'">'+ item.chapter_name +'</option>';
                    });
                    $("#chapter_name").html(html).attr('disabled', false);  
                }          
              }
          });
        }
    });
    $('body').on('click', '.add_class', function(e) {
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
        if(err == 0) {
            $.ajax({
                data : new FormData($('#class_add_frm')[0]),
                url: class_save_update,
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
                                window.location.href= class_list;
                            }
                        })
                    } else {
                        $('.class_add_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.class_add_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
//==========================Class Edit Start===============================//
    $('body').on('click', '.edit_class', function(e) {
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
        if(err == 0) {
            $.ajax({
                data : new FormData($('#class_edit_frm')[0]),
                url: class_save_update,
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
                                window.location.href= class_list;
                            }
                        })
                    } else {
                        $('.class_edit_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.class_edit_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
    $('body').on('keyup', '.class_name', function() {
        $(this).css('border', '1px solid #e8ebf3');
        $('.'+$(this).attr('name')).html('');
    })
    $('body').on('change', '#class_date_time', function() {
        $('.class_date_time').html('');
        var batch_start_date = $('#start_date').val();
        var batch_end_date = $('#end_date').val();
        var select_date = $('.class_date').val();
        if(select_date != '') {
            var currentTime = new Date();
            var datetime = select_date.split(" ");
            var date = datetime[0].split("-");
            var formatChangeDate = date[2]+'-'+date[1]+'-'+date[0];
            var selection_date = formatChangeDate+'T'+datetime[1]+':00.000Z';
            var batchstartdate = batch_start_date+'T00:00:00.000Z';
            var batchenddate = batch_end_date+'T00:00:00.000Z';
            // const currentiso = current_date.toISOString();
            var currentOffset = currentTime.getTimezoneOffset();
            var ISTOffset = 330;   // IST offset UTC +5:30 
            var ISTTime = new Date(currentTime.getTime() + (ISTOffset + currentOffset)*60000);
            // ISTTime now represents the time in IST coordinates
            var hoursIST = ISTTime.getHours();
            var minutesIST = ISTTime.getMinutes();
            if(minutesIST.length == 1) {
                minutesIST = '0'+minutesIST;
            }
            var setTime = hoursIST+':'+minutesIST;
            // const currentiso = current_date.toISOString();
            // var timezone = currentiso.split("T");
            // var time = timezone[1].split(":");
            // var setTime = time[0]+':'+time[1];
            // if(selection_date < currentiso) {
            //     $('.class_date').val('');
            //     $('.class_date').css('border', '1px solid #e8ebf3');
            //     $('.class_date_time').html('selected date should be greater than current date');
            // }
            if(selection_date < batchstartdate || selection_date > batchenddate) {
                $('.class_date').val('');
                $('.class_date').css('border', '1px solid #e8ebf3');
                $('.class_date_time').html('selected date should be between in start date '+batch_start_date+' and end date '+batch_end_date);
                return false;
            }
            // if(datetime[1] < setTime) {
            //     $('.class_date').val('');
            //     $('.class_date').css('border', '1px solid #e8ebf3');
            //     $('.class_date_time').html('selected time should be greater than current time '+ setTime);
            //     return false;
            // }
        }   
    })
    $('body').on('change', '#class_date_time_edit', function() {
        $('.class_date_time').html('');
        var current_date = new Date();
        var select_date = $('.class_date').val();
        if(select_date != '') {
            var datetime = select_date.split(" ");
            var date = datetime[0].split("-");
            var formatChangeDate = date[2]+'-'+date[1]+'-'+date[0];
            var batchstartdate = batchstart+'T00:00:00.000Z';
            var batchenddate = batchend+'T00:00:00.000Z';
            var selection_date = formatChangeDate+'T'+datetime[1]+':00.000Z';
            // const currentiso = current_date.toISOString();
            var currentOffset = currentTime.getTimezoneOffset();
            var ISTOffset = 330;   // IST offset UTC +5:30 
            var ISTTime = new Date(currentTime.getTime() + (ISTOffset + currentOffset)*60000);
            // ISTTime now represents the time in IST coordinates
            var hoursIST = ISTTime.getHours();
            var minutesIST = ISTTime.getMinutes();
            if(minutesIST.length == 1) {
                minutesIST = '0'+minutesIST;
            }
            var setTime = hoursIST+':'+minutesIST;
            if(selection_date < batchstartdate || selection_date > batchenddate) {
                $('.class_date').val('');
                $('.class_date').css('border', '1px solid #e8ebf3');
                $('.class_date_time').html('selected date should be between in start date '+batchstart+' and end date '+batchend);
                return false;
            }
            // if(datetime[1] < setTime) {
            //     $('.class_date').val('');
            //     $('.class_date').css('border', '1px solid #e8ebf3');
            //     $('.class_date_time').html('selected time should be greater than current time '+ setTime);
            //     return false;
            // }
        }   
    })
    // $('body').on('change', '#logo_upload', function () {
    //     $('.add_image').html('');
    //     var reader = new FileReader();
    //     reader.readAsDataURL(this.files[0]); 
    //     var that = $(this);
    //     reader.onload = function(e) {
    //         img = new Image();
    //         img.src = e.target.result;
    //         img.onload = function () {
    //             var height = this.height;
    //             var width = this.width;
    //             var imgData = e.target.result;
    //             var decode = imgData.split(';');
    //             var decodeAgain = decode[0].split('/').pop();
    //             if(decodeAgain == 'jpeg' || decodeAgain == 'png' || decodeAgain == 'jpg' ) {
    //                 // if(width >= 250 && height >= 250) {
    //                     $('#logo_upload').parent().children().attr('src',e.target.result);
    //                 // } else{
    //                 //     $('.add_image').html('** Recomended image size 250px X 250px');
    //                 //     that.val('');
    //                 // }
    //             } else {
    //                 $('.add_image').html('** Image should be "Jpeg, Png, Jpg"');
    //             }
    //         };  
    //     }
    // });
//==========================Class Status Change Start========================//
    $('body').on('click', '.class_status', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: class_status,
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
                            }
                        }, error:function (data) { 
                            Swal.fire('Something is wrong, please try again');           
                        }
                    })
                }
            })   
    })
//==========================CLass Delete Start===============================//
    $('body').on('click', '.class_delete', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Delete?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: class_delete,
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
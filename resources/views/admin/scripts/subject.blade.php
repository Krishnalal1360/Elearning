<script>
$(document).ready(function(){
//==========================Subject List Page Start===============================//
    var dataTable = $('#subject-manager').DataTable({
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
            'url':subject_list,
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
            $('.total_subject').html('Total No of Subject: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'batch_name' },
            { data: 'subject_name' },
            { data: 'subject_image' },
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
//==========================Subject Add Start===============================//
    $('body').on('click', '.add_subject', function(e) {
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
                data : new FormData($('#subject_add_frm')[0]),
                url: subject_save_update,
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
                                window.location.href= subject_list;
                            }
                        })
                    } else {
                        $('.subject_add_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.subject_add_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
//==========================Category Edit Start===============================//
    $('body').on('click', '.edit_subject', function(e) {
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
                data : new FormData($('#subject_edit_frm')[0]),
                url: subject_save_update,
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
                                window.location.href= subject_list;
                            }
                        })
                    } else {
                        $('.subject_edit_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.subject_edit_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
    $('body').on('keyup', '.sub_name', function() {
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
                    // if(width >= 250 && height >= 250) {
                        $('#logo_upload').parent().children().attr('src',e.target.result);
                    // } else{
                    //     $('.add_image').html('** Recomended image size 250px X 250px');
                    //     that.val('');
                    // }
                } else {
                    $('.add_image').html('** Image should be "Jpeg, Png, Jpg"');
                }
            };  
        }
    });
//==========================Subject Status Change Start========================//
    $('body').on('click', '.subject_status', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: subject_status,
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
//==========================Subject Delete Start===============================//
    $('body').on('click', '.subject_delete', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Delete?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: subject_delete,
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
<script>
$(document).ready(function(){
//==========================Banner List Page Start===============================//
    var dataTable = $('#banners-manager').DataTable({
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
            'url':banners_list,
            'data': function(data) {
                // Read values
                //var name_filter = $('#name_filter').val();
                // Append to data
               // data.name_filter = name_filter; 
            }
        },
        "drawCallback": function (settings) { 
            // Here the response
            var response = settings.json;
            $('.total_category').html('Total No of Banners: '+response.iTotalDisplayRecords);
        },
        'columns': [            
            { data: 'id' },            
            {    
                data: null,
                //name: "mainimage[0]['image']",
                className: 'text-center',
                render: function (data, type, row) { 
                console.log(data.banner_image); 
                    $image= '<img src="'+ data.banner_image +'" style="width:50%" height=40px weight=40px>';
                    //console.log($image);                    
                    return $image;
                }
            },
            { data: 'banner_sequence' },
            { data: 'is_active' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [4], /* column index */
            'orderable': false, /* true or false */
        }]
    });    
//==========================Banner Add Start===============================//
    $('body').on('click', '.add_banner', function(e) {
        e.preventDefault();
        var err = 0;
        var that = $(this);
        that.attr('disabled', true);
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            if($(this).val() == '') {                
                err = 1;
                $(this).css('border', '1px solid #f00');   
                $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');                                   
            }  
        });
        if(err == 0) {
            const formData = new FormData(document.getElementById('banner_add_frm'));
            $.ajax({
                data : formData,
                url: banners_saveOrUpdate,
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token' : csrf_token
                }, 
                contentType: false,
                processData: false,    
                dataType: 'json',
                success:function (data) {
                    console.log("data");
                    if (data.status == 200) {
                        Swal.fire({
                        title: data.message,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                        }).then((result) => {
                            if (result.value) {
                                window.location.href= banners_list;
                            }
                        })
                    } else {
                        $('.banner_add_error').html(data.message);
                       // that.attr('disabled', false);
                    }
                }, error:function (data) { //alert(data.responseJSON.message.sequence_number[0])
                    $('.banner_add_error').html(data.responseJSON.message.sequence_number[0]).show();                      
                    //that.attr('disabled', false);           
                }
            })                
        }
    });

    $("#banner_image").change(function() {
        $('.banner_add_error').html('').hide();
        $('.add_banner').attr('disabled', false);
        if(['image/jpeg', 'image/jpg', 'image/png'].indexOf(this.files[0].type)  < 0 ) {
            $('.add_banner').attr('disabled', true);
            $('.banner_add_error').html('Please upload valid image format like .jpeg, .jpg, .png').show();   
        } else {
            var reader = new FileReader();
            reader.readAsDataURL(this.files[0]);
            reader.onload = function (e) {
                var image = new Image();
                image.src = e.target.result;
                image.onload = function () {
                    var height = this.height;
                    var width = this.width;
                    console.log(height, width)
                    if (height < 300 || width < 400) {
                        $('.banner_add_error').html('Uploaded image has invalid Height and Width').show();
                        $('.add_banner').attr('disabled', true);
                        return false;
                    }
                    return true;
                };
            };
        }         
    });
//==========================Banner Edit Start===============================//
    $('body').on('click', '.edit_banner', function(e) {
        e.preventDefault();
        var err = 0;
        var that = $(this);
        that.attr('disabled', true);
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            if($(this).val()=='') {
                if(item != 2){
                    err = 1;
                    $(this).css('border', '1px solid #f00');   
                    $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');        
                }           
            }  
        });         
        if(err == 0) {
            $.ajax({
                data : new FormData($('#banner_edit_frm')[0]),
                url: banners_saveOrUpdate,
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
                                window.location.href= banners_list;
                            }
                        })
                    } else {
                        $('.category_edit_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    $('.category_edit_error').html(data.message);                      
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })
    
//==========================Banner Status Change Start========================//
    $('body').on('click', '.banner_status', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: banners_change_status,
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
//==========================Banner Delete Start===============================//
    $('body').on('click', '.banner_delete', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Delete?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: banners_delete,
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

    $('#sequence_number').keypress(function(event){
        $('.sequence_number').html('').hide();
        if(event.which != 8 && isNaN(String.fromCharCode(event.which))){
            $('.sequence_number').html('Please Enter postive number').show();
            event.preventDefault();
        }
    });
})
</script>
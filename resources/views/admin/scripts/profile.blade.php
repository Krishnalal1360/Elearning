<script>
$(document).ready(function(){
//==========================Profile Page Start===============================//
    
    $('body').on('click', '.password_update', function(e) {
        let opass = $('#opass').val();
        let pass = $('#pass').val();
        let cpass = $('#cpass').val();
        e.preventDefault();
        var err = 0;
        var errr = 0;
        var that = $(this);
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            if($(this).val()==''){
                err = 1;
                errr = 1;
                $(this).css('border', '1px solid #f00');   
                $('.'+ $(this).data('title')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');
                                
            }  
        }); 

        if(errr == 0){
            if(opass == pass){
                err = 1;
                $('#pass').css('border', '1px solid #f00');
                $('.pass').html('this password already used, please try new password');
            }
            if(pass.length < 6){
                err = 1;
                $('#pass').css('border', '1px solid #f00');
                $('.pass').html('password should be minimum 6 digits');
            }

            if(pass != cpass){
                err = 1;
                $('#cpass').css('border', '1px solid #f00');
                $('.cpass').html('confirm password should be equal to password');
            } 
        }

        

        if(err == 0){
            Swal.fire({
            title: 'Are you sure to change password ?',
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.value) {
                    that.attr('disabled', true);
                    $.ajax({
                        data : new FormData($('#user_password_frm')[0]),
                        url: password_change,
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
                                // Swal.fire(data.message);
                                Swal.fire({
                                title: data.message,
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Ok'
                                }).then((result) => {
                                    if (result.value) {
                                        window.location.href= password;
                                    }
                                })
                            } else if(data.status == 202){
                                $('.opass').html(data.message);
                                that.attr('disabled', false);
                            }else {
                                $('.error').html(data.message);
                                that.attr('disabled', false);
                            }
                        }, error:function (data) { 
                            $('.error').html(data.message);                       
                            that.attr('disabled', false);           
                        }
                    })
                }
            })
            
        } else {
            that.attr('disabled', false);
        }
    })

    $('body').on('click', '.profile_update', function(e) {
        e.preventDefault();
        $('.ajs-error').click();
        var err = 0;
        var that = $(this);
        $('.form_input').css('border', '1px solid #e8ebf3'); 
        $('.form-control').css('border', '1px solid #e8ebf3');   
        $(".form_input").each(function (item) {
            //alert($(this).attr('name'));
            if($(this).val()==''){
                err = 1;
                $(this).css('border', '1px solid #f00');
                $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');   
                // alertify.error($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');
                                
            }  
        }); 


        if(err == 0){
            that.attr('disabled', true);
            $.ajax({
                data : new FormData($('#profile_frm')[0]),
                url: update_profile,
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
                        // Swal.fire(data.message);
                        Swal.fire({
                        title: data.message,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                        }).then((result) => {
                            if (result.value) {
                                window.location.href= profile;
                            }
                        })
                    } else {
                        // alertify.error(data.message);
                        $('.from_error').html(data.message);
                        that.attr('disabled', false);
                    }
                }, error:function (data) { 
                    // alertify.error(data.message);
                    $('.from_error').html(data.message);                       
                    that.attr('disabled', false);           
                }
            })
            
        } else {
            // alertify.error(data.message);
            $('.from_error').html(data.message);
            that.attr('disabled', false);
        }
    })
  
    $('body').on('keypress', '#opass, #cpass, #pass', function(e) {
        if (e.which == 32){
            $('#'+$(this).data('title')).css('border', '1px solid #f00');
            $('.'+$(this).data('title')).html('space not use');
            return false;
        }else{
            $(this).css('border', '1px solid #e8ebf3');
            $('.'+ $(this).data('title')).html('');
        }
    });
    $('body').on('change', '#logo_upload', function () {
        var reader = new FileReader();
        $('.ajs-error').click();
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
                    if(width >= 250 && height >= 250){
                        $('#logo_upload').parent().children().attr('src',e.target.result);
                    } else{
                        alertify.error('** Recomended image size 250px X 250px');
                        that.val('');
                    }
                } else {
                    alertify.error('** Image should be "Jpeg, Png, Jpg"');
                }
            };
            
        }
    });
})
</script>

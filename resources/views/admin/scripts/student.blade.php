<script>
$(document).ready(function(){
//==========================Coupon List Page Start===============================//
    var dataTable = $('#student-manager').DataTable({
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
            'url':student_list,
            'data': function(data){
                // Read values
                var name_filter = $('#name_filter').val();
                
                // Append to data
                data.name_filter = name_filter;
                
            }
        },
        "drawCallback": function (settings) { 
            // Here the response
            var response = settings.json;
            console.log(response);
            $('.total_batch').html('Total No of Batch: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'full_name' },
            { data: 'email' },
            { data: 'batch_name' },
            { data: 'class_type' },
            { data: 'degree_type' },
            { data: 'college_name' },
            { data: 'is_active' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [7], /* column index */
            'orderable': false, /* true or false */
        }]
    });

    $('body').on('keyup', '.name_search_filter', function(){
        dataTable.draw();
    });

    jQuery(document).on('change','.select_category',function(){   
        var cateGoryId = $(this).val();
        if (typeof cateGoryId  !== "undefined" && cateGoryId){     
          jQuery.ajax({          
                url: get_batch_list,
                method: 'post',                 
                data : {                 
                    "cateGoryId": cateGoryId                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                var html = '';
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';               
                    jQuery("#batch_id").html(html).attr('disabled', 'disabled');
                }else{
                    jQuery.each(data.result, function(i, item) {                    
                        html += '<option value="'+ item.id +'">'+ item.batch_name +'</option>';
                    });
                    jQuery('#batch_id').removeAttr('disabled'); 
                    jQuery("#batch_id").html(html).show();  
                }          
              }
          });
        }
    });
    jQuery(document).on('change','.standard_type',function(){   
        var classTypeID = $(this).val();
        if (typeof classTypeID  !== "undefined" && classTypeID){     
          jQuery.ajax({          
                url: get_degree_type_by_class_types_id,
                method: 'post',                 
                data : {                 
                    "classTypeID": classTypeID                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                var html = '';
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';   
                    jQuery('body').find("select#degreeType").prop('selectedIndex', 0);            
                    jQuery('body').find("#degreeType").html(html).attr('disabled', 'disabled');
                    jQuery('body').find("select#trade").prop('selectedIndex', 0);
                    jQuery('body').find("#trade").html(html).attr('disabled', 'disabled'); 
                }else{
                    html += '<option value="">Degree Type</option>'; 
                    jQuery.each(data.result, function(i, item) { 
                        html += '<option value="'+ item.id +'" data-classtypeid="'+ item.class_type_id +'">'+ item.degree_name +'</option>';
                    });
                    jQuery('#degreeType').removeAttr('disabled'); 
                    jQuery("#degreeType").html(html).show(); 
                    jQuery('body').find("select#trade").prop('selectedIndex', 0);
                    jQuery('body').find("#trade").html(html).attr('disabled', 'disabled'); 
                }          
              }
          });
        }
    });
    jQuery(document).on('change','.degree_type',function(){
        var degreeTypeID = $(this).val();
        var classTypeID = $(this).find(':selected').data("classtypeid");        
        if (typeof degreeTypeID  !== "undefined" && degreeTypeID && classTypeID !=='undefined' && classTypeID){     
          jQuery.ajax({          
                url: get_trade_type_by_degree_types_id,
                method: 'post',                 
                data : {                 
                    "classTypeID": classTypeID,               
                    "degreeTypeID": degreeTypeID                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                var html = '';
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';  
                    jQuery("select#trade").prop('selectedIndex', 0);             
                    jQuery("#trade").html(html).attr('disabled', 'disabled');
                }else{
                    html += '<option value="">Trade</option>'; 
                    jQuery.each(data.result, function(i, item) {
                        html += '<option value="'+ item.id +'">'+ item.trade_name +'</option>';
                    });
                    jQuery('#trade').removeAttr('disabled'); 
                    jQuery("#trade").html(html).show();  
                }          
              }
          });
        }
    });
    $('body').on('click', '.add_student', function (e) {
        var data;
        data = new FormData();
        data.append( 'firstName', $('#firstName').val() );   
        data.append( 'lastName', $('#lastName').val() );   
        data.append( 'emailAddress', $('#emailAddress').val() );   
        data.append( 'phoneNumber', $('#phoneNumber').val() );   
        data.append( 'educationalBoard', $('#educationalBoard').val() );   
        data.append( 'collegeName', $('#collegeName').val() );   
        data.append( 'category_type_id', $('#category_type_id').val() );   
        data.append( 'batch_id', $('#batch_id').val() );   
        data.append( 'standard', $('#standard').val() );   
        data.append( 'degreeType', $('#degreeType').val() );   
        data.append( 'trade', $('#trade').val() );
        data.append( 'edit_id', $('#edit_id').val() );  
        var that = $(this);
        that.attr('disabled', true);  
        if (data){     
          jQuery.ajax({          
                url: student_save,
                method: 'post',                 
                data : data,
                processData: false,
                contentType: false,
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                console.log(data);  
                if(data.status == 200){
                    jQuery('#success_msg').html("Student added successfully").css("color", "#ffa22b").show();
                    setTimeout(function(){
                        window.location.href = student_list;
                    },1000);
                    
                }else{  
                    that.attr('disabled', false);               
                   //console.log(data.message);
                   //console.log(data.message.firstName[0].length);
                   if(typeof data.message.firstName != "undefined" && data.message.firstName[0].length > 0){
                    $('.first_name').html(data.message.firstName[0]).show();
                   }else{
                    $('.first_name').html('').hide();
                   }
                   if(typeof data.message.lastName != "undefined" && data.message.lastName[0].length > 0){
                    $('.last_name').html(data.message.lastName[0]).show();
                   }else{
                    $('.last_name').html('').hide();
                   }
                   if(typeof data.message.emailAddress != "undefined" && data.message.emailAddress[0].length > 0){
                    $('.email_address').html(data.message.emailAddress[0]).show();
                   }else{
                    $('.email_address').html('').hide();
                   }
                   if(typeof data.message.phoneNumber != "undefined" && data.message.phoneNumber[0].length > 0){
                    $('.phone_number').html(data.message.phoneNumber[0]).show();
                   }else{
                    $('.phone_number').html('').hide();
                   }
                   if(typeof data.message.educationalBoard != "undefined" && data.message.educationalBoard[0].length > 0){
                    $('.educational_board').html(data.message.educationalBoard[0]).show();
                   }else{
                    $('.educational_board').html('').hide();
                   }
                   if(typeof data.message.collegeName != "undefined" && data.message.collegeName[0].length > 0){
                    $('.college_name').html(data.message.collegeName[0]).show();
                   }else{
                    $('.college_name').html('').hide();
                   }
                   if(typeof data.message.category_type_id != "undefined" && data.message.category_type_id[0].length > 0){
                    $('.category_type_id').html(data.message.category_type_id[0]).show();
                   }else{
                    $('.category_type_id').html('').hide();
                   }
                   /*if(typeof data.message.batch_id != "undefined" && data.message.batch_id[0].length > 0){
                    $('.batch_id').html(data.message.batch_id[0]).show();
                   }else{
                    $('.batch_id').html('').hide();
                   }*/
                   if(typeof data.message.standard != "undefined" && data.message.standard[0].length > 0){
                    $('.standard_id').html(data.message.standard[0]).show();
                   }else{
                    $('.standard_id').html('').hide();
                   }
                   
                }        
              }
          });
        }     
    });   
    $('body').on('click', '.change_status', function (e) {
        var data;
        data = new FormData();
        data.append( 'sid', $(this).data("sid") );
        data.append( 'status', $(this).data("status") );
        if (confirm("Do you want to change status?")) {
            if (data){     
              jQuery.ajax({          
                    url: student_change_status,
                    method: 'post',                 
                    data : data,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data){            
                    console.log(data);  
                    if(data.success == true){
                        window.location.href = student_list;
                    }else{
                        
                    }        
                  }
              });
            } 
        }    
    }); 
    $('body').on('click', '.student_delete', function (e) {
        var data;
        data = new FormData();
        data.append( 'id', $(this).data("id") );  
        if (confirm("Do you want to delete?")) {      
            if (data){     
              jQuery.ajax({          
                    url: student_delete,
                    method: 'post',                 
                    data : data,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    success: function(data){            
                    console.log(data);  
                    if(data.success == true){
                        window.location.href = student_list;
                    }else{
                        
                    }        
                  }
              });
            }
        }
        return false;    
    });
})
</script>
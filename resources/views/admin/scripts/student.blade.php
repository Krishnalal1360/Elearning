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
        $(".form_input").each(function (item) {            
            if($(this).val()=='') {                
                err = 1;
                $(this).css('border', '1px solid #f00');   
                $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');                                  
            }  
        });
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
                    Swal.fire({
                        title: data.message,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                        }).then((result) => {
                          if (result.value) {
                            window.location.href= student_list;
                          }
                    });
                }else{
                    $('.student_add_error').html(data.message);
                    that.attr('disabled', false); 
                    if(typeof data.message.phoneNumber != "undefined" && data.message.phoneNumber[0].length > 0){
                    $('.phone_number').html(data.message.phoneNumber[0]).show();
                    }else{
                        $('.phone_number').html('').hide();
                    }                  
                }        
              }, error:function (data) { 
                    $('.student_add_error').html(data.message);                      
                    that.attr('disabled', false);           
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
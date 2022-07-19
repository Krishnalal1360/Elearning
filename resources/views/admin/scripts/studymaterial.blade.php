<script>
$(document).ready(function(){
//==========================Study material List Page Start===============================//
    var dataTable = $('#studymaterial-manager').DataTable({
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
            'url':study_material_list,
            'data': function(data) {
                // Read values
                //var name_filter = $('#name_filter').val();
                // Append to data
                //data.name_filter = name_filter; 
            }
        },
        "drawCallback": function (settings) { 
            // Here the response
            var response = settings.json;
            $('.total_class').html('Total No of Study Material: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'id' },
            { data: 'category_name' },
            { data: 'batch_name' },
            { data: 'subject_name' },
            { data: 'chapter_name' },
            { data: 'class_name' },
            { data: 'pdf_file_links' },
            {
                data: null, name: 'youtube_link',
                render: function(data, type, row){   
                    var links = '<a href="'+ data.youtube_link +'" target="_blank">View Link</a>';                
                    return (data.youtube_link !=' ') ? links : '';                  
                }
            },           
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [8], /* column index */
            'orderable': false, /* true or false */
        }]
    });    
    $(document).on('change','.select_category',function(){   
        var catId = $(this).val();
        if (typeof catId  !== "undefined" && catId){     
          $.ajax({          
                url: study_material_category_batch_list,
                method: 'post',                 
                data : {                 
                    "catId": catId                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                var html = '';
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';               
                    $("#batch_name").html(html).attr('disabled', 'disabled');
                }else{
                    html += '<option value="">Select Batch</option>'; 
                    $.each(data.result, function(i, item) {                    
                        html += '<option value="'+ item.id +'">'+ item.batch_name +'</option>';
                    });
                    $("#batch_name").html(html).show();  
                }          
              }
          });          
        }
    });
    $(document).on('change','.select_batch',function(){   
        var batchId = $(this).val();        
        if (typeof batchId  !== "undefined" && batchId){     
          $.ajax({          
                url: study_material_subject_list,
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
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';               
                    $("#subject_name").html(html).attr('disabled', 'disabled');
                }else{
                    html += '<option value="">Select Subject</option>'; 
                    $.each(data.result, function(i, item) {                    
                        html += '<option value="'+ item.id +'" data-batchid="'+ item.batch_id +'">'+ item.subject_name +'</option>';
                    });
                    $("#subject_name").html(html).show();  
                }          
              }
          });          
        }
    });
    $(document).on('change','.select_subject',function(){   
        var subjectId = $(this).val();           
        var batchId = $(this).find(':selected').data("batchid");   
        console.log(subjectId); 
        console.log(batchId);
        if (typeof subjectId  !== "undefined" && subjectId){     
          $.ajax({          
                url: study_material_chapter_list,
                method: 'post',                 
                data : {                 
                    "subjectId": subjectId,              
                    "batchId": batchId                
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
                    $("#chapter_name").html(html).show();  
                }          
              }
          });
          $.ajax({          
                url: study_material_class_list,
                method: 'post',                 
                data : {                 
                    "subjectId": subjectId,              
                    "batchId": batchId                
                },
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                success: function(data){            
                var html = '';
                if(data.result.length === 0){
                    html += '<option value=""> No Data Found </option>';               
                    $("#class_name").html(html).attr('disabled', 'disabled');
                }else{
                    html += '<option value="">Select Class</option>'; 
                    $.each(data.result, function(i, item) {                    
                        html += '<option value="'+ item.id +'">'+ item.class_name +'</option>';
                    });
                    $("#class_name").html(html).show();  
                }          
              }
          });         
        }
    });
    $('body').on('click', '.add_study_material, .edit_study_material', function (e) {         
        e.preventDefault();
        var data;
        var form=document.getElementById('study_material_form_add_frm');
        var edited_val = $('#edit_id').val();        
        data = new FormData(form);
        data.append( 'category_name', $('#category_name').val() );   
        data.append( 'batch_name', $('#batch_name').val() );   
        data.append( 'subject_name', $('#subject_name').val() );   
        data.append( 'chapter_name', $('#chapter_name').val() );   
        data.append( 'class_name', $('#class_name').val() );   
        data.append( 'pdf_file', $('#pdf_file').val() );   
        data.append( 'youtube_link', $('#youtube_link').val() );   
        data.append( 'status', $('#status').val() );           
        data.append( 'edit_id', $('#edit_id').val() );
        $(".form_input").each(function (item) {            
            if($(this).val()=='') {
                if(edited_val == 0){
                    err = 1;
                    $(this).css('border', '1px solid #f00');   
                    $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');
                }else{
                    if(item != 5){
                        err = 1;
                        $(this).css('border', '1px solid #f00');   
                        $('.'+$(this).attr('name')).html($(this).attr('name').replace('_',' ').replace('_',' ').replace('[]',' ')+' is required');
                    }
                }                  
            }  
        });
        if (data){     
          jQuery.ajax({          
                url: study_material_save_update,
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
                    jQuery('#success_msg').html("Study material added successfully").css("color", "#ffa22b").show();
                    setTimeout(function(){
                        window.location.href = study_material_list;
                    },1000);                    
                }else{                 
                   console.log(data.message);
                   if(typeof data.message.category_name != "undefined" && data.message.category_name[0].length > 0){
                    $('.category_name').html(data.message.category_name[0]).show();
                   }else{
                    $('.category_name').html('').hide();
                   }
                   if(typeof data.message.batch_name != "undefined" && data.message.batch_name[0].length > 0){
                    $('.batch_name').html(data.message.batch_name[0]).show();
                   }else{
                    $('.batch_name').html('').hide();
                   }
                   if(typeof data.message.subject_name != "undefined" && data.message.subject_name[0].length > 0){
                    $('.subject_name').html(data.message.subject_name[0]).show();
                   }else{
                    $('.subject_name').html('').hide();
                   }
                   if(typeof data.message.chapter_name != "undefined" && data.message.chapter_name[0].length > 0){
                    $('.chapter_name').html(data.message.chapter_name[0]).show();
                   }else{
                    $('.chapter_name').html('').hide();
                   }
                   if(typeof data.message.class_name != "undefined" && data.message.class_name[0].length > 0){
                    $('.class_name').html(data.message.class_name[0]).show();
                   }else{
                    $('.class_name').html('').hide();
                   }
                   if(typeof data.message.pdf_file != "undefined" && data.message.pdf_file[0].length > 0){
                    $('.pdf_file').html(data.message.pdf_file[0]).show();
                   }else{
                    $('.pdf_file').html('').hide();
                   }
                   if(typeof data.message.youtube_link != "undefined" && data.message.youtube_link[0].length > 0){
                    $('.youtube_link').html(data.message.youtube_link[0]).show();
                   }else{
                    $('.youtube_link').html('').hide();
                   }
                   if(typeof data.message.status != "undefined" && data.message.status[0].length > 0){
                    $('.status').html(data.message.status[0]).show();
                   }else{
                    $('.status').html('').hide();
                   }
                }        
              }
          });
        }     
    });
    //==========================Study material Status Change Start========================//
    $('body').on('click', '.study_material_status', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are You Sure To Change This Status?',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data : {id: id},
                        url: study_material_status,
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
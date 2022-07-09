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
            { data: 'youtube_link' },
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

})
</script>
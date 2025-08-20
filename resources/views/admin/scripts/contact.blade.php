<script>
$(document).ready(function(){
//==========================Batch List Page Start===============================//
    var dataTable = $('#contact-manager').DataTable({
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
            'url':contact_list,
            'data': function(data) {
                 
            }
        },
        "drawCallback": function (settings) { 
            // Here the response
            var response = settings.json;
            $('.total_contact').html('Total No of Contacts: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'name' },
            { data: 'value' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [2], /* column index */
            'orderable': false, /* true or false */
        }]
    });
//==========================Contact Edit Start===============================//
    $('body').on('click', '.edit_contact', function(e) {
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
                data : new FormData($('#contact_edit_frm')[0]),
                url: contact_update,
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
                                window.location.href= contact_list;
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
})
</script>
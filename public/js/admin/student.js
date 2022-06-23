$(function(){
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
            'url':batch_list,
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
            { data: 'college_name' },
            { data: 'is_active' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [5], /* column index */
            'orderable': false, /* true or false */
        }]
    });

    $('body').on('keyup', '.name_search_filter', function(){
        dataTable.draw();
    })
})
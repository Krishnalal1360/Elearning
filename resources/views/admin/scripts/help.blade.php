<script>
$(document).ready(function(){
//==========================Batch List Page Start===============================//
    var dataTable = $('#help-center-manager').DataTable({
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
            'url':help_list,
            'data': function(data) {
                 
            }
        },
        "drawCallback": function (settings) { 
            // Here the response
            var response = settings.json;
            $('.total_help_center').html('Total No of Help Centers: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'created_at' },
            { data: 'name' },
            { data: 'email' },
            { data: 'mobile' },
            { data: 'subject' },
            { data: 'message' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [6], /* column index */
            'orderable': false, /* true or false */
        }]
    });
})
</script>
$(function(){
//==========================Coupon List Page Start===============================//
    // var dataTable = $('#dashboard-manager').DataTable({
    //     scrollY:        false,
    //     scrollX:        true,
    //     scrollCollapse: true,
       
    //     fixedColumns:{
    //         leftColumns: 0,
    //         rightColumns: 1
    //     },
    //     'processing': true,
    //     'serverSide': true,
    //     'serverMethod': 'post', 
    //     'ajax': {
    //         headers: {
    //             'X-CSRF-TOKEN': csrf_token,
    //             '_token' : csrf_token
    //         },
    //         'url':dashboard,
    //         'data': function(data){
    //             // Read values
    //             var name_filter = $('#name_filter').val();
                
    //             // Append to data
    //             data.name_filter = name_filter;
                
    //         }
    //     },
    //     "drawCallback": function (settings) { 
    //         // Here the response
    //         var response = settings.json;
    //         console.log(response);
    //         $('.total_current_loan').html('Total No of Current Loan: '+response.iTotalDisplayRecords);
    //     },
    //     'columns': [
    //         { data: 'ln_name' },
    //         { data: 'lan_no' },
    //         { data: 'branch_name' },
    //         { data: 'amnt_overdue' },
    //         { data: 'emi_date' },
    //         { data: 'emi_val' },
    //         { data: 'action' },
    //     ],
    //     'columnDefs': [ {
    //         'targets': [6], /* column index */
    //         'orderable': false, /* true or false */
    //     }]
    // });

    // $('body').on('keyup', '.name_search_filter', function(){
    //     dataTable.draw();
    // })
})
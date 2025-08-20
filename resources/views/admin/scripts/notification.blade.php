<script>
$(function(){
//==========================Coupon List Page Start===============================//
    var dataTable = $('#notification-management').DataTable({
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
            'url':notification_list,
            'data': function(data){
                // Read values

                var search_type_filter = $('#search_type_filter').val();
                var name_filter = $('#name_filter').val();
                var type_filter = $('#type_filter').val();
                var date_type = $('#date_type').val();
                var from_date = $('input[name="all_from_date1"]').val();
                var to_date = $('input[name="all_to_date1"]').val();
                
                // Append to data
                data.search_type_filter = search_type_filter;
                data.name_filter = name_filter;
                data.type_filter = type_filter;
                data.date_type = date_type;
                data.from_date = from_date;
                data.to_date = to_date;
                
            }
        },
        "drawCallback": function (settings) { 
            // Here the response
            var response = settings.json;
            $('.total_no_notification').html('Total No. of Notifications: '+response.iTotalDisplayRecords);
        },
        'columns': [
            { data: 'full_name' },
            { data: 'message' },
            { data: 'type'},
            // { data: 'read_status'},
            { data: 'read_time' },
            // { data: 'read_on' },
            { data: 'created_at' },
            { data: 'action' },
        ],
        'columnDefs': [ {
            'targets': [], /* column index */
            'orderable': false, /* true or false */
        }]
    });

    $('body').on('keyup', '.name_search_filter', function(){
        dataTable.draw();
    })

    $('body').on('change', '.type_search_filter', function(){
        dataTable.draw();
    })

    $('body').on('change', '.list', function(e){
        // $(this).parent().prev().html($(this).html());
        $('#search_type_filter').val($(this).val());
        dataTable.draw();
    })

    $('body').on('click', '.date_selector1', function(e){
        // alert($(this).html());
        $('.date_selector1').each(function(){
            $(this).removeClass('active');
        })
        $(this).addClass('active');
        $(this).parents().eq(2).prev().html($(this).html());
        $('#date_type').val($(this).data('id'));
        dataTable.draw();
        
    })

    $('body').on('click', '.apply1', function(e){
        // alert($(this).html());
        $(this).addClass('active');
        $('.date_selector1').removeClass('active');
        if($('.all_from_date').val() != '' && $('.all_to_date').val() !=''){
          $(this).parents().eq(2).prev().html($('.all_from_date').val()+'-'+$('.all_to_date').val()); 
        }else if($('.all_from_date').val() != ''){
          $(this).parents().eq(2).prev().html($('.all_from_date').val()); 
        } else if($('.all_to_date').val() !=''){
          $(this).parents().eq(2).prev().html($('.all_to_date').val());
        }else {  
            $(this).parents().eq(2).prev().html('Custom Date');    
        }
        $('#date_type').val($(this).data('id'));
        dataTable.draw();   
    })


    $('body').on('click', '.cancel_date1', function(e){
        e.preventDefault();
        $('.date_selector1').removeClass('active');
        $('input[name="all_from_date1"]').val('');
        $('input[name="all_to_date1"]').val('');
        dataTable.draw();
        $('.apply1').trigger('click');
        $(this).parents().eq(2).prev().html('Custom Date');
    })

})
</script>
<script src="{{asset('admin/js/vendors/jquery-3.2.1.min.js')}}"></script>
  <script src="{{asset('admin/plugins/bootstrap-4.1.3/popper.min.js')}}"></script>
  <script src="{{asset('admin/plugins/bootstrap-4.1.3/js/bootstrap.min.js')}}"></script>
  <!-- Fullside-menu Js-->
  <script src="{{asset('admin/plugins/toggle-sidebar/sidemenu.js')}}"></script>

  <!-- Custom scroll bar Js-->
  <script src="{{asset('admin/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js')}}"></script>
  <!-- Custom Js-->
  <script src="{{asset('admin/js/admin-custom.js')}}"></script>
  <!-- Responsive tab JS -->
  <script src="{{asset('admin/js/easyResponsiveTabs.js')}}"></script>
  <script src="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.js')}}"></script>
  <link rel="stylesheet" href="{{asset('admin/plugins/sweet-alert2/sweetalert2.min.css')}}" id="theme-styles">

  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.css">
   <!---Accordion Js-->
  <script src="{{asset('admin/plugins/accordion/accordion.min.js')}}"></script>
  <script src="{{asset('admin/js/accor.js')}}"></script>
  <script src="{{asset('admin/plugins/select2/select2.full.min.js')}}"></script>
  <script src="{{asset('admin/plugins/alertify/alertify.js')}}"></script>
  {{-- <script src="https://cdn.ckeditor.com/ckeditor5/23.0.0/classic/ckeditor.js"></script> --}}
  <!-- <script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/classic/ckeditor.js"></script> -->
  <!-- <script src="//cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script> -->
  <!-- <script src="https://cdn.jsdelivr.net/npm/ckeditor@4.12.1/ckeditor.js"></script> -->
  <script src="{{asset('ckeditor/ckeditor.js?v='.time())}}"></script>


  <script type="text/javascript">
    var base_url = '{{ url('') }}/'; 
    var csrf_token = "{{csrf_token()}}"; 
    /*************Dashboard Manager*************/
    var dashboard="{{route('admin.home')}}";

    /*************Profile Manager*************/
    var profile="{{route('admin.profile')}}";
    var update_profile="{{route('admin.profile.update')}}";
    var password="{{route('admin.changePassword')}}";
    var password_change="{{route('admin.profile.updatePassword')}}";

    /*************Category Manager*************/
    var category_list="{{route('admin.category.list')}}";
    var category_save_update="{{route('admin.category.saveUpdate')}}";
    var category_status="{{route('admin.category.status')}}";
    var category_delete="{{route('admin.category.delete')}}";


    /*************Batch Manager*************/
    var batch_list="{{route('admin.batch.list')}}";
    var batch_save_update="{{route('admin.batch.saveUpdate')}}";
    var batch_status="{{route('admin.batch.status')}}";
    var batch_publish="{{route('admin.batch.publish')}}";
    var batch_delete="{{route('admin.batch.delete')}}";

    /*************Student Manager*************/
    var student_list="{{route('admin.student.list')}}";
    var get_batch_list="{{route('admin.student.getbatchcategory')}}";
    var get_degree_type_by_class_types_id="{{route('admin.student.getdegreetype')}}";
    var get_trade_type_by_degree_types_id="{{route('admin.student.gettradetrade')}}";
    var get_batch_days="{{route('admin.student.getbatchdays')}}";
    var get_test_series_days = "{{route('admin.student.getTestdays')}}";
    var student_save="{{route('admin.student.save')}}";

    var student_view="{{route('admin.student.veiw')}}";
    var student_edit="{{route('admin.student.edit')}}";
    var student_change_status="{{route('admin.student.status')}}";
    var student_delete="{{route('admin.student.delete')}}";  

    /*************Subject Manager*************/
    var subject_list="{{route('admin.subject.list')}}";
    var subject_save_update="{{route('admin.subject.saveUpdate')}}";
    var subject_status="{{route('admin.subject.status')}}";
    var subject_delete="{{route('admin.subject.delete')}}"; 

    /*************Chapter Manager*************/
    var chapter_save_update="{{route('admin.subject.chapter.saveUpdate')}}";
    var chapter_delete="{{route('admin.subject.chapter.delete')}}";  

    /*************Class Manager*************/
    var class_list="{{route('admin.class.list')}}";
    var class_save_update="{{route('admin.class.saveUpdate')}}";
    var class_status="{{route('admin.class.status')}}";
    var class_delete="{{route('admin.class.delete')}}";   

    var get_subject_list="{{route('admin.class.getbatchsubject')}}";   
    var get_chapter_list="{{route('admin.class.getsubjectchapter')}}";   
    var get_batch_duration="{{route('admin.class.getbatchduration')}}"; 

    /*************Test Series Manager*************/
    var test_series_list="{{route('admin.test_series.list')}}";
    var test_series_save_update="{{route('admin.test_series.saveUpdate')}}";
    var test_series_status="{{route('admin.test_series.status')}}";
    var test_series_delete="{{route('admin.test_series.delete')}}";   

    /*************Study Material Manager*************/
    var study_material_list="{{route('admin.studymaterial.list')}}";
    var study_material_category_batch_list="{{route('admin.studymaterial.getcaterogybatch')}}";
    var study_material_subject_list="{{route('admin.studymaterial.getbatchsubject')}}";
    var study_material_chapter_list="{{route('admin.studymaterial.getsubjectchapter')}}";
    var study_material_class_list="{{route('admin.studymaterial.getsubjectclass')}}";
    var study_material_save_update="{{route('admin.studymaterial.saveUpdate')}}";
    var study_material_status="{{route('admin.studymaterial.status')}}";
    var study_material_delete="{{route('admin.studymaterial.delete')}}";

    /*************Test Manager*************/
    var test_save_update="{{route('admin.test_series.test.saveUpdate')}}";
    var test_delete="{{route('admin.test_series.test.delete')}}"; 
    var test_status="{{route('admin.test_series.test.status')}}"; 

    /*************Question Manager*************/
    var question_save_update="{{route('admin.test_series.test.question.saveUpdate')}}";
    var question_delete="{{route('admin.test_series.test.question.delete')}}";

    /*************Banner Manager*************/
    var banners_list="{{route('admin.banners.list')}}";
    var banners_saveOrUpdate="{{route('admin.banners.saveUpdate')}}";
    var banners_change_status="{{route('admin.banners.status')}}";
    var banners_delete="{{route('admin.banners.delete')}}";

    /*************Transaction Manager*************/
    var transaction_list="{{route('admin.transaction.list')}}";

    /*************Notification Manager*************/
    var notification_list="{{route('admin.notification.list')}}";

    /*************Contact Manager*************/
    var contact_list="{{route('admin.contact.list')}}";
    var contact_update="{{route('admin.contact.update')}}";

    /*************Help Center Manager*************/
    var help_list="{{route('admin.help.list')}}";
  </script>

  <script type="text/javascript">
    $(document).ready(function () {
      //Horizontal Tab
      $('#parentHorizontalTab').easyResponsiveTabs({
        type: 'default', //Types: default, vertical, accordion
        width: 'auto', //auto or any width like 600px
        fit: true, // 100% fit in a container
        tabidentify: 'hor_1', // The tab groups identifier
        activate: function (event) { // Callback function if tab is switched
          var $tab = $(this);
          var $info = $('#nested-tabInfo');
          var $name = $('span', $info);
          $name.text($tab.text());
          $info.show();
        }
      });

      // Child Tab
      $('#ChildVerticalTab_1').easyResponsiveTabs({
        type: 'vertical',
        width: 'auto',
        fit: true,
        tabidentify: 'ver_1', // The tab groups identifier
        activetab_bg: '#fff', // background color for active tabs in this group
        inactive_bg: '#F5F5F5', // background color for inactive tabs in this group
        active_border_color: '#c1c1c1', // border color for active tabs heads in this group
        active_content_border_color: '#5AB1D0' // border color for active tabs contect in this group so that it matches the tab head border
      });

      //Vertical Tab
      $('#parentVerticalTab').easyResponsiveTabs({
        type: 'vertical', //Types: default, vertical, accordion
        width: 'auto', //auto or any width like 600px
        fit: true, // 100% fit in a container
        closed: 'accordion', // Start closed if in accordion view
        tabidentify: 'hor_1', // The tab groups identifier
        activate: function (event) { // Callback function if tab is switched
          var $tab = $(this);
          var $info = $('#nested-tabInfo2');
          var $name = $('span', $info);
          $name.text($tab.text());
          $info.show();
        }
      });

      $('.js-ExamType').select2({
        closeOnSelect: false,
        placeholder: 'Select',
        allowHtml: true,
        allowClear: true,
        tags: true
      });

      $('.js-ExamType').select2({
        createTag: function () {
          return null;
        }
      });

      alertify.set('notifier','position', 'top-right');

      $('body').on('click', '.hid', function() {
        $(this).css('display', 'none');
        $('.sho').css('display', 'block');
      })
      $('body').on('click', '.sho', function() {
        $(this).css('display', 'none');
        $('.hid').css('display', 'block');
      })
  })
  </script>

  <!-- JQUERY UI -->
  <script src="{{asset('admin/js/jquery-ui-1.12.1.js')}}"></script>
  <script src="{{asset('admin/js/jquery.ui.touch-punch-0.2.3.min.js')}}"></script>
  <script src="{{asset('admin/plugins/datatable/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('admin/plugins/datatable/dataTables.bootstrap4.min.js')}}"></script>
  <script src="{{asset('admin/plugins/date-picker/datepicker.js')}}"></script>
  <script src="{{asset('admin/plugins/date-picker/jquery-ui.js')}}"></script>
  <script src="{{asset('admin/js/datePicker.js')}}"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>
  <script>
      $(document).ready(function () {
            $("form").attr("autocomplete", "off");
            setTimeout(function(){
                $('.dataTables_processing').removeClass('card');
            }, 10)

            $(".all_from_date").datepicker({
              maxDate: 0,
              onSelect: function(dateStr) {
                  var min = $(this).datepicker('getDate') || new Date(); // Selected date or today if none
                  // var max = new Date(min.getTime());
                  var max = new Date();
                  // max.setMonth(max.getMonth() + 12); // Add one month
                  $('.all_to_date').datepicker('option', {minDate: min, maxDate: max});
              }
            }).keydown(function (event) {
                event.preventDefault();
            }).attr('readonly', true).css('pointer-events','auto');

            $(".all_to_date").datepicker({
              maxDate: 0,
              onSelect: function(dateStr) {
                  var min = $(this).datepicker('getDate') || new Date(); // Selected date or today if none
                  var max = new Date(min.getTime());
              }
            }).keydown(function (event) {
                event.preventDefault();
            }).attr('readonly', true).css('pointer-events','auto');


            $(document).on('click', '.ui-datepicker-next', function () {
                setTimeout(function(){ 
                  $('.custom-dropdown-menu').addClass('show'); 
                }, 1);
            })

            $(document).on('click', '.ui-datepicker-prev', function () {
                setTimeout(function(){ 
                  $('.custom-dropdown-menu').addClass('show'); 
                }, 1);              
            })

            $(document).on('click', '.ui-datepicker', function () {
                setTimeout(function(){ 
                  $('.custom-dropdown-menu').addClass('show'); 
                }, 1);              
            })

            $(document).on('click', '.all_from_date', function () {
                setTimeout(function(){ 
                  $('.custom-dropdown-menu').addClass('show'); 
                }, 1);              
            })

            $(document).on('click', '.all_to_date', function () {
                setTimeout(function(){ 
                  $('.custom-dropdown-menu').addClass('show'); 
                }, 1);              
            }) 

            $('body').click(function () {
                if($('.custom-dropdown-menu').hasClass('show')){
                  $('.custom-dropdown-menu').removeClass('show'); 
                }              
            })            
        })
  </script>

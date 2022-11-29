<script>
    $(document).ready(function() {
        //==========================Question List Page Start===============================//
        var dataTable = $('#question-manager').DataTable({
            scrollY: false,
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                leftColumns: 0,
                rightColumns: 1
            },
            'processing': true,
            'serverSide': true,
            'serverMethod': 'post',
            'ajax': {
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    '_token': csrf_token
                },
                'url': base_url + 'admin/test-series/test/question/list/' + testId,
                'data': function(data) {
                    // Read values
                    var name_filter = $('#name_filter').val();
                    // Append to data
                    data.name_filter = name_filter;
                }
            },
            "drawCallback": function(settings) {
                // Here the response
                var response = settings.json;
                $('.total_question').html('Total No of Question: ' + response.iTotalDisplayRecords);
            },
            'columns': [{
                    data: 'questions'
                },
                {
                    data: 'action'
                },
            ],
            'columnDefs': [{
                'targets': [1],
                /* column index */
                'orderable': false,
                /* true or false */
            }]
        });
        $('body').on('keyup', '.name_search_filter', function() {
            dataTable.draw();
        })
        //==========================Question Add Start===============================//
        // let editor;
        // let editorData;
    //     ClassicEditor.defaultConfig = {
    //   toolbar: {
    //     items: [
    //       'heading',
    //       '|',
    //       'bold',
    //       'italic',
    //       '|',
    //       'bulletedList',
    //       'numberedList',
    //       '|',
    //       'imageUpload',
    //       '|',
    //       'undo',
    //       'redo',
    //       '|',
    //       'subscript',
    //       'superscript',
    //     ]
    //   },
    //   image: {
    //     toolbar: [
    //       'imageStyle:full',
    //       'imageStyle:side',
    //       '|',
    //       'imageTextAlternative'
    //     ]
    //   },
    //   language: 'en'
    // };
        // ClassicEditor
        //     .create(document.querySelector('#question'), {
        //         extraPlugins: [uploadPlugin1],
        //     })
        //     .then(newEditor => {
        //         editor = newEditor;
        //     })
        //     .catch(error => {
        //         console.log(error);
        //     });

        // function uploadPlugin1(editor) {
        //     editor.plugins.get("FileRepository").createUploadAdapter = (
        //         loader
        //     ) => {
        //         return uploadAdapter(loader, 'description-error');
        //     };
        // }
        // const checkIfFileisValid = (file, errorDivId) => {
        //     if ((file.type === 'image/png' || file.type === 'image/jpg' || file.type === 'image/jpeg') &&
        //         file.size <
        //         5242880) {
        //         return true;
        //     }
        //     document.getElementById(errorDivId).innerText =
        //         'Image must be less than 5mb and type must be png,jpg or jpeg.';
        //     setTimeout(() => {
        //         document.getElementById(errorDivId).innerText = '';
        //     }, 5000);
        //     return false;
        // }
        // const uploadAdapter = (loader,errorDivId) => {
        //     return {
        //         upload: () => {
        //             return new Promise((resolve, reject) => {
        //                 loader.file.then((file) => {
        //                     let isFileValid = checkIfFileisValid(file, errorDivId);
        //                     if (!isFileValid) {
        //                         resolve({
        //                             default: ''
        //                         });
        //                     }
        //                     let formData = getFormData(file);
        //                     jQuery.ajax({
        //                         url: "{{ route('admin.test_series.test.question.qestionckImageUpload') }}",
        //                         method: 'post',
        //                         data: formData,
        //                         processData: false,
        //                         contentType: false,
        //                         dataType: 'json',
        //                         headers: headers,
        //                         success: function(data) {
        //                             resolve({
        //                                 default: data.url,
        //                             });
        //                             $('.ckeditor_image').val(data.url);
        //                             $('.ckeditor_image_edit').val(data.url);
        //                         },
        //                         error: function(data) {
        //                             console.log(data)
        //                         }
        //                     });
        //                 });
        //             });
        //         },
        //     };
        // };
        // const getFormData = (file) => {
        //     const body = new FormData();
        //     body.append("image", file);
        //     body.append("slug", testId);
        //     return body;
        // }
        const headers = {
            'X-CSRF-TOKEN': csrf_token,
            '_token': csrf_token
        }
        $('body').on('click', '.add_question', function(e) {
            e.preventDefault();
            var err = 0;
            var that = $(this);
            that.attr('disabled', true);
            $('.form_input').css('border', '1px solid #e8ebf3');
            $('.form-control').css('border', '1px solid #e8ebf3');
            $(".form_input").each(function(item) {
                if ($.trim($(this).val()) == '') {
                    console.log('jj');
                    err = 1;
                    $(this).css('border', '1px solid #f00');
                    $('.' + $(this).attr('name')).html($(this).attr('name').replace('_', ' ')
                        .replace('_', ' ').replace('[]', ' ') + ' is required');
                }
            });
            var questions = CKEDITOR.instances.questions.getData();
            var option_1 = CKEDITOR.instances.option_1.getData();
            var option_2 = CKEDITOR.instances.option_2.getData();
            var option_3 = CKEDITOR.instances.option_3.getData();
            var option_4 = CKEDITOR.instances.option_4.getData();
             
            if($.trim(questions) == '') {
                err = 1;
                $('.question1').css('border', '1px solid #f00'); 
                $('.question').html('question is required');
            }
            if($.trim(option_1) == '') {
                err = 1;
                $('.option1').css('border', '1px solid #f00'); 
                $('.option_1').html('option 1 is required');
            }
            if($.trim(option_2) == '') {
                err = 1;
                $('.option2').css('border', '1px solid #f00'); 
                $('.option_2').html('option 2 is required');
            }
            if($.trim(option_3) == '') {
                err = 1;
                $('.option3').css('border', '1px solid #f00'); 
                $('.option_3').html('option 3 is required');
            }
            if($.trim(option_4) == '') {
                err = 1;
                $('.option4').css('border', '1px solid #f00'); 
                $('.option_4').html('option 4 is required');
            }

            var formData = new FormData($('#question_add_frm')[0]);
            // formData.append("question", editor.getData()); // comment ck editor
            // formData.append("question", ques.getData());    
            formData.append("question", questions);    
            formData.append("option_1", option_1);    
            formData.append("option_2", option_2);    
            formData.append("option_3", option_3);    
            formData.append("option_4", option_4);    
            if (err == 0) {
                $.ajax({
                    data: formData,
                    url: question_save_update,
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    contentType: false,
                    processData: false,
                    dataType: 'JSON',
                    success: function(data) {
                        if (data.status == 200) {
                            Swal.fire({
                                title: data.message,
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Ok'
                            }).then((result) => {
                                if (result.value) {
                                    window.location.href = question_list;
                                }
                            })
                        } else {
                            $('.test_question_error').html(data.message);
                            that.attr('disabled', false);
                        }
                    },
                    error: function(data) {
                        $('.test_question_error').html(data.message);
                        that.attr('disabled', false);
                    }
                })

            } else {
                that.attr('disabled', false);
            }
        })
        //==========================Question Edit Start===============================//
        $('body').on('click', '.edit_question', function(e) {
            e.preventDefault();
            var err = 0;
            var that = $(this);
            that.attr('disabled', true);
            $('.form_input').css('border', '1px solid #e8ebf3');
            $('.form-control').css('border', '1px solid #e8ebf3');
            $(".form_input").each(function(item) {
                if ($.trim($(this).val()) == '') {
                    err = 1;
                    $(this).css('border', '1px solid #f00');
                    $('.' + $(this).attr('name')).html($(this).attr('name').replace('_', ' ')
                        .replace('_', ' ').replace('[]', ' ') + ' is required');
                }
            });
             
            var questions = CKEDITOR.instances.questions.getData();
            var option_1 = CKEDITOR.instances.option_1.getData();
            var option_2 = CKEDITOR.instances.option_2.getData();
            var option_3 = CKEDITOR.instances.option_3.getData();
            var option_4 = CKEDITOR.instances.option_4.getData();
            
            if($.trim(questions) == '') {
                err = 1;
                $('.question1').css('border', '1px solid #f00'); 
                $('.question').html('question is required');
            }
            if($.trim(option_1) == '') {
                err = 1;
                $('.option1').css('border', '1px solid #f00'); 
                $('.option_1').html('option 1 is required');
            }
            if($.trim(option_2) == '') {
                err = 1;
                $('.option2').css('border', '1px solid #f00'); 
                $('.option_2').html('option 2 is required');
            }
            if($.trim(option_3) == '') {
                err = 1;
                $('.option3').css('border', '1px solid #f00'); 
                $('.option_3').html('option 3 is required');
            }
            if($.trim(option_4) == '') {
                err = 1;
                $('.option4').css('border', '1px solid #f00'); 
                $('.option_4').html('option 4 is required');
            }
            var formData = new FormData($('#question_edit_frm')[0]);
            // formData.append("question", editor.getData()); // comment ck editor
            //formData.append("question", ques.getData());
            formData.append("question", questions);    
            formData.append("option_1", option_1);    
            formData.append("option_2", option_2);    
            formData.append("option_3", option_3);    
            formData.append("option_4", option_4);
            if (err == 0) {
                $.ajax({
                    data: formData,
                    url: question_save_update,
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': csrf_token,
                        '_token': csrf_token
                    },
                    contentType: false,
                    processData: false,
                    dataType: 'JSON',
                    success: function(data) {
                        if (data.status == 200) {
                            Swal.fire({
                                title: data.message,
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Ok'
                            }).then((result) => {
                                if (result.value) {
                                    window.location.href = question_list;
                                }
                            })
                        } else {
                            $('.question_edit_error').html(data.message);
                            that.attr('disabled', false);
                        }
                    },
                    error: function(data) {
                        $('.question_edit_error').html(data.message);
                        that.attr('disabled', false);
                    }
                })

            } else {
                that.attr('disabled', false);
            }
        })
        $('body').on('keyup', '.option1, .option2, .option3, .option4', function() {
            $(this).css('border', '1px solid #e8ebf3');
            $('.' + $(this).attr('name')).html('');
        })
        $('body').on('change', '.correct_option1', function() {
            $(this).css('border', '1px solid #e8ebf3');
            $('.' + $(this).attr('name')).html('');
        })
        //==========================Question Delete Start===============================//
        $('body').on('click', '.question_delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Are You Sure To Delete?',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        data: {
                            id: id
                        },
                        url: question_delete,
                        type: "POST",
                        headers: {
                            'X-CSRF-TOKEN': csrf_token,
                            '_token': csrf_token
                        },
                        success: function(data) {
                            if (data.status == 200) {
                                dataTable.draw();
                                Swal.fire(data.message);
                                if (data.question_count == data
                                    .test_question_count) {
                                    $('.add_ques').hide();
                                } else {
                                    $('.add_ques').show();
                                }
                            } else {
                                Swal.fire(data.message);
                                that.attr('disabled', false);
                            }
                        },
                        error: function(data) {
                            Swal.fire('Something is wrong, please try again');
                            that.attr('disabled', false);
                        }
                    })
                }
            })
        })
        //===========================Question Image Upload==============================//
        $('body').on('change', '#logo_upload', function () {
            $('.question_image').html('');
            var reader = new FileReader();
            reader.readAsDataURL(this.files[0]); 
            var that = $(this);
            reader.onload = function(e) {
                img = new Image();
                img.src = e.target.result;
                img.onload = function () {
                    var height = this.height;
                    var width = this.width;
                    var imgData = e.target.result;
                    var decode = imgData.split(';');
                    var decodeAgain = decode[0].split('/').pop();
                    if(decodeAgain == 'jpeg' || decodeAgain == 'png' || decodeAgain == 'jpg' ) {
                        // if(width >= 250 && height >= 250) {
                            $('#logo_upload').parent().children().attr('src',e.target.result);
                        // } else{
                        //     $('.question_image').html('** Recomended image size 250px X 250px');
                        //     that.val('');
                        // }
                    } else {
                        $('.question_image').html('** Image should be "Jpeg, Png, Jpg"');
                    }
                };  
            }
        });
    })
</script>

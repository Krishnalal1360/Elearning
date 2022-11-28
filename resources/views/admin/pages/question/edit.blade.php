@extends('admin.layout.master')
<style>
  .ck-content ul {
	list-style-type: disc;
  padding: 10px;
}
</style>
@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.test_series.list')}}">Test Series Management</a></li>
              <li class="breadcrumb-item" ><a href="{{route('admin.test_series.test.list', base64_encode($test_series_id))}}">Test Management</a></li>
              <li class="breadcrumb-item" ><a href="{{route('admin.test_series.test.question.list', $test_id)}}">Question Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Question Edit</li>
						</ol>
					</div>
            <h1>Edit Question ({{$test_name}})</h1>
            <!-- Add Chapter -->
            <form id="question_edit_frm">
            <div class="card">
              
              <div class="card-body">
                <div class="row">

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Question <span class="text-danger">*</span></label>
                    <!-- <textarea name="question" class="form-control question1" placeholder="Question"  id="question">{{$question->questions}}</textarea>
                    <p class="text-danger question" style="font-style: italic; font-size: small;"></p>
                    <span class="text-danger text-left" id="description-error"></span>{{-- ckeditor imageupload validation error div --}} -->
                    <textarea name="question" class="form-control question1" placeholder="Question" rows="10" cols="30" id="questions">{{$question->questions}}</textarea>
                    <p class="text-danger question" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="col-lg-6">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="package-image">
                          <label for="" class="form-label">Edit Question Image (click the box for select image)</label>
                          <div class="row">
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <label class="img-wrapper" for="logo_upload">
                                  @if($question->ckeditor_image == '')
                                  <img src="{{asset('admin/images/no-picture.png')}}" alt=""/>
                                  @else
                                  <img src="{{asset('admin/question/ckeditor_image')}}/{{$question->ckeditor_image}}" alt=""/>
                                  @endif
                                  <input type="file" class="d-none " name="question_image" id="logo_upload">
                                </label>
                              </div>
                            </div>
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <h6 class="img-title">
                                  Please add proper image
                                </h6>
                                <p class="img-size-desc">
                                  Recommended Size: 250px to 250px.
                                </p>
                                <p class="img-size-desc">
                                  Supported Formats: JPG, JPEG, PNG.
                                </p>
                              </div>
                            </div>
                          </div>
                          <p class="text-danger question_image" style="font-style: italic; font-size: small;"></p>
                        </div>
                      </div>
                    </div>

                  </div>
                  <!-- <div class="col-lg-12">
                    <button type="button" class="btn btn-secondary super" style="width:60px;height:30px;display:inline;float: right; margin-right:10px;">Super</button>
                    <button type="button" class="btn btn-info sub" style="width:60px;height:30px;display:inline;float:right; margin-right: 10px;">Sub</button>
                  </div> -->

                  <div class="form-group col-lg-6 newtest">
                    <label for="batchName" class="form-label">Option 1 <span class="text-danger">*</span></label>
                    <textarea name="option_1" class="form-control option1" placeholder="Option 1" rows="10" cols="30" id="option_1">{{$question->getAnswer->option1}}</textarea>
                    <!-- <input type="text" name="option_1" class="form-control form_input option1" placeholder="Option" value="{{$question->getAnswer->option1}}"/> -->
                    <p class="text-danger option_1" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Option 2 <span class="text-danger">*</span></label>
                    <textarea name="option_2" class="form-control option2" placeholder="Option 2" rows="10" cols="30" id="option_2">{{$question->getAnswer->option2}}</textarea>
                    <!-- <input type="text" name="option_2" class="form-control form_input option2" placeholder="Option" value="{{$question->getAnswer->option2}}"/> -->
                    <p class="text-danger option_2" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Option 3 <span class="text-danger">*</span></label>
                    <textarea name="option_3" class="form-control option3" placeholder="Option 3" rows="10" cols="30" id="option_3">{{$question->getAnswer->option3}}</textarea>
                    <!-- <input type="text" name="option_3" class="form-control form_input option3" placeholder="Option" value="{{$question->getAnswer->option3}}"/> -->
                    <p class="text-danger option_3" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Option 4 <span class="text-danger">*</span></label>
                    <textarea name="option_4" class="form-control option4" placeholder="Option 4" rows="10" cols="30" id="option_4">{{$question->getAnswer->option4}}</textarea>
                    <!-- <input type="text" name="option_4" class="form-control form_input option4" placeholder="Option" value="{{$question->getAnswer->option4}}"/> -->
                    <p class="text-danger option_4" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-12">
                    <label for="employeeName" class="form-label">Correct Option <span class="text-danger">*</span></label>
                    <select name="correct_option" class="js-ExamType form-control form_input correct_option1">
                      <option value="">Select Correct Option</option>
                      <option value="1" @if(1 == $question->getAnswer->answer){{'selected'}}@endif>Option 1</option>
                      <option value="2" @if(2 == $question->getAnswer->answer){{'selected'}}@endif>Option 2</option>
                      <option value="3" @if(3 == $question->getAnswer->answer){{'selected'}}@endif>Option 3</option>
                      <option value="4" @if(4 == $question->getAnswer->answer){{'selected'}}@endif>Option 4</option>
                    </select>
                    <p class="text-danger correct_option" style="font-style: italic; font-size: small;"></p>
                    <input type="hidden" name="test_id" value="{{$test_id}}">
                    <input type="hidden" name="test_series_id" value="{{$test_series_id}}">
                  </div>

                  <input type="hidden" name="edit_id" value="{{$question->id}}">
                  <input type="hidden" name="ans_id" value="{{$question->getAnswer->id}}">
                  <input type="hidden" name="ckeditor_image_edit" class="ckeditor_image_edit" value="{{$question->ckeditor_image}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger question_edit_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="submit" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_question">Update</button>
                    <a href="{{route('admin.test_series.test.question.list', $test_id)}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                  </div>

              </div>
            </div>
            </div>
            <!-- //Add test practice set -->
            <!--// MAIN BODY CONTENT -->
		</div>
	</div>
@endsection
@section('scripts')
@include('admin.scripts.question')
<script type="text/javascript">
  var question_list = "{{route('admin.test_series.test.question.list', $test_id)}}";
  var testId = "{{$test_id}}";

  CKEDITOR.replace( 'questions' );
  CKEDITOR.replace( 'option_1' );
  CKEDITOR.replace( 'option_2' );
  CKEDITOR.replace( 'option_3' );
  CKEDITOR.replace( 'option_4' );

  // ClassicEditor
  //   .create( document.querySelector('#question'))
  //   .then( newEditor => {
  //       ques = newEditor;
  //   })
  //   .catch( error => {
  //     console.error( error );
  //   });
 
  // ques.editing.view.document.on( 'keyup', () => {
  //     $(this).css('border', '1px solid #e8ebf3');
  //     $('.question').html(''); // returns editor's HTML
  // });

  // $('body').on('click', '.super', function() {
  //     // $( "input" ).hasClass( "question1" ) {
  //     //   console.log()
  //     // }
  //     var option = window.getSelection().toString();
  //     var change = option.sup();
  //     var username = option.substring(0, option.indexOf(change));
  //     console.log(username );
  //     console.log(change);



  //     var flag = 0;
  //   sel = window.getSelection();
  //   console.log(sel.rangeCount);
  //   for (var i = 0; i < sel.rangeCount; i++) {
  //       var $sNode = $(sel.getRangeAt(i).startContainer.parentNode);
  //       var $eNode = $(sel.getRangeAt(i).endContainer.parentNode);
  //       //console.log($sNode.html());
  //       console.log($eNode.prop("class"));
  //       if ($sNode.prop("class") == "newtest" && $eNode.prop("class") == "newtest"){
  //           $sNode.html($sNode.html().replace(sel,"<sup>"+ sel + "</sup>"));
  //       }
  //   }

  // })

  // $('body').on('click', '.sub', function() {
  //     var option = window.getSelection().toString();
  //     var change = option.sub();
  //     console.log(change);
  // })

</script>
@endsection
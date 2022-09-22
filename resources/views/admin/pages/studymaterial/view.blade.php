@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" aria-current="page"><a href="{{route('admin.studymaterial.list')}}">Study Material Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Study Material View</li>
			</ol>
		</div>
    
      <!-- Table -->
      <div class="card">
        <div class="card-header pt-5">
          <h2>Study Material Details</h2>
          @if($transaction == 0)
          <div class="filter-group">
            <a href="{{route('admin.studymaterial.edit', base64_encode($studymaterial->id))}}"><button class="btn edit-btn fs-14"><i class="fa fa-pencil"></i> Edit</button></a>
          </div>
          @endif
        </div>
        <div class="card-body pt-3">
          <div class="details-box mb-7">
            <div class="row">
              <div class="col-lg-6">
                <ul class="details-list">
                  <li>
                    <label>Category Name</label>
                    <span>{{isset($studymaterial->getCategory->name) ? $studymaterial->getCategory->name : ' '}}</span>
                  </li>

                  <li>
                    <label>Batch Name</label>
                    <span>{{isset($studymaterial->getBatch->batch_name) ? $studymaterial->getBatch->batch_name : ' '}}</span>
                  </li>

                  <li>
                    <label>Subject Name</label>
                    <span>{{isset($studymaterial->getSubject->subject_name) ? $studymaterial->getSubject->subject_name : ' '}}</span>
                  </li>

                  <li>
                    <label>Chapter Name </label>
                    <span>{{isset($studymaterial->getChapter->chapter_name) ? $studymaterial->getChapter->chapter_name : ' '}}</span>
                  </li>
                  <li>
                    <label>Class Name </label>
                    <span>{{isset($studymaterial->getClass->class_name) ? $studymaterial->getClass->class_name : ' '}}</span>
                  </li>

                  <li>
                    <label>Upload Pdf </label>
                    <span>
                      <?php $file_name = '';
                          if($studymaterial->pdf_file){ 
                             // $url = \Storage::url('studymaterials_pdf/'.$studymaterial->pdf_file);
                            // $url = url('storage/studymaterials_pdf/'.$studymaterial->pdf_file);
                            // $url = asset('admin/images/studymaterials_pdf').'/'.$studymaterial->pdf_file;
                            $url = $studymaterial->pdf_file;
                            echo $file_name = '<a href="'. $url.'" target="_blank">Pdf </a>';                          
                      }?>                      
                    </span>
                  </li>

                  <li>
                    <label>Youtube Link</label>
                    <span> <a href="{{$studymaterial->youtube_link}}" target="_blank">View</a></span>
                  </li>                 

                  <li>
                    <label>Status</label>
                    <span>
                      @if($studymaterial->is_active == 1)
                        Active
                      @else
                        Inactive
                      @endif
                    </span>
                  </li>               
                </ul>
              </div>
            </div>
          </div>

          <div class="test-footer">
            <a href="{{route('admin.studymaterial.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Back</a>
          </div>
        </div>
      <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
@endsection
@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
	<div class="side-app">
		<div class="page-header">
			<ol class="breadcrumb">
        <li class="breadcrumb-item" ><a href="{{route('admin.subject.list')}}">Subject Management</a></li>
				<li class="breadcrumb-item" aria-current="page">Chapter Management</li>
			</ol>
		</div>
		<!-- MAIN BODY CONTENT -->
        <h1>Chapter List</h1>
        
        <!-- Filter End-->
        <div class="card min-h-80">  
        	           
        <div class="card-body">
        <!-- Table -->
        <div class="card">
          <div class="card-header pt-5"> 
            <h2>Chapter List</h2>
            <!-- @if($transaction == 0) -->
            <div class="filter-group">
              <a href="{{route('admin.subject.chapter.add', $id)}}" ><button type="button" class="btn btn-primary add-btn add-btn-sm"><i class="fa fa-plus-circle"></i>Add Chapter</button></a>
            </div>
            <!-- @endif -->
          </div>
          <div class="card-body">
            	<input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for subject or chapter name..." id="name_filter" name="name_filter"/>
          </div> 

          <div class="card-body pt-0">
          	<p class="text-right font-bold mb-2 total_chapter">Total No of Chapter: 0</p>
            <div class="">
              <table id="chapter-manager" class="stripe row-border order-column dataTable no-footer">
                <thead>
                  <tr>
                    <th>Chapter Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th>Subject Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                    <th style="color: #323B4F;">Action </th>
                  </tr>
                </thead>
                
              </table>
            </div>
          </div>
        </div>
        <!-- //Table -->
        <!--// MAIN BODY CONTENT -->
	</div>
</div>
@endsection
@section('scripts')
@include('admin.scripts.chapter')
<script type="text/javascript">
  var subjectid = "{{$id}}";
</script>
@endsection

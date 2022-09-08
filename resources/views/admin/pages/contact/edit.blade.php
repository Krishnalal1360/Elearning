@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.contact.list')}}">Contact Us Management</a></li>
							<li class="breadcrumb-item active" aria-current="page">Contact Us Edit</li>
						</ol>
					</div>
            <h1>Edit Contact Us</h1>
            <!-- Edit batch -->
            <form id="contact_edit_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Name </label>
                    <input type="text" class="form-control" placeholder="Name" value="{{$contact->name}}" disabled />
                  </div>

                  <div class="form-group col-lg-6">
                    <label for="batchName" class="form-label">Slug </label>
                    <input type="text" class="form-control" placeholder="Slug" value="{{$contact->slug}}" disabled />
                  </div>

                  <div class="form-group col-lg-12">
                    <label for="batchName" class="form-label">Value <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control form_input">{{$contact->value}}</textarea>
                    <p class="text-danger description" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <input type="hidden" name="edit_id" value="{{$contact->id}}">
                  <div class="test-footer col-lg-12">
                    <p class="text-danger contact_edit_error" style="font-style: italic; font-size: small; text-align: center;"></p>
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 edit_contact">Update</button>
                    <a href="{{route('admin.contact.list')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                  </div>

              </div>
            </div>
            </div>
            <!-- //Edit contact -->
            <!--// MAIN BODY CONTENT -->
		</div>
	</div>
@endsection
@section('scripts')
@include('admin.scripts.contact')
@endsection
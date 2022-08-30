@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.home')}}">Dashboard</a></li>
							<li class="breadcrumb-item active" aria-current="page">Change Password</li>
						</ol>
					</div>
            <h1>Change Password</h1>
            <!-- Add test Package -->
            <form id="user_password_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="form-group col-lg-4">
                    <label for="password" class="form-label">Old Password <span class="text-danger">*</span></label>
                    <input type="text" name="old_password" class="form-control form_input" placeholder="********" id="opass" data-title="opass"/>
                    <p class="text-danger opass" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="password" class="form-label">New Password <span class="text-danger">*</span></label>
                    <input type="text" name="password" class="form-control form_input" placeholder="********" id="pass" data-title="pass"/>
                    <p class="text-danger pass" style="font-style: italic; font-size: small;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="cpassword" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                    <input type="text" name="confirm_password" class="form-control form_input" placeholder="********" id="cpass" data-title="cpass"/>
                    <p class="text-danger cpass" style="font-style: italic; font-size: small;"></p>
                  </div>
                  <p class="text-danger error" style="font-style: italic; font-size: small;"></p>
                  <div class="test-footer col-lg-12">
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 password_update">Update</button>
                    <a href="{{route('admin.home')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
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
@include('admin.scripts.profile')
<!-- <script type="text/javascript" src="{{asset('js/admin/profile.js?v='.time())}}"></script> -->
@endsection
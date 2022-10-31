@extends('admin.layout.master')

@section('content')
<div class="app-content  my-3 my-md-5">
				<div class="side-app">
					<div class="page-header">
						<ol class="breadcrumb">
              <li class="breadcrumb-item" ><a href="{{route('admin.home')}}">Dashboard</a></li>
							<li class="breadcrumb-item active" aria-current="page">User Profile</li>
						</ol>
					</div>
            <h1>User Profile</h1>
            <!-- User Profile -->
            <form id="profile_frm">
            <div class="card">
              <div class="card-body">
                <div class="row">

                  
                  <div class="form-group col-lg-4">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input" placeholder="Name" value="{{$user->name}}" />
                    <p class="text-danger name" style="font-style: italic; font-size: small; text-align: center;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control form_input" placeholder="Username" value="{{$user->username}}" disabled style="background-color : #d1d1d1;"/>
                    <p class="text-danger username" style="font-style: italic; font-size: small; text-align: center;"></p>
                  </div>

                  <div class="form-group col-lg-4">
                    <label for="email" class="form-label">Email </label>
                    <input type="text" class="form-control form_input" id="email" placeholder="Email" value="{{$user->email}}" disabled style="background-color : #d1d1d1;" />
                    <p class="text-danger email" style="font-style: italic; font-size: small; text-align: center;"></p>
                  </div>

                  
                  <div class="col-lg-12">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="package-image">
                          <label for="" class="form-label">Update Avatar</label>
                          <div class="row">
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <label class="img-wrapper" for="logo_upload">
                                  @if(!isset($user->avater))
                                  <img src="{{asset('admin/images/no-picture.png')}}" alt=""/>
                                  @else
                                  <img src="{{asset('admin/images/avaters/'.$user->avater)}}" alt=""/>
                                  @endif
                                  <input type="file" class="d-none " name="avatar" id="logo_upload">
                                </label>
                              </div>
                            </div>
                            <div class="col-md-6 col-lg-6">
                              <div class="form-group">
                                <h6 class="img-title">
                                  Please add proper avatar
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
                        </div>
                        <p class="text-danger avatar1" style="font-style: italic; font-size: small; text-align: center;"></p>
                      </div>
                    </div>

                  </div>
                  
                  <div class="test-footer col-lg-12">
                    <button type="button" class="btn btn-primary btn-streach font-book mt-6 fs-14 profile_update">Update</button>
                    <a href="{{route('admin.home')}}" class="btn btn-outline-primary btn-pill btn-streach font-book ml-3 mt-6 fs-14">Cancel</a>
                  </div>

              </div>
            </div>
            </div>
            <!-- //Add profile update -->
            <!--// MAIN BODY CONTENT -->
		</div>
	</div>
@endsection
@section('scripts')
@include('admin.scripts.profile')
<!-- <script type="text/javascript" src="{{asset('js/admin/profile.js?v='.time())}}"></script> -->
@endsection
<?php
  use App\Models\BranchUser;
?>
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

                  @if(Auth::guard('admin')->user()->role == 2)
                  <div class="form-group col-lg-4">
                  @else
                  <div class="form-group col-lg-6">
                  @endif
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form_input" placeholder="Name" value="{{$user->name}}" />
                  </div>

                  @if(Auth::guard('admin')->user()->role == 2)
                  <div class="form-group col-lg-4">
                  @else
                  <div class="form-group col-lg-6">
                  @endif
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control form_input" placeholder="Username" value="{{$user->username}}" disabled style="background-color : #d1d1d1;" />
                  </div>

                  @if(Auth::guard('admin')->user()->role == 2)
                  <div class="form-group col-lg-4">
                  @else
                  <div class="form-group col-lg-6">
                  @endif
                    <label for="email" class="form-label">Email </label>
                    <input type="text" class="form-control form_input" id="email" placeholder="Email" value="{{$user->email}}" disabled style="background-color : #d1d1d1;" />
                  </div>

                  @if(Auth::guard('admin')->user()->role == 2)
                  <?php
                    $branch_id = BranchUser::where('user_id', Auth::guard('admin')->user()->id)->first()->branch_id;
                  ?>
                  <div class="form-group col-lg-6">
                    <label for="branch" class="form-label">Branch<span class="text-danger">*</span></label>
                    <select name="branch" class="js-ExamType form-control form_input">
                      @if($branch)
                        @foreach($branch as $branch)
                          <option value="{{$branch->id}}" @if($branch->id == $branch_id){{'selected'}}@endif>{{$branch->branch_name}}</option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                  @endif

                  <div class="form-group col-lg-6">
                    <label for="address" class="form-label">Address </label>
                    <input type="text" name="address" class="form-control" placeholder="Address" value="{{$user->address}}" />
                  </div>
                  <div class="col-lg-6">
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
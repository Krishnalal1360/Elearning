<div class="app-header1 header py-1 d-flex">
	<div class="container-fluid">
		<div class="d-flex align-items-center">
			<a aria-label="Hide Sidebar" class="app-sidebar__toggle sho" data-toggle="sidebar" href="#" style="display: none;"></a>
			<a class="header-brand" href="{{route('admin.home')}}">
				<img src="{{ asset('admin/images/elearning_logo.jpeg') }}" class="header-brand-img" alt="E-Learning">
			</a>

			<a aria-label="Hide Sidebar" class="app-sidebar__toggle hid" data-toggle="sidebar" href="#"></a>

			<div class="d-flex order-lg-2 ml-auto">
				<div class="dropdown d-none d-md-flex">
					<!-- <a class="nav-link icon full-screen-link">
						<i class="fe fe-maximize floating" id="fullscreen-button"></i>
					</a> -->
				</div>

				<div class="dropdown">
					<a href="#" class="nav-link pr-0 leading-none user-img" data-toggle="dropdown">
						@if(!isset(Auth::guard('admin')->user()->avater))
	                      <img src="{{asset('admin/images/profile-avatar.jpg')}}" alt="profile-img" class="avatar avatar-md brround"/>
	                    @else
	                      <img src="{{asset('admin/images/avaters/'.Auth::guard('admin')->user()->avater)}}" alt="profile-img" class="avatar avatar-md brround"/>
	                    @endif
						<span class="user-name">{{ Auth::guard('admin')->user()->name }}</span>
						<i class="fa fa-caret-down"></i>
					</a>
					<div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow ">
						<!-- <a class="dropdown-item" href="{{ route('admin.profile') }}">
							<i class="fa fa-user" aria-hidden="true"></i> Profile
						</a> -->
						<a class="dropdown-item" href="{{ route('admin.changePassword') }}">
							<i class="fa fa-key" aria-hidden="true"></i> Change Password
						</a>
						<a class="dropdown-item" href="{{ route('admin.logout') }}">
							<i class="fa fa-sign-out" aria-hidden="true"></i> Log out
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
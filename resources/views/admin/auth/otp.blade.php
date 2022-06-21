@extends('admin.layout.admin_auth')

@section('title', 'OTP Login')

@section('content')

<div class="page ">
	<div class="page-content z-index-10">
		<div class="container">
			<div class="row">
				<div class="col-xl-4 col-md-4 col-md-4 d-block mx-auto">
					<div class="text-center">
						<img src="{{ asset('admin/images/logo.jpg') }}" class="header-img" alt="Pinlist logo">
					</div>
					<div class="card mb-0">
						<div class="card-header">
							<h3 class="card-title text-center">Enter the Security Code</h3>
						</div>
						<div class="card-body">
							@include('includes.alert')
							<form method="POST" action="{{ url('admin/otp/' . request()->id . '/login') }}">
								@csrf
								<div class="form-group">
									<label for="otp" class="form-label text-dark">Security Code</label>
									<input type="text" name="otp" value="{{ old('otp') }}" otp="{{ session('otp') }}" placeholder="Security Code" id="otp" class="form-control {{ $errors->has('otp') ? ' is-invalid' : '' }}" autocomplete="off" autofocus required>

									@if ($errors->has('otp'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('otp') }}</strong>
									</span>
									@endif
								</div>
								<div class="form-group">
									<label class="custom-control custom-checkbox">
		                                <a class="float-right small mt-1" href="{{ url('admin/otp/' . request()->id . '/generate') }}">
											<i class="fa fa-refresh" aria-hidden="true"></i>
		                                    Resend Security Code
		                                </a>
									</label>
								</div>
								<div class="form-footer mt-2">
									<button type="submit" class="btn btn-primary btn-streach-md btn-block fs-15 text-uppercase">
										Submit
									</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection
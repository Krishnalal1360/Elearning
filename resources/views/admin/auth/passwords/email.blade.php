@extends('admin.layout.admin_auth')

@section('content')

        <!--Page-->
        <div class="page ">
            <div class="page-content z-index-10">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-md-12 col-md-12 d-block mx-auto">
                            <div class="card mb-0">
                                <div class="card-header">
                                    <h3 class="card-title">Forgot Password</h3>
                                </div>
                                <div class="card-body">
                                    @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                    @endif
                                <form method="POST" action="{{ route('admin.password.email') }}">
                                @csrf
                                    <div class="form-group">
                                    <label class="form-label text-dark" for="exampleInputEmail1">{{ __('E-Mail Address') }}</label>
                                    <input type="email"placeholder="Enter email" id="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>

                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-footer">
                                    
                                    <button type="submit" class="btn btn-primary btn-block">
                                        {{ __('Send Password Reset Link') }}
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

        
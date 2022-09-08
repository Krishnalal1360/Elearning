@extends('admin.layout.admin_auth')

@section('title', 'Student Verification')

@section('content')

<div class="page ">
    <div class="page-content z-index-10">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-md-4 col-md-4 d-block mx-auto">
                    <div class="text-center">
                        <!-- <img src="{{ asset('admin/images/logo.jpg') }}" class="header-img" alt="Pinlist logo"> -->
                    </div>
                    <div class="card mb-0">
                        <div class="card-header">
                            <h3 class="card-title text-center">Verify to your Account</h3>
                        </div>
                        <div class="card-body">                            
                            <form method="POST" action="{{ url('/student/email-verified-link') }}">
                                @csrf                                
                                <div class="form-footer mt-2"> 
                                    @if($studentdata->email_verified == 0)
                                        <input type="hidden" name="sid" value="{{ base64_encode(base64_encode($studentdata->id)) }}">
                                        <button type="submit" class="btn btn-primary btn-streach-md btn-block fs-15 text-uppercase" data-sid="{{ base64_encode(base64_encode($studentdata->id)) }}">{{ __('Verify') }}</button>
                                    @else
                                        <button type="submit" class="btn btn-primary btn-streach-md btn-block fs-15 text-uppercase">{{ __('Verified') }}</button>
                                    @endif                                    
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
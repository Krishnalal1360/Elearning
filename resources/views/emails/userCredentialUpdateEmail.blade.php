@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')

<tr>
	<td style="padding-top: 20px;">
		<h1 style="font-size: 50px; margin: 0; text-transform: uppercase; font-weight: bold; border-bottom: 1px solid #213b78;">User Update Credentials</h1>
	</td>
</tr>
<tr>
	<td>
		<p>Dear {{$name}},</p>
		<!-- <p>This is your App Download link and Login Credentials</p> -->
		<p>Your profile is updated by super admin. This is your Login Credentials</p>
		<p>Your Name is : <strong>{{$name}}</strong></p>
		<p>Your Email is : <strong>{{$email}}</strong></p>
		<p>Your Username is : <strong>{{$username}}</strong></p>
		<p>Your Password is : <strong>{{$password}}</strong></p>
		<!-- <p>Download the app below from store link and login with this credentials.</p> -->
		<!-- <p><a href="#" target="_blank">Google play store link for Andriod</a></p>
		<p><a href="#" target="_blank">iOS App Store Link</a></p> -->
		@include('email.partials.regards')
	</td>
</tr>

@endsection

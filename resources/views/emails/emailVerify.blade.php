@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')


<tr>
	<td>
		<p>Dear {{$full_name}},</p>
		<!-- <p>This is your App Download link and Login Credentials</p> -->
		<p>E-learning is glad to provide you the support you need. Feel free to contact us on {{$contactemail}} if you have any queries. Please click below the link and activate your email id.</p>
		@if($email_verified == 0)
		<p><a href="{{url('api/v1/Auth/email-varify/'.base64_encode($studnt_id))}}" target="_blank">Active Your Email</a></p>
        @else
        <p>Active Your Email</p>
		@endif

		@include('email.partials.regards')
	</td>
</tr>

@endsection

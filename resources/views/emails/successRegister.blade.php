@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')


<tr>
	<td>
		<p>Dear {{$full_name}},</p>
		<p>Your Username: {{$email}},</p>
		<p>Password: {{$password}},</p>
		<p>E-learning is glad to provide you the support you need. Feel free to contact us on {{$contactemail}} if you have any queries. Please click below the link and activate your email id.</p>
		@if($email_verified == 0)
		<p><a href="{{url('api/v1/email-varify/'.base64_encode($studnt_id))}}" target="_blank">Active Your Email</a></p>
        @else
        <p>You Have Already Active Your Email</p>
		@endif

	
	</td>
</tr>

@endsection

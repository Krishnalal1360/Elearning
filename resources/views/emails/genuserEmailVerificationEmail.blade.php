@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')

<tr>
	<td style="padding-top: 20px;">
		<h1 style="font-size: 50px; margin: 0; text-transform: uppercase; font-weight: bold; border-bottom: 1px solid #213b78;">{{$title}}</h1>
	</td>
</tr>
<tr>
	<td>
		<p>Dear {{$name}},</p>
		<!-- <p>This is your App Download link and Login Credentials</p> -->
		<p>Perpetuity Capital is glad to provide you the support you need. Feel free to contact us on {{$contactmail}} if you have any queries. Please click below the link and activate your email id.</p>
		@if($type == 'web')
		<p><a href="{{route('email.active', base64_encode($id))}}" target="_blank">Active Your Email</a></p>
		@else
		<p><a href="{{route('email.activate.success', base64_encode($id))}}" target="_blank">Active Your Email</a></p>
		@endif
		@include('email.partials.regards')
	</td>
</tr>

@endsection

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
		<p>Congratulations, </p><p>Your account has been created successfully. Perpetuity Capital is glad to provide you the support you need. Feel free to contact us on {{$contactmail}} if you have any queries.</p>
		@include('email.partials.regards')
	</td>
</tr>

@endsection

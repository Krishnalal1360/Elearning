@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')

<tr>
	<td style="padding-top: 20px;">
		<h3 style="font-size: 50px; margin: 0; text-transform: uppercase; font-weight: bold; border-bottom: 1px solid #213b78;">Your Loan has been approved by super admin</h3>
	</td>
</tr>
<tr>
	<td>
		<p>Dear {{$name}},</p>
		<!-- <p>This is your App Download link and Login Credentials</p> -->
		<p>Congratulations, </p><p>Your Loan Application for {{$loan_type}} with reference number #{{$ref_number}} has been approved by super admin and send to disburse mode. Perpetuity Capital is glad to provide you the support you need. Feel free to contact us on {{$contactmail}} if you have any queries.</p>
		<!-- <p>Download the app below from store link and login with this credentials.</p> -->
		<!-- <p><a href="#" target="_blank">Google play store link for Andriod</a></p>
		<p><a href="#" target="_blank">iOS App Store Link</a></p> -->
		@include('email.partials.regards')
	</td>
</tr>

@endsection

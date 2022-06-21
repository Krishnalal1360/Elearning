@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')

<tr>
	<td style="padding-top: 20px;">
		<h1 style="font-size: 50px; margin: 0; text-transform: uppercase; font-weight: bold; border-bottom: 1px solid #213b78;">Your EMI Paid successfully</h1>
	</td>
</tr>
<tr>
	<td>
		<p>Dear {{$name}},</p>
		<!-- <p>This is your App Download link and Login Credentials</p> -->
		<p>Congratulations, </p><p>Your Loan Application for {{$loan_type}} with loan account number #{{$lan_no}} emi number {{$emi_number}} has been paid successfully. It transaction Id is #{{$txn_id}}. Perpetuity Capital is glad to provide you the support you need. Feel free to contact us on {{$contactmail}} if you have any queries.</p>
		
		<!-- <p><a href="#" target="_blank">Google play store link for Andriod</a></p>
		<p><a href="#" target="_blank">iOS App Store Link</a></p> -->
		@include('email.partials.regards')
	</td>
</tr>

@endsection





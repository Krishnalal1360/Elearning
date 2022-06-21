@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')

<tr>
	<td style="padding-top: 20px;">
		<h3 style="font-size: 50px; margin: 0; text-transform: uppercase; font-weight: bold; border-bottom: 1px solid #213b78;">Loan has been disbursed</h3>
	</td>
</tr>
<tr>
	<td>
		<p>Dear {{$name}},</p>
		<!-- <p>This is your App Download link and Login Credentials</p> -->
		<p>Dear Customer, </p><p>Your Loan Application amount of Rs. {{$ln_loan_amount_approval}} against reference no. #{{$id}} has been disbursed. Payment should reflect in the account of the dealer within the next 24 – 48 hours. Please contact the dealer for your vehicle registration and delivery. The details of the Loan are below :-</p><p>Amount: Rs. {{$ln_loan_amount_approval}}</p><p>Tenure: {{$ln_loan_tenure}}</p><p>EMI Amount:{{$act_emi}}</p>

		<p>Please login and check pdf for your lan number before  payment</p>
		<p><a href="{{route('front.pay.loan.emi')}}" target="_blank">Emi Payment Link</a></p>
		<!-- <p><a href="#" target="_blank">Google play store link for Andriod</a></p>
		<p><a href="#" target="_blank">iOS App Store Link</a></p> -->
		<!-- <p>N.B : {{$ln_loan_amount_approval}}</p> -->
		@include('email.partials.regards')
	</td>
</tr>

@endsection

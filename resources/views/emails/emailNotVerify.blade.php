@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')


<tr>
	<td>
	
		
        <p>Your email successfully not verified</p>
		
		@include('email.partials.regards')
	</td>
</tr>

@endsection

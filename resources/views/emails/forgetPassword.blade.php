@extends('email.layouts.email')

@section('styles')
<style type="text/css">
</style>
@endsection

@section('content')

<tr>
	<td style="padding-top: 20px;">
		<h1 style="font-size: 50px; margin: 0; text-transform: uppercase; font-weight: bold; border-bottom: 1px solid #213b78;">Student Update Credentials</h1>
	</td>
</tr>
<tr>
	<td>
		<b>Click here bellow link to create new password</b><br>
		<a href="{{$url}}"><b>{{$url}}</b></a>
		@include('email.partials.regards')
	</td>
</tr>

@endsection

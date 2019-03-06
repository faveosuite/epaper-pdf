@extends('themes.ep-install.default1.layouts.template')

@section('content')
<style type="text/css">
	h1
	{
		color:#008A00;
	}
	h3
	{
		color: 19D119;
	}

</style>
<form action="{{URL::route('account-sign-In')}}" method="post">
<h1>You're All Set</h1>
<p>

<h3>Thank You</h3>
<p><br>
<input type="submit" value="submit" id="access1"><br><br>
<p>
</form>
@stop

@extends('themes.ep-install.default1.layouts.template')
   
@section('content')
<?php
$language=Session::get('language');
$timezone=Session::get('timezone');
$date=Session::get('date');
$datetime=Session::get('datetime');

$host=Session::get('host');
$databasename=Session::get('databasename');
$username=Session::get('username');
$password=Session::get('password');
?> 
<h1>Create Admin Account</h1>
{{Form::open(['url'=>route('postaccount')])}}
<!--  Hidden form fields -->
<input type="hidden" name="language" id="language" value="{{$language}}">
<input type="hidden" name="timezone" id="timezone" value="{{$timezone}}">
<input type="hidden" name="date" id="date" value="{{$date}}">
<input type="hidden" name="datetime" id="datetime" value="{{$datetime}}">

<input type="hidden" name="host" id="host" value="{{$host}}">
<input type="hidden" name="databasename" id="databasename" value="{{$databasename}}">
<input type="hidden" name="username" id="username" value="{{$username}}">
<input type="hidden" name="password" id="password" value="{{$password}}">

<!-- Personal Information -->
<h4>Personal Information</h4>
<b>First Name</b>
<input type="text" class="form-control" name="firstname" id="firstname">
<b>Last Name</b>
<input type="text" class="form-control" name="Lastname" id="Lasttname">
<b>Email</b>
<input type="text" class="form-control" name="email" id="email">
<h4>Login Information</h4>
<b>User Name</b>
<input type="text" class="form-control" name="username" id="username">
<b>Password</b>
<input type="password" class="form-control" name="password" id="password">
<b>Confirm Password</b>
<input type="password" class="form-control" name="confirmpassword" id="confirmpassword">
<br>
<button value="prev" id="access1"><a href="{{URL::route('configuration')}}" style="color:black">Prev</a></button>
<input type="submit"  value="next" id="access">
</form><br><p><br>
@stop
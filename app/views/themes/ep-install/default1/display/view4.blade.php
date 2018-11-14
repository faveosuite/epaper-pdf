@extends('themes.ep-install.default1.layouts.template')
@section('content')
<div class="form-box">     
<h1 class="box-header">Configuration</h1>
{{Form::open(['url'=>route('postconfiguration')])}}
                
<style type="text/css">
    input.rounded {
    border: 0.1px solid #ccc;
    border-radius: 4px;
    box-shadow: 0.3px 0.3px 0.3px #52CC29;
    font-size: 20px;
    padding: 4px 80px;
    outline: 0;
}
input.rounded:focus {
    border-color: #339933;
}
    
</style>

<h3>Database Connection</h3>
<br>
<form class="form-group" >
<!-- <b>Host</b><br> -->
<input type="text" class="rounded"  name="host" id="host" placeholder="Host" required><br><br>
<!-- <b>Database Name</b><br> -->
<input type="text" class="rounded" name="databasename" id="databasename" placeholder="Databsae Name" required><br><br>
<!-- <b>User Name</b><br> -->
<input type="text" class="rounded" name="username" id="username" placeholder="Username" required><br><br>
<!-- <b>User Password</b><br> -->
<input type="text" class="rounded" name="password" id="password" placeholder="Password" ><br><br><p>

<!-- <input type="submit" value="prev" id="access1"> -->
<button value="prev" id="access1"><a href="{{URL::route('localization')}}" style="text-color:black">Prev</a></button> 
<input type="submit"  value="next" id="access">
</form>
<br><br>
@stop



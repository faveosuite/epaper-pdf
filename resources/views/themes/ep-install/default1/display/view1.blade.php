@extends('themes.ep-install.default1.layouts.template')
@section('content')

<form action="{{URL::route('postlicence')}}" method="post">
<div class="body-box">
<div class="form-group">
	<h1>	Licence Agreement   </h1>
			@if(Session::has('fails'))
				<div class="alert alert-danger alert-dismissable">
	            <i class="fa fa-ban"></i>
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
				<p>{{Session::get('fails')}}</p>				
				</div>
				@endif
	 item is covered by our standard licenses. If your end product including the item is going to be free to the end user then a Regular License is what you need. An Extended License is required if the end user must pay to use the end product.</p>
<div class="form-group">
	<input type="checkbox" class="flat-red" id="accept" name="accept1"/> I accept <br>
	</div>
	 	<button value="prev" disabled="" id="access1">Prev</button>
	 	<input type="submit" disabled="" value="Next" id="access">

<script type="text/javascript">
	var checker = document.getElementById('accept');
	var sendbtn = document.getElementById('access');
	// when unchecked or checked, run the function
	checker.onchange = function(){
	    if(this.checked){
	        sendbtn.disabled = false;
	    } else {
	        sendbtn.disabled = true;
	    }
	}
	$(function() {
	$('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                    checkboxClass: 'icheckbox_flat-red',
                    radioClass: 'iradio_flat-red'
                });
	});
</script>

</div><br>
</form>	
</div><br>
@stop


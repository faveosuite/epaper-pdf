@extends('layout.main')

@section('content')

@if(Auth::check())    


</body>
</html>

<p>hello,{{Auth::user()->username}}</p>

@else

you are not signed in!


@endif

@stop

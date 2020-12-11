@extends('themes.ep-client.default1.layouts.client')
@section('date')
{{-- <span>{{ date_format($d1, 'l jS F Y') }}</span> --}}
<span><?php $date = Carbon\Carbon::now();
    echo $date->format('d-M-Y'); ?></span>
<div class="pt-2">
    <a href="{{ url('/') }}" class="btn btn-primary btn-xs">{{ trans('sentence.home') }}</a></h2>&nbsp;
    @if(auth()->guest())
    <a href="{{ url('/login') }}" class="btn btn-primary btn-xs">{{ trans('sentence.login') }}</a></h2>
    @endauth
    @if(!auth()->guest())
    <a href="{{ url('/ep-admin/newspaper/dashboard') }}" class="btn btn-primary btn-xs">{{ trans('sentence.dashboard') }}</a></h2>
    @endauth
</div>
@stop


@section('search')
<b>{{ trans('sentence.search_by_date') }}</b>

{!! Form::open(['url'=> '/search']) !!}
<input type="date"  id="js-date" name="date" required>
<p style="margin: 5px 0 10px;">
<input type="submit" value="{{ trans('sentence.search') }}"  class="btn btn-primary btn-xs">
{!! Form::close() !!}

@stop


@section('content')
@if($newspaperPages)
<iframe src="{{ URL::asset('ep-content/uploads/'.$dateFormat.'/'.$newspaperPages->file_name) }}" width="100%" height = "100%" scrolling="no"></iframe>
@endif
@stop


@section('paging')
<div id="pagination" class="row">
    <center>
        <ul class="pagination">
            @if($newspaperPages1 && (count($newspaperPages1) > 1))
            @foreach($newspaperPages1 as $newspaperPages2)
            <li class="page-item"><a class="page-link" href="{{  URL::to('/')}}/{{$dateFormat}}/{{$newspaperPages2->page_no}}">{{$newspaperPages2->page_no}}</a></li>
            @endforeach
            @endif
        </ul>
    </center>
</div>
@stop

{{-- not needed --}}
{{-- <script type="text/javascript">

  $(document).ready(function() {
    $('#js-date').datepicker();
});

</script> --}}


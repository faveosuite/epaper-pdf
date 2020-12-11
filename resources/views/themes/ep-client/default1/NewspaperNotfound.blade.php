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
@section('error')
<div class="box-body">
	<div class="content">
		<div class="error-page">
			<h6 class="headline text-info">Newspaper Not found</h6>
		</div>
	</div> 
</div>	
@stop
@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
    Newspaper Page   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i>{{ trans('sentence.home') }}</a></li>
    <li class="active">{{ trans('sentence.newspaper_page') }}</li>
    <li class="active">{{ trans('sentence.delete') }}</li>
</ol>
@stop
<!-- /breacrumbs -->
<!-- content -->
@section('content')
<!-- box -->
<div class="box box-primary">
    <!-- box-header -->
    <div class="box-header">
        <h3 class="box-title">{{ trans('sentence.delete_newspaperpage') }}</h3>
    </div><!-- /.box-header -->
    &nbsp;&nbsp;&nbsp;&nbsp;{{ trans('sentence.are_you_sure_you_want_to_delete_page_no') }}. <?php echo $Page->page_no; ?> of  ID. <?php echo $Page->id; ?> ?
    <!-- form -->
    {{ Form::open(['url'=> '/ep-admin/newspaperpage/delete', 'class'=>'form']) }}
    {{ Form::hidden('id',$Page->id)}}
    {{Form::hidden('newspaperID',$Page->newspaper_id)}}
    <div class="form-group">
        <p><br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ Form::submit(trans('sentence.delete_newspaperpage'), ['class' => 'btn btn-primary']) }}&nbsp;&nbsp;&nbsp;
            <a href="{{ url('ep-admin/newspaperpage/list/'.$Page->newspaper_id) }}" class="btn btn-danger btn-flat">{{trans('sentence.no')}} </a><br><p><br>
    </div>
    {{ Form::close() }} 
    <!-- /form -->
</div><!-- /.box -->
@stop
<!-- /content -->
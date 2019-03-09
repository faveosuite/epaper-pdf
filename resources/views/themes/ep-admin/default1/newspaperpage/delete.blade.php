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
    <li><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Newspaperpage</li>
    <li class="active">Delete</li>
</ol>
@stop
<!-- /breacrumbs -->
<!-- content -->
@section('content')
<!-- box -->
<div class="box box-primary">
    <!-- box-header -->
    <div class="box-header">
        <h3 class="box-title">Delete Newspaperpage</h3>
    </div><!-- /.box-header -->
    &nbsp;&nbsp;&nbsp;&nbsp;Are you sure you want to Delete Page  No. <?php echo $Page->page_no; ?> of  ID. <?php echo $Page->id; ?> ?
    <!-- form -->
    {{ Form::open(['url'=> '/ep-admin/newspaperpage/delete', 'class'=>'form']) }}
    {{ Form::hidden('id',$Page->id)}}
    {{Form::hidden('newspaperID',$Page->newspaper_id)}}
    <div class="form-group">
        <p><br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ Form::submit('Delete Newspaperpage', ['class' => 'btn btn-primary']) }}&nbsp;&nbsp;&nbsp;
            <a href="{{ url('ep-admin/newspaperpage/list/'.$Page->newspaper_id) }}" class="btn btn-danger btn-flat"> No </a><br><p><br>
    </div>
    {{ Form::close() }} 
    <!-- /form -->
</div><!-- /.box -->
@stop
<!-- /content -->
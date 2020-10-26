@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
    Newspaper
   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrummbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i>{{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.newspaper') }}</li>
    <li class="breadcrumb-item active">{{ trans('sentence.delete') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- conrent -->
@section('content')
<!-- card -->
<div class="card card-primary">
    <!-- header -->
    <div class="card-header">
        <h3 class="card-title">{{ trans('sentence.delete_newspaper') }}</h3>
    </div><!-- /.card-header -->
    <!-- form start -->
    <div class="card-body">
        &nbsp;&nbsp; <h4>{{ trans('sentence.are_you_sure_you_want_to_delete') }} <?php echo $newspaperID->date; ?> data ? </h4>
        <br>
        <!-- <a href="/list" class="btn btn-danger">Detele</a><a href="/list" class="btn btn-success">No<a>
        -->
        {{ Form::open(['url'=> '/ep-admin/newspaper/delete', 'class'=>'form']) }} 
        {{ Form::hidden('id', $newspaperID->id)}}
        <div class="form-group">
            {{ Form::submit(trans('sentence.delete_newspaper'), ['class' => 'btn btn-primary']) }}&nbsp;&nbsp;  
            <a href="{{ url('ep-admin/newspaper/list') }}" class="btn btn-danger"> {{ trans('sentence.no') }} </a>
        </div>

        {{ Form::close() }} 

    </div>
    <!-- /.body -->
</div><!-- /.card -->
@stop



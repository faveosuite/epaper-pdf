<?php
$newspaperID = $newspaperID->wrappedObject;
?>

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
<ol class="breadcrumb">
    <li><a href="{{Route('home')}}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Newspaper</li>
    <li class="active">Delete</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- conrent -->
@section('content')
<!-- box -->
<div class="box box-primary">
    <!-- header -->
    <div class="box-header">
        <h3 class="box-title">Delete Newspaper</h3>
    </div><!-- /.box-header -->
    <!-- form start -->
    <div class="box-body">
        &nbsp;&nbsp; <h4>Are you sure you want to Delete  <?php echo $newspaperID->date; ?> data ? </h4>
        <br>
        <!-- <a href="/list" class="btn btn-danger">Detele</a><a href="/list" class="btn btn-success">No<a>
        -->
        {{ Form::open(['url'=> '/ep-admin/newspaper/delete', 'class'=>'form']) }}
        {{ Form::hidden('id', $newspaperID->id)}}
        <div class="form-group">
            {{ Form::submit('Delete Newspaper', ['class' => 'btn btn-primary']) }}&nbsp;&nbsp;  
            <a href="/epaperlaravel/public/ep-admin/newspaper/list" class="btn btn-danger"> No </a>
        </div>

        {{ Form::close() }} 

    </div>
    <!-- /.body -->
</div><!-- /.box -->
@stop



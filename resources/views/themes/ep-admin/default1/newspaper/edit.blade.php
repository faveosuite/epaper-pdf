<?php
$date = $newspaperID->date;          
$publish_date = date("Y-m-d", strtotime($newspaperID->publishing_time));
?>

@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
  {{ trans('sentence.newspaper') }}
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="active">{{ trans('sentence.newspaper') }}</li>
    <li class="active">{{ trans('sentence.edit') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- box -->
<div class="box box-primary">
    <!-- box-header -->
    <div class="box-header">
        <h3 class="box-title">{{ trans('sentence.edit_newspaper') }}</h3>
    </div><!-- /.box-header -->
    <!-- form start -->
    <!-- <form role="form"> -->
    <!-- form open   -->
    {{ Form::open(['url'=> 'ep-admin/newspaper/edit']) }}
    <!-- body -->
    <div class="box-body">
        <!-- to check success or fails message from response from controller -->
        <!-- success -->
        @if(Session::has('success'))
        <div class="alert alert-success alert-dismissable">
            <i class="fa fa-ban"></i>
            <b>Alert!</b> Success.
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            {{Session::get('success')}}
        </div>
        @endif

        <!-- fails -->
        @if(Session::has('fails'))
        <div class="alert alert-danger alert-dismissable">
            <i class="fa fa-ban"></i>
            <b>Alert!</b> Failed.
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            {{Session::get('fails')}}                
        </div>
        @endif

        <!-- newspaperid -->
        <div class="form-group">
            <label>{{ trans('sentence.newspaper_id') }}</label>
            <input type="text" id="NewspaperID" name="NewspaperID" placeholder="Enter ..." class="form-control" value="{{$newspaperID->id}}" readonly="">
        </div>
        <!-- newspaper date -->
        <div class="form-group">
            <label for="exampleInputEmail1">{{ trans('sentence.newspaper_date') }}</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>                   
                <input type="date" class="form-control pull-right" id="date" name="date" value="{{$date}}" required/>
            </div>
            <!-- check for error in sessions -->
            @if($errors->has('date'))
            <div class="text-red">{{$errors->first('date')}}</div>
            @endif
        </div>
        <!-- number of pages -->
        <div class="form-group">
            <label for="exampleInputPassword1">{{ trans('sentence.no_of_pages') }}</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-file-o"></i>
                </div>       
                <input type="number" class="form-control pull-right" id="no_of_pages" name="no_of_pages" value="{{$newspaperID->no_of_pages}}" required/>
            </div><!-- /.input group -->
            <!-- check for error in sessions -->
            @if($errors->has('no_of_pages'))
            <div class="text-red">{{$errors->first('no_of_pages')}}</div>
            @endif
        </div>
        <!-- publish date -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.publish_date_and_time') }}</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-clock-o"></i>
                </div>
                <input type="date" class="form-control pull-right" id="publishing_time" name="publishing_time" value="{{$publish_date}}"required/>
            </div><!-- /.input group -->
            <!-- check for error in sessions -->
            @if($errors->has('publishing_time'))
            <div class="text-red">{{$errors->first('publishing_time')}}</div>
            @endif
        </div>
        <!-- checkbox -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.status') }}</label>
            {{ Form::select('status', array('1' => trans('sentence.active'), '0' => trans('sentence.inactive')), $newspaperID->status,array('class' => 'form-control')) }}        
        </div>
    </div><!-- /.box-body -->
    <!-- footer -->
    <div class="box-footer">
        <button type="submit" class="btn btn-primary">{{ trans('sentence.update') }}</button>
    </div>
    {{ Form::close() }}
    <!-- /form -->
</div><!-- /.box -->

@section('FooterInclude')

@stop
@stop
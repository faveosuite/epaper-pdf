@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
@stop
<!-- header -->
@section('PageHeader')
<h1>
    Newspaper
</h1>
@stop
<!-- /.header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="{{ url('ep-admin/newspaper/list') }}">Newspaper</a></li>
    <li class="active">Add</li>
</ol>
@stop
<!--/ breadcrumbs -->
<!-- content -->
@section('content')
<!-- box -->
<div class="box box-primary">
    <!-- box-header -->
    <div class="box-header">
        <h3 class="box-title">Add Newspaper</h3>
    </div><!-- /.box-header -->
    <!-- box-body -->
    <div class="box-body">
        <!-- to check success or fails message from response from controller -->
        <!-- success -->
        @if(Session::has('success'))
        <div class="alert alert-success alert-dismissable">
            <i class="fa fa-ban"></i>
            <b>Success!</b>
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
        <br>
        <!-- form start -->
        <!-- <form role="form"> -->
        {{ Form::open(['url'=> 'ep-admin/newspaper/add']) }}
        <!-- newspaper date -->
        <div class="form-group">
            <label for="exampleInputEmail1">Newspaper date</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input type="date" class="form-control pull-right" id="NewspaperDate" name="NewspaperDate" required>
            </div><!-- /.input group -->
            @if($errors->has('NewspaperDate'))
            <div class="text-red"> {{$errors->first('NewspaperDate')}}</div>
            @endif
        </div>
        <!-- number of pages -->
        <div class="form-group">
            <label for="exampleInputPassword1">No of pages</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-newspaper-o"></i>
                </div>
                <input type="number" class="form-control pull-right" id="NoOfPages" name="NoOfPages" required/>
            </div><!-- /.input group -->
            @if($errors->has('NoOfPages'))
            <div class="text-red"> {{$errors->first('NoOfPages')}}</div>
            @endif
        </div>
        <!-- publishing date and time -->
        <div class="form-group">
            <label for="exampleInputFile">Publish date & time</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-clock-o"></i>
                </div>
                <input type="date" class="form-control pull-right" id="PublishDate" name="PublishDate"  required/>
            </div><!-- /.input group -->
            @if($errors->has('PublishDate'))
            <div class="text-red">{{$errors->first('PublishDate')}}</div>
            @endif
        </div>
        <!-- status -->
        <div class="checkbox">
            <label for="exampleInputFile">Status</label>
            <select class="form-control" id="Status" name="Status">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
    </div><!-- /.box-body -->
    <!-- footer -->
    <div class="box-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
    <!-- /.footer -->
    {{ Form::close() }}
    <!-- /.form -->
</div><!-- /.box -->
<!-- footer include -->
@section('FooterInclude')


@stop
<!-- /.footer  include -->
@stop


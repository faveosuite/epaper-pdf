@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
    Newspaper Page
   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Newspaperpage</li>
    <li class="active">Edit</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- box -->
<div class="box box-primary">
    <!-- box-header -->
    <div class="box-header">
        <h3 class="box-title">Edit Newspaperpage</h3>
    </div><!-- /.box-header -->
    <!-- if session has errors -->
    <!-- success -->
    @if(Session::has('success'))
    <div class="alert alert-success alert-dismissable">
        <i class="fa fa-ban"></i>
        <b>Alert!</b> Success.
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        {{Session::get('success')}}
    </div>
    @endif
    <!-- failure -->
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
    {{ Form::open(['url'=> 'ep-admin/newspaperpage/edit']) }}
    <!-- box-body -->
    <div class="box-body">
        <!-- newspaperpage id -->
        <div class="form-group">
            <label>Newspaperpage ID</label>
            <input type="text" id="NewspaperpageID" name="NewspaperpageID" placeholder="Enter ..." class="form-control" value="{{$Page->id}}" readonly=""/>
        </div>
        <!-- newspaper id -->
        <div class="form-group">
            <label for="exampleInputPassword1">NewspaperID</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-newspaper-o"></i>
                </div>
                <input type="text" class="form-control pull-right" id="newspaperid" name="newspaperid" value="{{$Page->newspaper_id}}" readonly="" />
            </div><!-- /.input group -->            
        </div>
        <!-- oage number -->
        <div class="form-group">
            <label for="exampleInputEmail1">Page No.</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input type="text" class="form-control pull-right" id="pageno" name="pageno" value="{{$Page->page_no}}" required/>
            </div><!-- /.input group -->
        </div>
        <!-- filename -->
        <div class="form-group">
            <label for="exampleInputFile">File Name</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-clock-o"></i>
                </div>
                <input type="text" class="form-control pull-right" id="filename" name="filename" value="{{$Page->file_name}}" required/>
            </div><!-- /.input group -->
        </div>
        <!-- status -->
        <div class="checkbox">
            <label for="exampleInputFile">Status</label>
            {{ Form::select('Status', array('1' => 'Active', '0' => 'Inactive'), $Page->status,array('class' => 'form-control') ) }}
        </div>
    </div><!-- /.box-body -->
    <!-- box-footer -->
    <div class="box-footer">
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
    <!-- /boxfooter -->
    {{ Form::close() }}
    <!-- /formm -->
</div><!-- /.box -->
@stop

<!-- content -->
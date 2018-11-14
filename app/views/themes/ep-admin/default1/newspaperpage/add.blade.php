<?php
$publish_date = $newspaperID->publishing_time;          //publish date
$newspaperID = $newspaperID->wrappedObject;             //newwspaper id
?>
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
    <li><a href="{{Route('home')}}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Newspaper Page</li>
    <li class="active">Add</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- box -->
<div class="box box-primary">
    <!-- bbox-header -->
    <div class="box-header">
        <h3 class="box-title">Add Newspaperpage</h3> 
    </div><!-- /.box-header -->
    <!-- form -->
    {{Form::open(['url'=>'ep-admin/newspaperpage/add','files'=>true])}} 
    {{Form::hidden('id',$newspaperID->id)}}
    <!-- if session  has errors -->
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
    <!-- box-body -->
    <div class="box-body">
        <!-- newspaper id -->
        <div class="form-group">
            <label>Newspaper ID</label>
            <input type="text"   name="newspaper_id" id="newspaper_id" placeholder="Enter ..." class="form-control" value="{{$newspaperID->id}}" readonly>
        </div>
        <!-- newspaperdate -->
        <div class="form-group">
            <label>Newspaper Date</label> <!-- cant disable else upload error -->
            <input type="date" class="form-control pull-right" id="hid_Date" name="hid_Date" value="{{$newspaperID->date}}" readonly><br>
        </div>
        <!-- page  number -->
        <p><br>
        <div class="form-group">
            <label>Page No.</label>
            <select class="form-control" name="page_no" id="page_no">
                <?php for ($x = 1; $x <= $newspaperID->no_of_pages; $x++) { ?><option value=" <?php echo $x; ?>"><?php echo $x; ?></option><?php } ?>                                              
            </select>
        </div>
        <!-- upload file(pdf) -->
        <div>
            <label  for="myfile" >uploadfile(pdf)</label><br>
            @if($errors->has('file'))
            <div class="text-red"> {{$errors->first('file')}}</div>
            @endif
            <div   class="btn btn-default btn-file" style="color:blue">uploadfile
                <input  type ="file" name="file" id="" style="color:blue" > 
            </div>
            <!-- status -->
            <div class="checkbox">
                <label for="exampleInputFile">Status</label>
                {{ Form::select('Status', array('1' => 'Active', '0' => 'Inactive'), $newspaperID->status,array('class' => 'form-control') ); }}
            </div> 
        </div>
        <br>
        <input type="submit" value="submit" class="btn btn-primary btn-flat">
        {{Form::close()}}
        <!-- /form -->
        </p>
    </div>
    <!-- /box-body -->
</div>
<!-- /.box -->
@stop
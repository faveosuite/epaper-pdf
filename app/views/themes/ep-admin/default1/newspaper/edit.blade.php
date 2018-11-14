<?php
$date = $newspaperID->newspaper_date;           //Read from presenter
$publish_date = $newspaperID->publishing_time; //Read from presenter
$newspaperID = $newspaperID->wrappedObject;     //posted from get method
?>

@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
    Newspaper
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{Route('home')}}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Newspaper</li>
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
        <h3 class="box-title">Edit Newspaper</h3>
    </div><!-- /.box-header -->
    <!-- form start -->
    <!-- <form role="form"> -->
    <!-- form open   -->
    {{ Form::open(['url'=> 'ep-admin/newspaper/edit']) }}
    <!-- body -->
    <div class="box-body">
        <?php
        foreach ($options as $op) {       //option table read from model
            if ($op->option_name == "date_format") {   //to read the value of the dateformat
                $dateformat = $op->option_value;
            }
            if ($op->option_name == "date_time_format") {   //to read the value of the datetimeformat
                $datetimeformat = $op->option_value;
            }
        }
        if ($dateformat == 'd/m/Y') {                //  to check which date format is used
            $dateformat1 = 'dd/mm/yyyy';          //format for placeholder
        } elseif ($dateformat == 'm/d/Y') {            //  to check which date format is used
            $dateformat1 = 'mm/dd/yyyy';          //format for placeholder
        } elseif ($dateformat == 'Y/m/d') {           //  to check which  date format is used
            $dateformat1 = 'yyyy/mm/dd';          //format for placeholder
        }


        if ($datetimeformat == 'd/m/Y H:i') {          //  to check which datetime format is used
            $datetimeformat1 = 'd/m/y h:m';        //format for placeholder
        } elseif ($datetimeformat == 'm/d/Y H:i') {        //  to check which datetime format is used
            $datetimeformat1 = 'm/d/y h:m';            //format for placeholder
        } elseif ($datetimeformat == 'Y/m/d H:i') {        //  to check which datetime format is used
            $datetimeformat1 = 'y/m/d h:m';            //format for placeholder
        }
        ?>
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
            <label>Newspaper ID</label>
            <input type="text" id="NewspaperID" name="NewspaperID" placeholder="Enter ..." class="form-control" value="{{$newspaperID->id}}" readonly="">
        </div>
        <!-- newspaper date -->
        <div class="form-group">
            <label for="exampleInputEmail1">Newspaper date</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>                   
                <input type="text" class="form-control pull-right" id="NewspaperDate" name="NewspaperDate" value="{{$date}}" required/>
            </div>
            <!-- check for error in sessions -->
            @if($errors->has('NewspaperDate'))
            <div class="text-red">{{$errors->first('NewspaperDate')}}</div>
            @endif
        </div>
        <!-- number of pages -->
        <div class="form-group">
            <label for="exampleInputPassword1">No of pages</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-file-o"></i>
                </div>       
                <input type="text" class="form-control pull-right" id="NoOfPages" name="NoOfPages" value="{{$newspaperID->no_of_pages}}" required/>
            </div><!-- /.input group -->
            <!-- check for error in sessions -->
            @if($errors->has('NoOfPages'))
            <div class="text-red">{{$errors->first('NoOfPages')}}</div>
            @endif
        </div>
        <!-- publish date -->
        <div class="form-group">
            <label for="exampleInputFile">Publish date & time</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-clock-o"></i>
                </div>
                <input type="text" class="form-control pull-right" id="PublishDate" name="PublishDate" value="{{$publish_date}}"required/>
            </div><!-- /.input group -->
            <!-- check for error in sessions -->
            @if($errors->has('PublishDate'))
            <div class="text-red">{{$errors->first('PublishDate')}}</div>
            @endif
        </div>
        <!-- checkbox -->
        <div class="checkbox">
            <label for="exampleInputFile">Status</label>
            {{ Form::select('Status', array('1' => 'Active', '0' => 'Inactive'), $newspaperID->status,array('class' => 'form-control')); }}        
        </div>
    </div><!-- /.box-body -->
    <!-- footer -->
    <div class="box-footer">
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
    {{ Form::close() }}
    <!-- /form -->
</div><!-- /.box -->

@section('FooterInclude')
<script type="text/javascript">
// place holders for NewspaperDate & PublishDate input fields
    $(document).ready(function() {
        $("#NewspaperDate").inputmask("{{$dateformat1}}", {"placeholder": "*"});
    });
    $(document).ready(function() {
        $("#PublishDate").inputmask("{{$datetimeformat1}}", {"placeholder": "*"});
    });
</script>
@stop
@stop
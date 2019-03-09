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

        <?php
        foreach ($options as $op) {     //option table read from model
            if ($op->option_name == "date_format") {        //to read the value of the dateformat
                $dateformat = $op->option_value;
            }
            if ($op->option_name == "date_time_format") {       //to read the value of the datetimeformat
                $datetimeformat = $op->option_value;
            }
        }

        if ($dateformat == 'd/m/Y') {
            $dateformat = 'dd/mm/yyyy';
            $dateformat1 = 'd/m/Y';
        } elseif ($dateformat == 'm/d/Y') {
            $dateformat = 'mm/dd/yyyy';
            $dateformat1 = 'm/d/Y';
        } elseif ($dateformat == 'Y/m/d') {
            $dateformat = 'yyyy/mm/dd';
            $dateformat1 = 'Y/m/d';
        } elseif ($dateformat == 'd.m.Y') {
            $dateformat = 'dd.mm.yyyy';
            $dateformat1 = 'd.m.Y';
        } elseif ($dateformat == 'm.d.Y') {
            $dateformat = 'mm.dd.yyyy';
            $dateformat1 = 'm.d.Y';
        } else {
            $dateformat = 'yyyy.mm.dd';
            $dateformat1 = 'Y.m.d';
        }

        if ($datetimeformat == 'd/m/Y H:i') {
            $datetimeformat = 'd/m/y h:s';
            $datetimeformat1 = 'd/m/Y H:i';
        } elseif ($datetimeformat == 'm/d/Y H:i') {
            $datetimeformat = 'm/d/y h:s';
            $datetimeformat1 = 'm/d/Y H:i';
        } elseif ($datetimeformat == 'Y/m/d H:i') {
            $datetimeformat = 'y/m/d h:s';
            $datetimeformat1 = 'Y/m/d H:i';
        } elseif ($datetimeformat == 'd.m.Y H:i') {
            $datetimeformat = 'd.m.y h:s';
            $datetimeformat1 = 'd.m.Y H:i';
        } elseif ($datetimeformat == 'm.d.Y H:i') {
            $datetimeformat = 'm.d.y h:s';
            $datetimeformat1 = 'm.d.y H:i';
        } elseif ($datetimeformat == 'Y.m.d H:i') {
            $datetimeformat = 'y.m.d h:s';
            $datetimeformat1 = 'Y.m.d H:i';
        }
        ?>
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
        {{ Form::hidden('id',$dateformat1)}}    
        {{ Form::hidden('id1',$datetimeformat1)}}    
        <!-- newspaper date -->
        <div class="form-group">
            <label for="exampleInputEmail1">Newspaper date</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input type="text" class="form-control pull-right" id="NewspaperDate" name="NewspaperDate" required>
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
                <input type="text" class="form-control pull-right" id="PublishDate" name="PublishDate"  required/>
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
<!-- script -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#NewspaperDate").inputmask("{{$dateformat}}", {"placeholder": "*"});
    });

    $(document).ready(function() {
        $("#PublishDate").inputmask("{{$datetimeformat}}", {"placeholder": "*"});
    });
// $(function() {   
//     // $('#NewspaperDate').daterangepicker();
//     $("#NewspaperDate").inputmask("{{$dateformat}}", {"placeholder": "{{$dateformat}}"});
//     $("#PublishDate").inputmask("{{$datetimeformat}}", {"placeholder": "{{$datetimeformat}}"});
//     //Money Euro
//     $("[data-mask]").inputmask();
//     $('#PublishDate').datetimepicker({
//       language: 'pt-BR'
//     });
//    // $('#PublishDate').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'DD/MM/YYYY h:mm A'});
// });
</script>  
<!-- /script -->

@stop
<!-- /.footer  include -->
@stop
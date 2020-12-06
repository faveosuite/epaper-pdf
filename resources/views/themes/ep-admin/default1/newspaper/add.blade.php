@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
@stop
<!-- header -->
@section('PageHeader')
<h1>
   {{ trans('sentence.newspaper') }}
</h1>
@stop
<!-- /.header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}">{{ trans('sentence.newspaper') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.add') }}</li>
</ol>
@stop
<!--/ breadcrumbs -->
<!-- content -->
@section('content')
<!-- card -->
<div class="card card-primary">
    <!-- card-header -->
    <div class="card-header">
        <h3 class="card-title">{{ trans('sentence.add_newspaper') }}</h3>
    </div><!-- /.card-header -->
    <!-- card-body -->
    <div class="card-body">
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
            <label for="exampleInputEmail1">{{ trans('sentence.newspaper_date') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <i class="fa fa-calendar input-group-text"></i>
                </div>
                <input type="date" class="form-control pull-right" id="NewspaperDate" name="NewspaperDate" required>
            </div><!-- /.input group -->
            @if($errors->has('NewspaperDate'))
            <div class="text-red"> {{$errors->first('NewspaperDate')}}</div>
            @endif
        </div>
        <!-- number of pages -->
        <div class="form-group">
            <label for="exampleInputPassword1">{{ trans('sentence.no_of_pages') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <i class="nav-icon fa fa-newspaper-o input-group-text"></i>
                </div>
                <input type="number" class="form-control pull-right" id="NoOfPages" name="NoOfPages" min="1" required/>
            </div><!-- /.input group -->
            @if($errors->has('NoOfPages'))
            <div class="text-red"> {{$errors->first('NoOfPages')}}</div>
            @endif
        </div>
        <!-- publishing date and time -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.publish_date') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <i class="nav-icon fa fa-clock-o input-group-text"></i>
                </div>
                <input type="date" class="form-control pull-right" id="PublishDate" name="PublishDate"  required/>
            </div><!-- /.input group -->
            @if($errors->has('PublishDate'))
            <div class="text-red">{{$errors->first('PublishDate')}}</div>
            @endif
        </div>
        <!-- status -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.status') }}</label>
            <select class="form-control" id="Status" name="Status">
                <option value="1">{{ trans('sentence.active') }}</option>
                <option value="0">{{ trans('sentence.inactive') }}</option>
            </select>
        </div>
    </div><!-- /.box-body -->
    <!-- footer -->
    <div class="card-footer">
        <button type="submit" id="submit_btn" class="btn btn-primary">{{ trans('sentence.submit') }}</button>
    </div>
    <!-- /.footer -->
    {{ Form::close() }}
    <!-- /.form -->
</div><!-- /.box -->
<!-- footer include -->
@section('FooterInclude')


@stop 
<!-- /.footer  include -->
<script type="text/javascript">
$(document).ready(function(){
    $('#PublishDate').on('change', function(event) {
        event.preventDefault();
        var publish_date = $('#PublishDate').val();
        var newspaper_date = $('#NewspaperDate').val();
        if(newspaper_date == ''){
            alert('Please Enter Newspaper Date First');
            $('#PublishDate').val('');
        }
        if (newspaper_date <= publish_date) {
            alert('Newspaper Date Should be Ahead of Publish Date');
            $('#PublishDate').val('');
            $('#NewspaperDate').val('');
        }
    });
        document.querySelector("#NoOfPages").addEventListener("keypress", function (evt) {
            //code to permit only numbers and backspace in input field. 
            /*
                - Keycodes of Java Script
                Backspace = 8
                Numbers from 0 to 9 = 48 to 57
            */
            if (evt.which != 8 && evt.which < 48 || evt.which > 57)
            {
                evt.preventDefault();
            }
        });
        /**
         * Code to restrict value of no pages while adding new newspaper
         * Max page user can add is 50
         */
        $('#NoOfPages').keyup(function(e){
            if (($('#NoOfPages').val()) > 50) {
                $('#NoOfPages').val('');
                alert('You can not add more than 50 pages');
            }
            if ($('#NoOfPages').val() == 0) {
                alert('You can not define zero pages here');
                $('#NoOfPages').val('');
            }
        })
});
</script>
@stop


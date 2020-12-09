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
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.newspaper') }}</li>
    <li class="breadcrumb-item active">{{ trans('sentence.edit') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- card -->
<div class="card card-primary">
    <!-- card-header -->
    <div class="card-header">
        <h3 class="card-title">{{ trans('sentence.edit_newspaper') }}</h3>
    </div><!-- /.card-header -->
    <!-- form start -->
    <!-- <form role="form"> -->
    <!-- form open   -->
    {{ Form::open(['url'=> 'ep-admin/newspaper/edit']) }}
    <!-- body -->
    <div class="card-body">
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
                <div class="input-group-prepend">
                    <i class="fa fa-calendar input-group-text"></i>
                </div>                   
                <input type="date" class="form-control pull-right newspaperDate" id="date" name="date" value="{{$date}}" data-old="{{$date}}" required/>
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
                <div class="input-group-prepend">
                    <i class="fa fa-file-o input-group-text"></i>
                </div>       
                <input type="number" class="form-control pull-right" id="no_of_pages" name="no_of_pages" value="{{$newspaperID->no_of_pages}}" min="1" required/>
            </div><!-- /.input group -->
            <!-- check for error in sessions -->
            @if($errors->has('no_of_pages'))
            <div class="text-red">{{$errors->first('no_of_pages')}}</div>
            @endif
        </div>
        <!-- publish date -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.publish_date') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <i class="fa fa-calendar input-group-text"></i>
                </div>
                <input type="date" class="form-control pull-right publishDate" id="publishing_time" name="publishing_time" value="{{$publish_date}}" data-old="{{$publish_date}}" required/>
            </div><!-- /.input group -->
            <!-- check for error in sessions -->
            @if($errors->has('publishing_time'))
            <div class="text-red">{{$errors->first('publishing_time')}}</div>
            @endif
        </div>
        <!-- checkcard -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.status') }}</label>
            {{ Form::select('status', array('1' => trans('sentence.active'), '0' => trans('sentence.inactive')), $newspaperID->status,array('class' => 'form-control')) }}        
        </div>
    </div><!-- /.card-body -->
    <!-- footer -->
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">{{ trans('sentence.update') }}</button>
    </div>
    {{ Form::close() }}
    <!-- /form -->
</div><!-- /.card -->

@section('FooterInclude')

@stop

<script type="text/javascript">
    $(document).ready(function(){
        $('.publishDate, .newspaperDate').on('change', function(event) {
            event.preventDefault();
            var old_publish_date = $('.publishDate').attr('data-old');
            var old_newspaper_date = $('.newspaperDate').attr('data-old');
            var publish_date = $('.publishDate').val();
            var newspaper_date = $('.newspaperDate').val();
            if(newspaper_date == ''){
                alert('Please Enter Newspaper Date First');
                $('.publishDate').val(old_publish_date);
                $('.newspaperDate').val(old_newspaper_date);
            }
            else if (newspaper_date <= publish_date) {
                alert('Newspaper Date Should be Ahead of Publish Date');
                $('.publishDate').val(old_publish_date);
                $('.newspaperDate').val(old_newspaper_date); 
            }
        });
        document.querySelector("#no_of_pages").addEventListener("keypress", function (evt) {
            //code to permit only numbers and backspace in input field. 
            /*
                - Keycodes of Java Script
                Backspace = 8
                Numbers from 0 to 9 = 48 to 57
            */
            if (evt.which != 8 && evt.which < 47 || evt.which > 57)
            {
                evt.preventDefault();
            }
        });
        /**
         * Code to restrict value of no pages while adding new newspaper
         * Max page user can add is 50
         */
        $('#no_of_pages').keyup(function(e){
            if (($('#no_of_pages').val()) > 50) {
                $('#no_of_pages').val('');
                alert('You can not add more than 50 pages');
            }
            if ($('#no_of_pages').val() == 0) {
            alert('You can not define zero pages here');
            $('#NoOfPages').val('');
            }
        });          
        });
    </script>

@stop
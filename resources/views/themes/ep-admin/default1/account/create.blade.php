@extends('themes.ep-admin.default1.layouts.admin')

<!--header -->
@section('PageHeader')
<h1> {{ trans('sentence.admin') }}</h1>
@stop
<!--/header -->

<!--breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href= "{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="active">{{ trans('sentence.create_admin') }}</li>
</ol>
@stop
<!--/breadcrumbs -->

<!--body -->
@section('content')

<!-- box box-primary -->
<div class="box box-primary">



    <!-- form -->
    <form action="{{ url('ep-admin/admin/create') }}" method="post">

        <!-- box-body -->
        <div class="box-body">
            <h3 class="box-title">{{ trans('sentence.create_admin') }}</h3><br>
            <!-- if there are any errors in page post -->
            <!-- success -->
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b> Success.
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                {{Session::get('success')}}
            </div>
            @endif
            <!-- /success -->
            <!-- fails -->
            @if(Session::has('fails'))
            <div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b> Failed.
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <p>{{Session::get('fails')}}</p>				
            </div>
            @endif
            <!-- /fails -->

               <!-- first_name -->
            <div class="form-group">
                <input type="text" name="first_name" class="form-control" placeholder="{{ trans('sentence.first_name') }}">
                @if($errors->has('first_name'))
                <div class="text-red">{{$errors->first('first_name')}}</div>
                @endif
            </div>

               <!-- last_name -->
            <div class="form-group">
                <input type="text" name="last_name" class="form-control" placeholder="{{ trans('sentence.last_name') }}">
                @if($errors->has('last_name'))
                <div class="text-red">{{$errors->first('last_name')}}</div>
                @endif
            </div>

            <!-- email -->
            <div class="form-group">                
                <input type="text" name="email" class="form-control" placeholder="{{ trans('sentence.email_id') }}">
                @if($errors->has('email'))
                <div class="text-red">{{$errors->first('email')}}</div>
                @endif

            </div>
            <!-- /username -->

            <!-- password -->
            <div class="form-group">
                <input type="password" name="password" class="form-control" placeholder="{{ trans('sentence.password') }}">
                @if($errors->has('password'))
                <div class="text-red">{{$errors->first('password')}}</div>
                @endif

            </div>
            <!-- /password -->

            <!-- password again -->
            <div class="form-group">
                <input type="password" name="password_again" class="form-control" placeholder="{{ trans('sentence.repeat_password') }}">
                @if($errors->has('password_again'))
                <div class="text-red">{{$errors->first('password_again')}}</div>
                @endif

            </div>
            <!-- /password again -->

            <!-- authority -->
            <div class="form-group">
                <select name="authority" id="authority" class="form-control">
                    <option value="admin">{{ trans('sentence.admin') }}</option>
                </select>
            </div>
            <?php
             $timezones = timezoneFormat();
            ?>
            <!-- /timezone -->
            <div class="form-group">
                 {!!Form::select('agent_tzone',['Choose'=>$timezones],null,['class'=>'form-control selectpicker','data-live-search'=>'true','data-live-search-placeholder'=>'Search','data-dropup-auto'=>'false','data-size'=>'5','id'=>'tz', 'onchange'=>'changePreview();']) !!}
            </div>
        </div>
        <!-- /body -->
        <!-- footer -->
        <div class="box-footer">
            <button type="submit" class="btn-primary btn">{{ trans('sentence.create_account') }}</button>
        </div>

        <!-- /footer -->


        {{Form::token()}}

    </form> 
    <!-- /form -->
</div>
<!-- /box box-primary -->


@stop
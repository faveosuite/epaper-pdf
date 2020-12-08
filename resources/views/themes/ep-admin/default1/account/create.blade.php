@extends('themes.ep-admin.default1.layouts.admin')

<!--header -->
@section('PageHeader')
<h1> {{ trans('sentence.admin') }}</h1>
@stop
<!--/header -->

<!--breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href= "{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.create_admin') }}</li>
</ol>
@stop
<!--/breadcrumbs -->

<!--body -->
@section('content')

<!-- card card-primary -->
<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">{{ trans('sentence.create_admin') }}</h3><br>
    </div>

    <!-- form -->
    <form action="{{ url('ep-admin/admin/create') }}" method="post"> 
 
        <!-- card-body -->
        <div class="card-body">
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
                <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control" placeholder="{{ trans('sentence.first_name') }}">
                @if($errors->has('first_name'))
                <div class="text-red">{{$errors->first('first_name')}}</div>
                @endif
            </div>

               <!-- last_name -->
            <div class="form-group">
                <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control" placeholder="{{ trans('sentence.last_name') }}">
                @if($errors->has('last_name'))
                <div class="text-red">{{$errors->first('last_name')}}</div>
                @endif
            </div>

            <!-- email -->
            <div class="form-group">                
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="{{ trans('sentence.email_id') }}">
                @if($errors->has('email'))
                <div class="text-red">{{$errors->first('email')}}</div>
                @endif

            </div>
            <!-- /username -->

            <!-- password -->
            <div class="form-group">
                <input type="password" name="password" value="{{ old('password') }}" class="form-control" placeholder="{{ trans('sentence.password') }}">
                @if($errors->has('password'))
                <div class="text-red">{{$errors->first('password')}}</div>
                @endif

            </div>
            <!-- /password -->

            <!-- password again -->
            <div class="form-group">
                <input type="password" name="password_again" value="{{ old('password_again') }}" class="form-control" placeholder="{{ trans('sentence.repeat_password') }}">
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
                 {!!Form::select('agent_tzone',['Choose'=>$timezones],null,['class'=>'form-control','data-live-search'=>'true','data-live-search-placeholder'=>'Search','data-dropup-auto'=>'false','data-size'=>'5','id'=>'tz', 'onchange'=>'changePreview();']) !!}
            </div>
        </div>
        <!-- /body -->
        <!-- footer -->
        <div class="card-footer">
            <button type="submit" class="btn-primary btn">{{ trans('sentence.create_account') }}</button>
        </div>

        <!-- /footer -->


        {{Form::token()}}

    </form> 
    <!-- /form -->
</div>
<!-- /card card-primary -->


@stop
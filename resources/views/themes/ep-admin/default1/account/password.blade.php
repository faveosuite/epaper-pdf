@extends('themes.ep-admin.default1.layouts.admin')
<!-- section header -->
@section('PageHeader')
<h1>{{ trans('sentence.user') }}</h1>
@stop
<!-- /section header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.change_password') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- section content -->
@section('content')
<!-- card primary -->
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ trans('sentence.change_password') }}</h3><br> 
    </div>
    <!-- form -->
    <form action="{{URL::route('account-change-password-post')}}" method="post">
        <!-- header -->
        
        <!-- /header -->
        <!-- body -->
        <div class="card-body">     
            <!-- if sesssion haas messages -->
            <!-- success message -->
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b> Success.
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                {{Session::get('success')}}
            </div>
            @endif

            <!-- failure message -->
            @if(Session::has('fails'))
            <div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b> Failed.
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <p>{{Session::get('fails')}}</p>				
            </div>
            @endif


            <div class="white">
                <!-- old password -->
                <div class="form-group">
                    <input type="password" name="old_password" class="form-control" placeholder="{{ trans('sentence.old_password') }}">
                    @if($errors->has('old_password'))
                    <div class="text-red">{{$errors->first('old_password')}}</div>
                    @endif
                </div>
                <!-- neww password -->
                <div class="form-group">
                    <input  type="password" name="password" class="form-control" placeholder="{{ trans('sentence.new_password') }}">
                    @if($errors->has('password'))
                    <div class="text-red">{{$errors->first('password')}}</div>
                    @endif
                </div>
                <!-- confirm password -->
                <div class="form-group">
                    <input  type="password" name="confirm_password" class="form-control" placeholder="{{ trans('sentence.confirm_password') }}"> 
                    @if($errors->has('confirm_password'))
                    <div class="text-red">{{$errors->first('confirm_password')}}</div>
                    @endif
                </div>
            </div>
        </div>
        <!-- /body -->
        <!-- footeer -->
        <div class="card-footer">
            <button type="submit" class="btn-primary btn">{{ trans('sentence.change_password') }}</button>	
            {{Form::token()}}            
        </div>
        <!-- /fooetr -->
    </form>
</div>
<!-- /card-primary -->
@stop
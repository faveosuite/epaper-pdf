@extends('themes.ep-admin.default1.layouts.admin')
<!-- section header -->
@section('PageHeader')
<h1>User</h1>
@stop
<!-- /section header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Change Password</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- section content -->
@section('content')
<!-- box primary -->
<div class="box box-primary">
    <!-- form -->
    <form action="{{URL::route('account-change-password-post')}}" method="post">
        <!-- header -->
        <div class="box-header"><h1 class="box-title">Change Password</h1></div>   
        <!-- /header -->
        <!-- body -->
        <div class="box-body">     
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
                    <input type="password" name="old_password" class="form-control" placeholder="Old Password">
                    @if($errors->has('old_password'))
                    <div class="text-red">{{$errors->first('old_password')}}</div>
                    @endif
                </div>
                <!-- neww password -->
                <div class="form-group">
                    <input  type="password" name="password" class="form-control" placeholder="New Password">
                    @if($errors->has('password'))
                    <div class="text-red">{{$errors->first('password')}}</div>
                    @endif
                </div>
                <!-- confirm password -->
                <div class="form-group">
                    <input  type="password" name="confirm_password" class="form-control" placeholder="Confirm Password"> 
                    @if($errors->has('confirm_password'))
                    <div class="text-red">{{$errors->first('confirm_password')}}</div>
                    @endif
                </div>
            </div>
        </div>
        <!-- /body -->
        <!-- footeer -->
        <div class="box-footer">
            <button type="submit" class="btn-primary btn">Change Password</button>	
            {{Form::token()}}            
        </div>
        <!-- /fooetr -->
    </form>
</div>
<!-- /box-primary -->
@stop
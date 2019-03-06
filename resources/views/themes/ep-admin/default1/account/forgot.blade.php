@extends('themes.ep-admin.default1.layouts.user')
<!-- section content -->
@section('content')
<!-- form box -->
<div class="form-box" id="login-box">
    <!-- header -->
    <div class="header">Forgot Password?</div>
    <!-- /header -->
    <!-- form -->
    <form action="{{URL::route('account-forgot-password-post')}}" method="post"> 
        <!-- body -->
        <div class="body bg-gray"><br>
            <!-- if session has messages -->
            <!-- success message -->
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissable">
                <!-- <i class="fa fa-ban"></i> -->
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

            <!-- email -->
            <div class="form-group">
                <input type="text" name="email" class="form-control" placeholder="Email ID"{{ (Input::old('email')) ? ' value="' . e(Input::old('email')) . '"' : '' }}>
                @if($errors->has('email'))
                {{$errors->first('email')}}
                @endif
            </div>

        </div>
        <!-- /body -->

        <!-- footer -->
        <div class="footer">                                                               
            <button type="submit" class="btn bg-olive btn-block">Recover Password</button>                        
            <a href="{{URL::route('account-sign-In')}}" class="text-center">Sign in</a>
        </div>
        <!-- /footer -->
        {{Form::token()}}
    </form>
    <!-- /form -->
</div>
<!-- /form-box -->
<script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js" type="text/javascript"></script>
@stop
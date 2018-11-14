@extends('themes.ep-admin.default1.layouts.user')
@section('content')
<!-- form-box -->
<div class="form-box" id="login-box">
    <!-- header -->
    <div class="header">Sign In</div>
    <!-- form -->
    <form action="{{URL::route('account-sign-In-post')}}" method="post">
        <!-- body -->
        <div class="body bg-gray"><br>
            <!-- if any error message -->
            <!-- if message has success -->
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissable">
                <i class="fa fa-ban"></i>
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                {{Session::get('success')}}
            </div>
            @endif

            <!-- if  message has failure -->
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
                <input type="text" name="email" class="form-control" placeholder="Email ID"{{(Input::old('email')) ? ' value="' . e(Input::old('email')) . '"' : ''}}>
                @if($errors->has('email'))
                {{$errors->first('email')}}
                @endif
            </div>
            <!-- password -->
            <div  class="form-group">
                <input type="Password" name="password" class="form-control" placeholder="Password">
                @if($errors->has('password'))
                {{$errors->first('password')}}
                @endif
            </div>
            <!-- remember me -->
            <div class="form-group">
                <input type="checkbox" name="remember" id="remember" class="icheckbox"> Remember me
            </div>  
        </div>
        <div class="footer">
            <!-- submit -->
            <input type="submit" class="btn bg-olive btn-block" value="Sign me In">
            {{Form::token()}}
            <a href="{{URL::route('account-forgot-password')}}">I forgot my password</a><br><p></p>
        </div>
    </form>
    <!-- /form -->

    <!-- forgot password -->
    
</div>
<!--/form-box  -->
@stop
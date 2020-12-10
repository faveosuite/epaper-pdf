@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
   {{ trans('sentence.settings') }}
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.settings') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
@section('content')
<!-- form start -->
<!-- <form role="form"> -->
{{ Form::open(['url'=> 'ep-admin/settings/general','POST','files'=>true]) }}

<?php

foreach ($options as $op) {

    // dateformat
    if ($op->option_name == "date_time_format") {
        $dateformat = $op->option_value;
    }
    // datetimeformat
    if ($op->option_name == "date_time_format") {
        $datetimeformat = $op->option_value;
    }
    // sitename
    if ($op->option_name == "sitename") {
        $sitename = $op->option_value;
    }
    // sitedescription
    if ($op->option_name == "sitedescription") {
        $sitedescription = $op->option_value;
    }
    // admin email
    if ($op->option_name == "admin_email") {
        $adminemail = $op->option_value;
    }
    // timezone
    if ($op->option_name == "timezone_string") {
        $timezoneId = $op->option_value;
        $timezonLoc = \App\Models\Timezone::where('id',$timezoneId)->first();
        $location = $timezonLoc->location;
    }
    // footer
    if ($op->option_name == "footer") {
        $footer = $op->option_value;
    }
    //  use logo
    if($op->option_name == "uselogo")
    {
        $uselogo = $op->option_value;
    }
    // Email Username
    if ($op->option_name == "mail_username") {
        $mail_username = $op->option_value;
    }
    // Email Password
    if ($op->option_name == "mail_password") {
        $mail_password = $op->option_value;
    }
    // Email Port
    if ($op->option_name == "mail_port") {
        $mail_port = $op->option_value;
    }
    // Email Host
    if ($op->option_name == "mail_host") {
        $mail_host = $op->option_value;
    }
    // Email Encryption
    if ($op->option_name == "mail_encryption") {
        $mail_encryption = $op->option_value;
    }
    
    if($op->option_name == "from_mail"){
        $from_mail = $op->option_value;
    }
    if($op->option_name == "from_mail_name"){
        $from_mail_name = $op->option_value;
    }
}
?>
<!-- if session as errors -->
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
    {{Session::get('fails')}}
</div>
@endif

<div class="usser-body">
    <!-- box-header -->
    <div class="box-header">
        <div class="pull-right">
            {{-- <button type="submit" class="btn btn-primary" style="margin-bottom: -19px;">{{ trans('sentence.save_changes') }}</button> --}}
            &nbsp;&nbsp;  &nbsp;&nbsp;  &nbsp;&nbsp;  </div>
    </div><!-- /.box-header -->

    <!-- setting page navigation tabs -->
    <div class="nav-tabs-customcard card-primary card-outline card-outline-tabs border-top-0 bg-white">
        <div class="card-header border-bottom-0">
            <!-- tab -->
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" href="#General"  data-toggle="tab">{{ trans('sentence.general') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#SMTP" data-toggle="tab" >{{ trans('sentence.SMTP_settings') }}</a>
                </li>

            </ul>
        </div>
        <div classs="card-body">
            <!-- tab content -->
            <div class="tab-content p-3">


                <!-- active tab 1 -->
                <div class="tab-pane active" id="General">
                    <!-- row -->
                    <div class="row">  
                        <!-- col-md-6 -->
                        <div class="col-md-6">

                            <!-- site title -->
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ trans('sentence.site_title') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-pencil input-group-text"></i>
                                    </div>
                                    <input type="text" class="form-control pull-right" name="sitename" id="sitename" value="{{$sitename}}" required maxlength="20"/>
                                </div><!-- /.input group -->
                                @if($errors->has('sitename'))
                                <div class="text-red">{{$errors->first('sitename')}}</div>
                                @endif
                            </div>
                        </div>
                        <!-- col-md-6 -->
                        <div class="col-md-6">

                            <!-- tagline -->
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ trans('sentence.tagline') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-pencil input-group-text"></i>
                                    </div>
                                    <input type="text" class="form-control pull-right" name="sitedescription" id="sitedescription" value="{{$sitedescription}}" required />
                                </div><!-- /.input group -->
                                @if($errors->has('sitedescription'))
                                <div class="text-red"> {{$errors->first('sitedescription')}}</div>
                                @endif
                            </div>
                        </div>
                        <!-- col-md-6 -->
                        <div class="col-md-6">
                            <!-- email -->
                            <div class="form-group">
                                <label for="exampleInputPassword1">{{ trans('sentence.email') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-envelope input-group-text"></i>
                                    </div>
                                    <input type="email" class="form-control pull-right" name="admin_email" id="adminemail" value="{{$adminemail}}" required />
                                </div><!-- /.input group -->
                                @if($errors->has('adminemail'))
                                <div class="text-red">    {{$errors->first('adminemail')}}</div>
                                @endif
                            </div>
                        </div>

                        <!-- col-md-6 -->
                        <div class="col-md-6">

                            <!-- site title -->
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ trans('sentence.footer_title') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-pencil input-group-text"></i>
                                    </div>
                                    <input type="text" class="form-control pull-right" name="footer" id="footer" value="{{$footer}}" required />
                                </div><!-- /.input group -->
                                @if($errors->has('footer'))
                                <div class="text-red">{{$errors->first('footer')}}</div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- col-md-6 -->
                        {{-- <div class="col-md-6">
                            <!-- datetime format -->
                            <div class="form-group">
                                <label>{{ trans('sentence.date_time_format') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-clock-o input-group-text"></i>
                                    </div>
                                    <select name="date_time_format" id="format" class="form-control" onchange="changePreview();">
                                        <option value="d/m/Y H:i" <?php if($date_time_format == 'd/m/Y H:i'){ echo'selected'; }  ?> 
                                        >d/m/Y H:i</option>
                                        <option value="m/d/Y H:i" <?php if($date_time_format == 'm/d/Y H:i'){ echo'selected'; }  ?>   >m/d/Y H:i</option>
                                        <option value="Y/m/d H:i" <?php if($date_time_format == 'Y/m/d H:i'){ echo 'selected';}  ?>   >Y/m/d H:i</option>
                                    </select> 
                                </div>
                            </div>
                        </div> --}}
                        <input type="hidden" name="date_time_format" id="format" value="d/m/Y H:i" class="" style="color:blue"> 
                        <!-- col-md-6 -->
                        <div class="col-md-6">
                            <!-- timezone -->
                            <div class="form-group">
                                <label>{{ trans('sentence.timezone') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-clock-o input-group-text"></i>
                                    </div>
                                    {!!Form::select('timezone_string',['Choose'=>$timezones],$selectedTimezone,['class'=>'form-control','data-live-search'=>'true','data-live-search-placeholder'=>'Search','data-dropup-auto'=>'false','data-size'=>'5','id'=>'tz', 'onchange'=>'changePreview();']) !!}
                                </div>
                            </div>
                        </div>
                    
                    
                        <!-- /.col-md-6 -->

                        <!-- col-md-6 -->
                        {{-- <div class="col-md-6">
                            <!-- datetime format -->
                            <div class="form-group">
                                <label>{{ trans('sentence.preview') }}</label><br>
                                <span class="btn btn-default" style="pointer-events: none;" id="dateformat"></span>
                            </div>
                        </div>  --}}
                        <!-- col-md-6 -->
                        <div class="col-md-6">
                        <!-- logo upload -->
                            <div  class="form-group">
                                <label>{{ trans('sentence.logo') }}</label><br>
                                <div class="form-group" style="color:blue">
                                    <input type="file" name="file" class="" onchange="ValidateSize(this)" style="color:blue"> 
                                </div>                        
                                <!-- if uploading errors -->
                                @if($errors->has('file'))
                                    <div class="text-red"> 
                                        {{$errors->first('file')}}
                                    </div>
                                @endif 

                                <div class="form-group">
                                    
                                    @if($logo)
                                    <span class="mailbox-attachment-icon">
                                    <img style="max-width:300px;height:133px;object-fit:contain;" src='{{ URL("ep-content/themes/ep-admin/default1/images/".$logo) }}' >
                                    </span>
                                    
                                    <a href="{{ url('delete/logo/'.$logo) }}" class="btn btn-default btn" style="margin:-60px auto 0 auto;"><i class="fa fa-times-circle"></i></a>
                                    @endif
                                
                                </div>

                            </div>
                        </div> 
                        <div class="col-md-12">
                            <br>
                            <button type="submit" class="btn btn-primary pull-right">{{ trans('sentence.save_changes') }}</button>
                        </div>
                    </div>
                </div>
                <!--</div> /.box-body -->
                <!-- active tab 1 -->
                <div class="tab-pane " id="SMTP">
                    <!-- row -->
                    <div class="row">  
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ trans('sentence.port') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-plug input-group-text"></i>
                                    </div>
                                    <?php
                                    // $port = Config::get('mail.port');
                                    ?>

                                    <input type="text" name="port" value="{{$mail_port}}" class="form-control">
                                </div>
                                @if($errors->has('port'))
                                <div class="text-red"> 
                                    {{$errors->first('port')}}
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ trans('sentence.host') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-server input-group-text"></i>
                                    </div>
                                    <?php
                                    // $port = Config::get('mail.host');
                                    ?>

                                    <input type="text" name="host" value="{{$mail_host}}" class="form-control">
                                </div>
                                @if($errors->has('host'))
                                <div class="text-red"> 
                                    {{$errors->first('host')}}
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ trans('sentence.encryption') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-lock input-group-text"></i>
                                    </div>
                                    <?php
                                    // $port = Config::get('mail.encryption');
                                    ?>
                                    <select name="encryption" class="form-control">
                                        <option <?php if ($mail_encryption == 'ssl') {
                                        echo 'selected="selected"';
                                    } ?> value="ssl">SSL</option>
                                        <option <?php if ($mail_encryption == 'tls') {
                                        echo 'selected="selected"';
                                    } ?>  value="tls">TLS</option>
                                        <option <?php if ($mail_encryption == '') {
                                        echo 'selected="selected"';
                                    } ?>  value="">None</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ trans('sentence.mail_from') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-pencil input-group-text"></i>
                                    </div>
                                    <input type="text" name="from_mail" value="{{$from_mail}}" class="form-control">
                                </div>
                                @if($errors->has('from_mail'))
                                <div class="text-red"> 
                                    {{$errors->first('from_mail')}}
                                </div>
                                @endif
                            </div>
                        </div> --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ trans('sentence.mail_from_name') }} ({{ trans('sentence.mail_subject') }})</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-pencil input-group-text"></i>
                                    </div>
                                    <input type="text" name="from_mail_name" value="{{$from_mail_name}}" class="form-control">
                                </div>
                                @if($errors->has('from_mail_name'))
                                <div class="text-red"> 
                                    {{$errors->first('from_mail_name')}}
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ trans('sentence.email2') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-envelope input-group-text"></i>
                                    </div>                                    
                                        <?php
                                        // $port = Config::get('mail.username');
                                        ?>

                                    <input type="text" name="username" value="{{$mail_username}}" class="form-control">
                                </div>
                                @if($errors->has('username'))
                                <div class="text-red"> 
                                    {{$errors->first('username')}}
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ trans('sentence.password') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <i class="fa fa-key input-group-text"></i>
                                    </div>                        
                                        <?php
                                        // $port = Config::get('mail.password');
                                        ?>

                                    <input type="password" name="password" class="form-control">
                                </div>
                                @if($errors->has('password'))
                                <div class="text-red"> 
                                    {{$errors->first('password')}}
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12">
                            <br>
                            <button type="submit" class="btn btn-primary pull-right">{{ trans('sentence.save_changes') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.box -->
</div>  

<script type="text/javascript">
// changePreview();
//     function changePreview(){

//              var format = $('#format').val();
//              var timezone = $('#tz option:selected').text();
//              var tz = timezone.substr(11);

//              $.ajax({
//                    url: "{{ url('date/get') }}",
//                    dataType:"html",
//                    data : "format="+format+"&tz="+tz,

//                    success:function(date){
//                        console.log('here');
//                         $("#dateformat").html(date);
//                     }
//              });
//     }

</script>
<script type="text/javascript">

    function ValidateSize(file) {
        var FileSize = file.files[0].size / 1024 / 1024; // in MB
        if (FileSize > 2) {
            alert('File size exceeds 2 MB');
            location.reload();
        } 
    }

</script>

{{ Form::close() }}
<!-- /form -->
@stop
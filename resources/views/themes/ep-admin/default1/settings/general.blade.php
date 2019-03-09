@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
    Setting
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Setting</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- conntent -->
@section('content')
<!-- form start -->
<!-- <form role="form"> -->
{{ Form::open(['url'=> 'ep-admin/settings/general','POST','files'=>true]) }}

<?php
foreach ($options as $op) {

    // dateformat
    if ($op->option_name == "date_format") {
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
        $timezonestring = $op->option_value;
    }
    // week start
    if ($op->option_name == "start_of_week") {
        $startofweek = $op->option_value;
    }
    // footer
    if ($op->option_name == "footer") {
        $footer = $op->option_value;
    }
    //  use logo
    if($op->option_name=="uselogo")
    {
        $uselogo=$op->option_value;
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
            <button type="submit" class="btn btn-primary">Save Changes</button>
            &nbsp;&nbsp;  &nbsp;&nbsp;  &nbsp;&nbsp;  </div>
    </div><!-- /.box-header -->

    <!-- setting page navigation tabs -->
    <div class="nav-tabs-custom">
        <!-- tab -->
        <ul class="nav nav-tabs">
            <li class="active">
                <a href="#General"  data-toggle="tab">General</a>
            </li>
            <li>
                <a href="#SMTP" data-toggle="tab" >SMTP Settings</a>
            </li>

        </ul>

        <!-- tab content -->
        <div class="tab-content">


            <!-- active tab 1 -->
            <div class="tab-pane active" id="General">
                <!-- row -->
                <div class="row">  
                    <!-- col-md-6 -->
                    <div class="col-md-6">

                        <!-- site title -->
                        <div class="form-group">
                            <label for="exampleInputEmail1">Site Title</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" class="form-control pull-right" name="sitename" id="sitename" value="{{$sitename}}"/>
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
                            <label for="exampleInputEmail1">Tagline</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" class="form-control pull-right" name="sitedescription" id="sitedescription" value="{{$sitedescription}}" />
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
                            <label for="exampleInputPassword1">Email</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <input type="text" class="form-control pull-right" name="adminemail" id="adminemail" value="{{$adminemail}}"/>
                            </div><!-- /.input group -->
                            @if($errors->has('adminemail'))
                            <div class="text-red">    {{$errors->first('adminemail')}}</div>
                            @endif
                        </div>
                    </div>
                    <!-- col-md-6 -->
                    <div class="col-md-6">
                        <!-- timezone -->
                        <div class="form-group">
                            <label>Timezone</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa  fa-repeat"></i>
                                </div>
                                <select class="form-control" name="timezonestring"  id="timezonestring" >
                                    <option value="{{$timezonestring}}">{{$timezonestring}}</option>
                                    <?php 
                                        $zones = \App\models\Zone::orderBy('zone_name', 'ASC')->get();
                                    ?>

                                    @foreach($zones as $zone)
                                    <option value="{{$zone->zone_name}}"<?php
                                    if ($timezonestring == '{{$zone->zone_name}}') {
                                        echo ' selected="selected"';
                                    }
                                    ?> >{{$zone->zone_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                    <!-- col-md-6 -->
                    <div class="col-md-6">
                        <!-- dateformat -->
                        <div class="form-group">
                            <label>Date Format</label>
                            <div class="radio">
                                <label class="">
                                    <input type="radio"  <?php
                                    if ($dateformat == 'd/m/Y') {
                                        echo ' checked="checked"';
                                    }
                                    ?> value="d/m/Y" name="dateformat" id="dateformat" style="position: absolute; opacity: 0;">
                                    DD/MM/YYYY
                                </label>
                            </div>
                            <div class="radio">
                                <label class="">
                                    <input type="radio"  <?php
                                    if ($dateformat == 'm/d/Y') {
                                        echo ' checked="checked"';
                                    }
                                    ?> value="m/d/Y" name="dateformat" id="dateformat" style="position: absolute; opacity: 0;">
                                    MM/DD/YYYY                      
                                </label>
                            </div>
                            <div class="radio">
                                <label class="">
                                    <input type="radio"  <?php
                                    if ($dateformat == 'Y/m/d') {
                                        echo ' checked="checked"';
                                    }
                                    ?> value="Y/m/d" name="dateformat" id="dateformat" style="position: absolute; opacity: 0;">
                                    YYYY/MM/DD                    
                                </label>
                            </div>
                            <!--   <div class="radio">
                                                  <label class="">
                                                      <input type="radio"  <?php
                            if ($dateformat == 'd.m.Y') {
                                echo ' checked="checked"';
                            }
                            ?> value="d.m.Y" name="dateformat" id="dateformat" style="position: absolute; opacity: 0;">
                                                      DD.MM.YYYY               
                                                  </label>
                              </div>
                              <div class="radio">
                                                  <label class="">
                                                      <input type="radio"  <?php
                            if ($dateformat == 'm.d.Y') {
                                echo ' checked="checked"';
                            }
                            ?> value="m.d.Y" name="dateformat" id="dateformat" style="position: absolute; opacity: 0;">
                                                      MM.DD.YYYY              
                                                  </label>
                              </div>
                              <div class="radio">
                                                  <label class="">
                                                      <input type="radio"  <?php
                            if ($dateformat == 'Y.m.d') {
                                echo ' checked="checked"';
                            }
                            ?> value="Y.m.d" name="dateformat" id="dateformat" style="position: absolute; opacity: 0;">
                                                      YYYY.MM.DD               
                                                  </label>
                              </div> -->
                        </div>
                    </div>
                    <!-- col-md-6 -->
                    <div class="col-md-6">
                        <!-- datetime format -->
                        <div class="form-group">
                            <label>Date Time Format</label>
                            <div class="radio">
                                <label class="">
                                    <input type="radio"  <?php
                                    if ($datetimeformat == 'd/m/Y H:i') {
                                        echo ' checked="checked"';
                                    }
                                    ?> value="d/m/Y H:i"  name="datetimeformat" id="datetimeformat" style="position: absolute; opacity: 0;">
                                    DD/MM/YYYY &nbsp;  H:I 
                                </label>
                            </div>
                            <div class="radio">
                                <label class="">
                                    <input type="radio"  <?php
                                    if ($datetimeformat == 'm/d/Y H:i') {
                                        echo ' checked="checked"';
                                    }
                                    ?> value="m/d/Y H:i" name="datetimeformat" id="datetimeformat" style="position: absolute; opacity: 0;">
                                    MM/DD/YYYY &nbsp;  H:I
                                </label>
                            </div>
                            <div class="radio">
                                <label class="">
                                    <input type="radio"  <?php
                                    if ($datetimeformat == 'Y/m/d H:i') {
                                        echo ' checked="checked"';
                                    }
                                    ?> value="Y/m/d H:i" name="datetimeformat" id="datetimeformat" style="position: absolute; opacity: 0;">
                                    YYYY/MM/DD &nbsp;  H:I
                                </label>
                            </div>
                            <!-- <div class="radio">
                                                <label class="">
                                                    <input type="radio"  <?php
                            if ($datetimeformat == 'd.m.Y H:i') {
                                echo ' checked="checked"';
                            }
                            ?> value="d.m.Y H:i" name="datetimeformat" id="datetimeformat" style="position: absolute; opacity: 0;">
                                                        DD.MM.YYYY &nbsp;  H:I
                                                </label>
                            </div>
                            <div class="radio">
                                                <label class="">
                                                    <input type="radio"  <?php
                            if ($datetimeformat == 'm.d.Y H:i') {
                                echo ' checked="checked"';
                            }
                            ?> value="m.d.Y H:i" name="datetimeformat" id="datetimeformat" style="position: absolute; opacity: 0;">
                                                        MM.DD.YYYY &nbsp;  H:I
                                                </label>
                            </div>
                            <div class="radio">
                                                <label class="">
                                                    <input type="radio"  <?php
                            if ($datetimeformat == 'Y.m.d H:i') {
                                echo ' checked="checked"';
                            }
                            ?> value="Y.m.d H:i" name="datetimeformat" id="datetimeformat" style="position: absolute; opacity: 0;">
                                                        YYYY.MM.DD &nbsp;  H:I
                                                </label>
                            </div> -->
                        </div>
                    </div>
                    <!-- col-md-6 -->
                    </div>
                    <!-- /col-md-12 -->
                    <div class="col-md-6">
                        <!-- week starts on -->
                        <div class="form-group">
                            <label>Week Starts On</label>
                            <select class="form-control"  name="startofweek" id="startofweek"  value="{{$startofweek}}" required>
                                <option <?php
                                if ($startofweek == '1') {
                                    echo ' selected="selected"';
                                }
                                ?> value="1">Sunday</option>
                                <option <?php
                                if ($startofweek == '2') {
                                    echo ' selected="selected"';
                                }
                                ?> value="2">Monday</option>
                                <option <?php
                                if ($startofweek == '3') {
                                    echo ' selected="selected"';
                                }
                                ?> value="3">Tuesday</option>
                                <option <?php
                                if ($startofweek == '4') {
                                    echo ' selected="selected"';
                                }
                                ?> value="4">Wednesday</option>
                                <option <?php
                                if ($startofweek == '5') {
                                    echo ' selected="selected"';
                                }
                                ?> value="5">Thursday</option>
                                <option <?php
                                if ($startofweek == '6') {
                                    echo ' selected="selected"';
                                }
                                ?> value="6">Friday</option>
                                <option <?php
                                if ($startofweek == '7') {
                                    echo ' selected="selected"';
                                }
                                ?> value="7">Saturday</option>                
                            </select>
                        </div>
                    </div>
                    <!-- /col-md-6 -->
                    <!-- col-md-6 -->
                    <div class="col-md-6">

                        <!-- site title -->
                        <div class="form-group">
                            <label for="exampleInputEmail1">Footer Title</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" class="form-control pull-right" name="footer" id="footer" value="{{$footer}}"/>
                            </div><!-- /.input group -->
                            @if($errors->has('footer'))
                            <div class="text-red">{{$errors->first('footer')}}</div>
                            @endif
                        </div>
                    </div>
                    <!-- /.col-md-6 -->

                    <!-- col-md-6 -->
                    <div class="col-md-6">
                     <!-- logo upload -->
                        <div  class="form-group">
                            <label>Logo</label><br>
                            <div class="btn btn-default btn-file" style="color:blue">file
                                <input  type ="file" name="file" id="file" style="color:blue" > 
                            </div>                        
                            <!-- if uploading errors -->
                            @if($errors->has('file'))
                                <div class="text-red"> 
                                    {{$errors->first('file')}}
                                </div>
                            @endif                    
                            &nbsp;&nbsp;&nbsp;&nbsp;<label>Use Logo</label>
                            &nbsp;&nbsp;<input class="icheckbox" type="checkbox" <?php if($uselogo=='on') { echo 'checked="checked"'; } ?> name="uselogo">

                        </div>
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
                            <label>{{Lang::get('settings.port')}}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <?php
                                $port = Config::get('mail.port');
                                ?>

                                <input type="text" name="port" value="{{$port}}" class="form-control">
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
                            <label>{{Lang::get('settings.host')}}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <?php
                                $port = Config::get('mail.host');
                                ?>

                                <input type="text" name="host" value="{{$port}}" class="form-control">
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
                            <label>{{Lang::get('settings.encryption')}}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <?php
                                $port = Config::get('mail.encryption');
                                ?>
                                <select name="encryption" class="form-control">
                                    <option <?php if ($port == 'ssl') {
                                    echo 'selected="selected"';
                                } ?> value="ssl">SSL</option>
                                    <option <?php if ($port == 'tls') {
                                    echo 'selected="selected"';
                                } ?>  value="tls">TLS</option>
                                    <option <?php if ($port == '') {
                                    echo 'selected="selected"';
                                } ?>  value="">None</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>{{Lang::get('settings.email2')}}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-envelope"></i>
                                </div>                                    
                                    <?php
                                    $port = Config::get('mail.username');
                                    ?>

                                <input type="text" name="username" value="{{$port}}" class="form-control">
                            </div>
                            @if($errors->has('username'))
                            <div class="text-red"> 
                                {{$errors->first('username')}}
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>{{Lang::get('settings.password')}}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-key"></i>
                                </div>                        
                                    <?php
                                    $port = Config::get('mail.password');
                                    ?>

                                <input type="password" name="password" value="{{$port}}" class="form-control">
                            </div>
                            @if($errors->has('password'))
                            <div class="text-red"> 
                                {{$errors->first('password')}}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.box -->
</div>  
{{ Form::close() }}
<!-- /form -->
@stop
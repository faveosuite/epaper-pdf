@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
    {{ trans('sentence.newspaper_page') }}
   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i>{{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.newspaper_page') }}</li>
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
        <h3 class="card-title">{{ trans('sentence.edit_newspaper_page') }}</h3>
    </div><!-- /.card-header -->
    <!-- if session has errors -->
    <!-- success -->
    @if(Session::has('success'))
    <div class="alert alert-success alert-dismissable">
        <i class="fa fa-ban"></i>
        <b>Alert!</b> Success.
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        {{Session::get('success')}}
    </div>
    @endif
    <!-- failure -->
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
    {{ Form::open(['url'=> 'ep-admin/newspaperpage/edit']) }}
    <!-- card-body -->
    <div class="card-body">
        <!-- newspaperpage id -->
        <div class="form-group">
            <label>{{ trans('sentence.newspaper_page_id') }}</label>
            <input type="text" id="NewspaperpageID" name="NewspaperpageID" placeholder="Enter ..." class="form-control" value="{{$Page->id}}" readonly=""/>
        </div>
        <!-- newspaper id -->
        <div class="form-group">
            <label for="exampleInputPassword1">{{ trans('sentence.newspaper_id') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <i class="fa fa-newspaper-o input-group-text"></i>
                </div>
                <input type="text" class="form-control pull-right" id="newspaperid" name="newspaperid" value="{{$Page->newspaper_id}}" readonly="" />
            </div><!-- /.input group -->            
        </div>
        <!-- oage number -->
        <div class="form-group">
            <label for="exampleInputEmail1">{{ trans('sentence.page_no') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <i class="fa fa-calendar input-group-text"></i>
                </div>
                <input type="text" class="form-control pull-right" id="pageno" name="pageno" value="{{$Page->page_no}}" required/>
            </div><!-- /.input group -->
        </div>
        <!-- filename -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.file_name') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <i class="fa fa-clock-o input-group-text"></i>
                </div>
                <input type="text" class="form-control pull-right" id="filename" name="filename" value="{{$Page->file_name}}" required/>
            </div><!-- /.input group -->
        </div>
        <!-- status -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.status') }}</label>
            {{ Form::select('Status', array('1' => trans('sentence.active'), '0' => trans('sentence.inactive')), $Page->status,array('class' => 'form-control') ) }}
        </div>
    </div><!-- /.card-body -->
    <!-- card-footer -->
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">{{ trans('sentence.update') }}</button>
    </div>
    <!-- /cardfooter -->
    {{ Form::close() }}
    <!-- /formm -->
</div><!-- /.card -->
<script type="text/javascript">
    $(document).ready(function(){
        $('#pageno').keyup(function(e){
            if (e.which != 8 && e.which < 47 || e.which > 57)
            {
                $('#pageno').val('');
            }            
        });
    });
</script>
@stop

<!-- content -->
@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
@stop
<!-- header -->
@section('PageHeader')
<h1>

    400 Bad Request
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li class="active">400 Bad Request</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- form start -->
<!-- <form role="form"> -->
<!-- box-body -->
<div class="box-body">
    <div class="form-group">
        <section class="content">
            <div class="error-page">
                <h1 class="headline text-info"> 400</h1>
                <div class="error-content"><br><br>
                    <h3><i class="fa fa-warning text-orange"> Oops!</i>Bad Request</h3>

                </div><!-- /.error-content -->
            </div><!-- /.error-page -->
        </section><!-- /.content -->
    </div>
</div>
<!-- /box-body -->
@stop



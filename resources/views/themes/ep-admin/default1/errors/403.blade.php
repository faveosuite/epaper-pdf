@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
@stop
<!-- header -->
@section('PageHeader')
<h1>

    403 Forbidden
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li class="active">403 Forbidden</li>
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

        <div>
            <section class="content">
                <div class="error-page">
                    <h1 class="headline text-info"> 403</h1>
                    <div class="error-content"><br>
                        <h3><i class="fa fa-warning text-orange"> Oops!</i>Forbidden</h3>
                        <p>
                            You are Forbidden from this page. You may <a href='../../ep-admin/newspaper/list'>return to dashboard</a> 
                        </p>
                    </div><!-- /.error-content -->
                </div><!-- /.error-page -->
            </section><!-- /.content -->
        </div>
        @stop

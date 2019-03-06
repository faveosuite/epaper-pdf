@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
@stop
<!-- header -->
@section('PageHeader')
<h1>
    500 Error Page
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li class="active">500 Error</li>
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
                    <h2 class="headline text-info"> 500</h2>
                    <div class="error-content"><br>
                        <h3><i class="fa fa-warning text-yellow"> Oops!</i> Something went wrong.</h3>
                        <p>
                            We will work on fixing that right away.Meanwhile you may<br> <a href='../../ep-admin/newspaper/list'>return to dashboard</a> 
                        </p>
                    </div><!-- /.error-content -->
                </div><!-- /.error-page -->
            </section><!-- /.content -->
        </div>
        @stop

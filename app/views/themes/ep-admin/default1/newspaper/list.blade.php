@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
<!-- DATA TABLES -->
<!-- DATA TABLES -->
{{ HTML::style('ep-content/themes/ep-admin/default1/css/datatables/dataTables.bootstrap.css'); }}

<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.1.js"></script>
<script type="text/javascript" src="//cdn.datatables.net/1.10.4/js/jquery.dataTables.min.js"></script>

@stop
<!-- header -->
@section('PageHeader')
<h1>
    Newspaper
   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{Route('home')}}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Newspaper</li>
    <li class="active">List</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- boxx -->
<div class="box">
    <!-- box-header -->
    <div class="box-header">
        <h3 class="box-title">Newspaper List</h3> <a href="add" class="btn btn-primary btn-flat" style="margin-left:8px;margin-top:4px;">Add New</a>
    </div><!-- /.box-header -->

    <!-- if session has error message -->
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

    <?php if (isset($message)) {
        if ($message == "success") {
            ?>
            <div class="alert alert-success alert-dismissable">
                <i class="fa fa-check"></i>
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                <b>Alert!</b> Newspaper Deleted 
            </div>
    <?php } if ($message == "fail") { ?>
            <div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                <b>Alert!</b> Pages exists on this newspaper, Please delete them first                               </div>
        <?php }
    }
    ?>

    <!-- table -->
    <div class="box-body table-responsive">
        <!-- php syntax for calling the datatable method -->
        {{ Datatable::table()
    ->addColumn('ID','Date','No of pages','Action')       // these are the column headings to be shown
     ->setUrl(route('ep-admin.newspaper.listajax'))       // this is the route where data will be retrieved
    ->render() }}

    </div><!-- /.box-body -->
</div><!-- /.box -->
@stop
@section('FooterInclude')
<!-- DATA TABES SCRIPT -->
{{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/jquery.dataTables.js'); }}
{{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/dataTables.bootstrap.js'); }}

@stop
@stop

@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
<!-- DATA TABLES -->
<!-- DATA TABLES -->
{{ Html::style('ep-content/themes/ep-admin/default1/css/datatables/dataTables.bootstrap.css') }}

<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.1.js"></script>
<script type="text/javascript" src="//cdn.datatables.net/1.10.4/js/jquery.dataTables.min.js"></script>
<link href="https://cdn.datatables.net/1.10.12/css/jquery.dataTables.min.css" rel="stylesheet">
@stop

<!-- header -->
@section('PageHeader')
<h1>
    {{ trans('sentence.newspaper') }}
   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{ url('ep-admin/newspaper/list') }}"<i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="active">{{ trans('sentence.newspaper') }}</li>
    <li class="active">{{ trans('sentence.list') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- boxx -->
<div class="box">
    <!-- box-header -->
    <div class="box-header">
        <h3 class="box-title">{{ trans('sentence.newspaper_list') }}</h3> <a href="add" class="btn btn-primary btn-flat" style="margin-left:8px;margin-top:4px;">{{ trans('sentence.add_new') }}</a>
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
        <div class="box-body">
            <table id="index-list" class="table display" cellspacing="0" width="100%" styleClass="borderless">
                   <thead><tr>
                            <th>{{ trans('sentence.id') }}</th>
                            <th>{{ trans('sentence.date') }}</th>
                            <th>{{ trans('sentence.no_of_pages') }}</th>
                            <th>{{ trans('sentence.action') }}</th>
                        </tr>
                    </thead>
            </table>
        </div>
    </div><!-- /.box-body -->
</div><!-- /.box -->

@stop

@section('FooterInclude')
<!-- DATA TABES SCRIPT -->
{{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/jquery.dataTables.js') }}
{{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/dataTables.bootstrap.js') }}

<script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#index-list').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('ep-admin.newspaper.listajax') }}',
        columns: [
            {data: 'id', name: 'id'},
            {data: 'date', name: 'date'},
            {data: 'no_of_pages', name: 'no_of_pages'},
            {data: 'action', name: 'action'},
        ]
    });
});
</script>

@stop





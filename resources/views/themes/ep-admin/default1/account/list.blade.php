@extends('themes.ep-admin.default1.layouts.admin')

<!--header -->
@section('PageHeader')
<h1> {{ trans('sentence.admin_list') }}</h1>
@stop
<!--/header -->

<!--breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href= "{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.lists') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
            <!-- if there are any errors in page post -->
            <!-- success -->
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b> Success.
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                {{Session::get('success')}}
            </div>
            @endif
            <!-- /success -->
            <!-- fails -->
            @if(Session::has('fails'))
            <div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b> Failed.
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <p>{{Session::get('fails')}}</p>				
            </div>
            @endif
<head> 
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script  type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
</head>
<!-- cardx -->
<div class="card">
        <!-- card-header -->
    <div class="card-header">
         <a href="{{ url('ep-admin/account/create') }}" class="btn btn-primary btn-flat" style="margin-left:8px;margin-top:4px;"><i class="fa fa-plus">&nbsp;&nbsp;</i>&nbsp;{{ trans('sentence.add_new') }}</a>
    </div><!-- /.card-header -->


    <!-- table -->
    <div class="card-body table-responsive table-bordered table-striped>
        <!-- php syntax for calling the datatable method -->
        <div class="card-body">
            <table id="index-list" class="table display" cellspacing="0" width="100%" styleClass="borderless">
                   <thead><tr>
                            <th>{{ trans('sentence.name') }}</th>
                            <th>{{ trans('sentence.email') }}</th>
                            <th>{{ trans('sentence.role') }}</th>
                            <th style="min-width:170px;">{{ trans('sentence.actions') }}</th>
                        </tr>
                    </thead>
            </table>
        </div>
    </div><!-- /.card-body -->
</div><!-- /.card -->
<!-- DATA TABES SCRIPT -->
{{-- {{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/jquery.dataTables.js') }} --}}
{{-- {{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/dataTables.bootstrap.js') }} --}}

{{-- <script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script> --}}
<script type="text/javascript">
$(document).ready(function() {
    $('#index-list').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("get.admins") }}',
        columns: [
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'role', name: 'role'},
            {data: 'action', name: 'action'},
        ],
        "columnDefs": [{
            "targets": [3,2],
            "orderable": false
        }]
    });

    $()
});
</script>
@stop



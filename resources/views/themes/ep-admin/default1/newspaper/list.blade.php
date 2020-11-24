@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
<!-- DATA TABLES -->
<!-- DATA TABLES -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script  type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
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
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.newspaper') }}</li>
    <li class="breadcrumb-item active">{{ trans('sentence.list') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- cardx -->
<div class="card">
    <!-- card-header -->
    <div class="card-header">
         <a href="add" class="btn btn-primary btn-flat" style="margin-left:8px;margin-top:4px;"><i class="fa fa-plus">&nbsp;&nbsp;</i>&nbsp;{{ trans('sentence.add_new') }}</a>
    </div><!-- /.card-header -->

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
    <div class="card-body table-responsive">
        <!-- php syntax for calling the datatable method -->
        <div class="card-body">
            <table id="index-list" class="table display table-bordered table-striped" cellspacing="0" width="100%" styleClass="borderless">
                   <thead><tr>
                            <th>{{ trans('sentence.id') }}</th>
                            <th>{{ trans('sentence.date') }}</th>
                            <th>{{ trans('sentence.no_of_pages') }}</th>
                            <th>{{ trans('sentence.actions') }}</th>
                        </tr>
                    </thead>
            </table>
        </div>
    </div><!-- /.card-body -->
</div><!-- /.card -->

@stop

@section('FooterInclude')
<!-- DATA TABES SCRIPT -->
{{-- {{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/jquery.dataTables.js') }} --}}
{{-- {{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/dataTables.bootstrap.js') }} --}}

{{-- <script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script> --}}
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
        ],
        "columnDefs": [{
                    "targets": [3],
                    "orderable": false
        }]
    });
});
</script>

@stop





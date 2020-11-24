<?php
$publish_date = $newspaperID->publishing_time;
?>
@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script  type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
@stop
<!-- header -->
@section('PageHeader')
<h1>
    {{ trans('sentence.newspaper_page') }} 
    <a href="{{ url('ep-admin/newspaperpage/add/'. $newspaperID->id) }}" class="btn btn-success btn-flat">{{ trans('sentence.add_page') }}</a> 
   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.newspaper_page') }}</li>
    <li class="breadcrumb-item active">{{ trans('sentence.list') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- card -->
<div class="card card-primary">    
    <!-- card-header -->
    <div class="card-header">
        <h4>&nbsp;&nbsp;{{ trans('sentence.newspaper_page_list') }}</h4>
    </div>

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
    <!--card-body table-responsive  -->
    <div class="card-body table-responsive ">
        <!-- table -->
        <table id="example1" class="table table-bordered table-striped">
            <!-- table header -->
            <thead>
                <tr>
                    {{-- <th class="bg-blue"><h5><b>{{ trans('sentence.id') }}</b></h5></th> --}}
                    <th class="bg-blue"><h5><b>{{ trans('sentence.s_no') }}</b></h5></th>
                    <th class="bg-blue"><h5><b>{{ trans('sentence.page_no') }}</b></h5></th>
                    <th class="bg-blue"><h5><b>{{ trans('sentence.newspaper_id') }}</b></h5></th>
                    <th class="bg-blue"><h5><b>{{ trans('sentence.file_name') }}</b></h5></th>
                    <th class="bg-blue"><h5><b>{{ trans('sentence.status') }}</b></h5></th>
                    <th class="bg-blue"><h5><b>{{ trans('sentence.actions') }}</b></h5></th>  
                </tr>
            </thead>
            <!-- /table header -->
            <!-- table body -->
            <tbody>
                <?php $i = 1; ?>
                @foreach($NewsPaperPage as $Page)
                <?php if ($Page->newspaper_id == $newspaperID->id) { ?>
                    <tr>
                        {{-- <td>{{$Page->id}}</td> --}}
                        <td><?php echo $i; $i++; ?></td>
                        <td>{{$Page->page_no}}</td>
                        <td>{{$Page->newspaper_id}}</td>
                        <td>{{$Page->file_name}}</td>
                        <td>
                            <?php
                            if ($Page->status == 1) {
                                ?>
                    <span class="label label-success">
                        <?php
                        echo trans('sentence.active');
                    } else {
                        ?>
                        <samp class="label label-warning">
                            <?php
                           echo trans('sentence.inactive');
                        }
                        ?>
                    </samp>
                    </td>
                    <td>
                        <a href="{{action('core\NewspaperpageController@edit',$Page->id)}}" class="btn btn-warning btn-flat">{{ trans('sentence.edit') }}</a>&nbsp;&nbsp;
                        <a href="{{action('core\NewspaperpageController@delete',$Page->id)}}" class="btn btn-danger btn-flat">{{ trans('sentence.delete') }}</a></td>
                    </tr>
                <?php } ?>
                @endforeach
                </tbody>
                <!-- /table body -->
        </table>
        <!-- /table -->
    </div>
    <!-- /card-body table-responsive -->
    <div class="card-body table-responsive">
    </div><!-- /.card-body -->
</div><!-- /.card -->

@stop
</div><!-- /.card -->
@section('FooterInclude')
<!-- DATA TABES SCRIPT -->
{{-- {{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/jquery.dataTables.js') }} --}}
{{-- {{ Html::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/dataTables.bootstrap.js') }} --}}

<!-- sscript -->
<script type="text/javascript">
    $(function() {
        $("#example1").dataTable({
            "columnDefs": [{
                    "targets": [5],
                    "orderable": false
                }]
        });
        $('#example2').dataTable({
            "bPaginate": true,
            "bLengthChange": false,
            "bFilter": false,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false
        });
    });
    </script>
    <!-- /script -->

@stop

<!-- /content -->
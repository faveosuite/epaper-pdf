<?php
$publish_date = $newspaperID->publishing_time;
$newspaperID = $newspaperID->wrappedObject;
?>
@extends('themes.ep-admin.default1.layouts.admin')
@section('HeadInclude')
{{ HTML::style('ep-content/themes/ep-admin/default1/css/datatables/dataTables.bootstrap.css'); }}
<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.1.js"></script>
<script type="text/javascript" src="//cdn.datatables.net/1.10.4/js/jquery.dataTables.min.js"></script>
@stop
<!-- header -->
@section('PageHeader')
<h3>
    Newspaper Page
   <!-- <small>Add</small> -->
</h3>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb">
    <li><a href="{{Route('home')}}"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Newspaperpage</li>
    <li class="active">List</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- box -->
<div class="box">    
    <!-- box-header -->
    <h4>&nbsp;&nbsp;Newspaperpage List</h4><br>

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
    <!--box-body table-responsive  -->
    <div class="box-body table-responsive ">
        <!-- table -->
        <table id="example1" class="table table-bordered table-striped">
            <!-- table header -->
            <thead>
                <tr>
                    <th class="bg-blue"><h5><b>ID</b></h5></th>
            <th class="bg-blue"><h5><b>Page no.</b></h5></th>
            <th class="bg-blue"><h5><b>Newspaper ID</b></h5></th>
            <th class="bg-blue"><h5><b>Filename</b></h5></th>
            <th class="bg-blue"><h5><b>Status</b></h5></th>
            <th class="bg-blue"><h5><b>Action</b></h5></th>  
            </tr>
            </thead>
            <!-- /table header -->
            <!-- table body -->
            <tbody>
                @foreach($NewsPaperPage as $Page)
                <?php if ($Page->newspaper_id == $newspaperID->id) { ?>
                    <tr>
                        <td>{{$Page->id}}</td>
                        <td>{{$Page->page_no}}</td>
                        <td>{{$Page->newspaper_id}}</td>
                        <td>{{$Page->file_name}}</td>
                        <td>
                            <?php
                            if ($Page->status == 1) {
                                ?>
                    <spam class="label label-success">
                        <?php
                        echo "Active";
                    } else {
                        ?>
                        <samp class="label label-warning">
                            <?php
                            echo "Inactive";
                        }
                        ?>
                    </samp>
                    </td>
                    <td>
                        <a href="{{action('NewspaperpageController@edit',$Page->id)}}" class="btn btn-warning btn-flat">Edit</a>&nbsp;&nbsp;
                        <a href="{{action('NewspaperpageController@delete',$Page->id)}}" class="btn btn-danger btn-flat">Delete</a></td>
                    </tr>
                <?php } ?>
                @endforeach
                </tbody>
                <!-- /table body -->
        </table>
        <!-- /table -->
    </div>
    <!-- /box-body table-responsive -->
    <div class="box-body table-responsive">
    </div><!-- /.box-body -->
</div><!-- /.box -->
<!-- sscript -->
<script type="text/javascript">
$(function() {
    $("#example1").dataTable();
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
</div><!-- /.box -->
@section('FooterInclude')
<!-- DATA TABES SCRIPT -->
{{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/jquery.dataTables.js'); }}
{{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/datatables/dataTables.bootstrap.js'); }}

@stop
@stop
<!-- /content -->
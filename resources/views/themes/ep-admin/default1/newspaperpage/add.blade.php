<?php
//publish date   
$publish_date = $newspaperID->publishing_time;               
?>
@extends('themes.ep-admin.default1.layouts.admin')
<!-- header -->
@section('PageHeader')
<h1>
    Newspaper Page
   <!-- <small>Add</small> -->
</h1>
@stop
<!-- /header -->
<!-- breadcrumbs -->
@section('breadcrumbs')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-dashboard"></i> {{ trans('sentence.home') }}</a></li>
    <li class="breadcrumb-item active">{{ trans('sentence.newspaper_page') }}</li>
    <li class="breadcrumb-item active">{{ trans('sentence.add') }}</li>
</ol>
@stop
<!-- /breadcrumbs -->
<!-- content -->
@section('content')
<!-- card -->
<div class="card card-primary">
    <!-- bcard-header -->
    <div class="card-header">
        <h3 class="card-title">{{ trans('sentence.add_newspaper_page') }}</h3> 
    </div><!-- /.card-header -->
    <!-- form -->
    {{Form::hidden('id',$newspaperID->id)}}
    
    <!-- if session  has errors -->
        <div class="alert alert-success" style="display: none;">
        <strong>Success!</strong> &nbsp;&nbsp;<span class="success-msg"></span>
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        </div>
    <!-- fail message -->
        <div class="alert alert-danger alert-dismissable print-error-msg" style="display: none;">
        <strong>Danger!</strong>
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <ul></ul>
        </div>    
       
    <!-- card-body -->
    <div class="card-body">
        <!-- newspaper id -->
        <div class="form-group">
            <label>{{ trans('sentence.newspaper_id') }}</label>
            <input type="text"   name="newspaper_id" id="newspaper_id" placeholder="Enter ..." class="form-control" value="{{$newspaperID->id}}" readonly>
        </div>
        <!-- newspaperdate -->
        <div class="form-group">
            <label>{{ trans('sentence.newspaper_date') }}</label> <!-- cant disable else upload error -->
            <input type="date" class="form-control pull-right" id="hid_Date" name="hid_Date" value="{{$newspaperID->date}}" readonly><br>
        </div>
        <!-- page  number -->
        <p><br>
        <div class="form-group">
            <label>{{ trans('sentence.page_no') }}</label>
            <select class="form-control" name="page_no" id="page_no">
                <?php for ($x = 1; $x <= $newspaperID->no_of_pages; $x++) { ?><option value=" <?php echo $x; ?>"><?php echo $x; ?></option><?php } ?>                                              
            </select>
        </div>
        <!-- status -->
        <div class="form-group">
            <label for="exampleInputFile">{{ trans('sentence.status') }}</label>
                {{ Form::select('status', ['1' => 'Active', '0' => 'Inactive'], $newspaperID->status,['class' => 'form-control', 'id'=>'status'] ) }}
        </div>
        <!-- upload file(pdf) -->
        <div class="form-group">
            <label>{{ trans('sentence.upload_pdf_or_jpeg_file') }} (*{{ trans('sentence.upload_single_file_only') }})</label> 
            <div class="text-left" >
                    <div id="resumable-error" style="display: none">
                        Resumable not supported
                    </div>
                    <div id="resumable-drop" style="display: none">
                        <p><button id="resumable-browse" data-url="{{ url('ep-admin/upload-advanced') }}">{{ trans('sentence.upload') }}</button>
                        </p>
                    </div>
                    <ul id="file-upload-list" class="list-unstyled"  style="display: none">
                    </ul>
                    <br/>
                </div>
          </div>

        <input type="hidden" name="file_name" id="file_name" value="">

        <div class="card-footer" style="margin-left:-9px">
                <input type="submit" id="uploadDetails" value="{{ trans('sentence.submit') }}" class="btn btn-primary btn-flat">
        </div>
    </div>
    
    <!-- /card-body -->
</div>
<!-- /.card -->

<script type="text/javascript">
        
    jQuery(document).ready(function($){

            var $ = window.$; // use the global jQuery instance
            var $fileUpload = $('#resumable-browse');
            var $fileUploadDrop = $('#resumable-drop');
            var $uploadList = $("#file-upload-list");
            var newsId = $('#newspaper_id').val();
            var hidDate = $('#hid_Date').val();

            if ($fileUpload.length > 0 && $fileUploadDrop.length > 0) {
                var resumable = new Resumable({
                    // Use chunk size that is smaller than your maximum limit due a resumable issue
                    // https://github.com/23/resumable.js/issues/51
                    chunkSize: 1 * 1024 * 1024, // 1MB
                    simultaneousUploads: 3,
                    testChunks: false,
                    throttleProgressCallbacks: 1,
                    // Get the url from data-url tag
                    target: $fileUpload.data('url'),
                    fileType:['pdf','jpg'],
                    maxFiles: 1,
                    // Append token to the request - required for web routes
                    query:{
                        
                        _token : "{{ csrf_token() }}",
                         newspaper_id :newsId,
                         hid_Date :hidDate,

                    }
                });

            // Resumable.js isn't supported, fall back on a different method
                if (!resumable.support) {
                    $('#resumable-error').show();
                } else {
                    // Show a place for dropping/selecting files
                    $fileUploadDrop.show();
                    resumable.assignDrop($fileUpload[0]);
                    resumable.assignBrowse($fileUploadDrop[0]);

                    // Handle file add event
                    resumable.on('fileAdded', function (file) {
                        // Show progress pabr
                        $uploadList.show();
                        // Show pause, hide resume
                        $('.resumable-progress .progress-resume-link').hide();
                        $('.resumable-progress .progress-pause-link').show();
                        // Add the file to the list
                        $uploadList.append('<li class="resumable-file-' + file.uniqueIdentifier + '">Uploading <span class="resumable-file-name"></span> <span class="resumable-file-progress"></span>');
                        $('.resumable-file-' + file.uniqueIdentifier + ' .resumable-file-name').html(file.fileName);
                        // Actually start the upload
                        resumable.upload();
                    });
                    resumable.on('fileSuccess', function (file, message) {
                        // Reflect that the file upload has completed
                        $("#file_name").val(JSON.parse(message).name);
                        $('.resumable-file-' + file.uniqueIdentifier + ' .resumable-file-progress').html('(completed)');
                    });
                    resumable.on('fileError', function (file, message) {
                        // Reflect that the file upload has resulted in error
                        $('.resumable-file-' + file.uniqueIdentifier + ' .resumable-file-progress').html('(file could not be uploaded: ' + message + ')');
                    });
                    resumable.on('fileProgress', function (file) {
                        // Handle progress for both the file and the overall upload
                        $('.resumable-file-' + file.uniqueIdentifier + ' .resumable-file-progress').html(Math.floor(file.progress() * 100) + '%');
                        $('.progress-bar').css({width: Math.floor(resumable.progress() * 100) + '%'});
                    });
                }

            }  
     });

    $("#uploadDetails").on('click',function(){

        $(".print-error-msg").find("ul").html('');
        var file_name = $('#file_name').val();
        var newspaper_id = $('#newspaper_id').val();
        var hid_Date = $('#hid_Date').val();
        var page_no = $('#page_no').val();
        var status = $("#status option:selected" ).val();

        $.ajax({

            type:'post',
            url:'{{ url("ep-admin/newspaperpage/add") }}',
            data: {
                '_token': '{{ csrf_token() }}',
                 file_name:file_name,
                 newspaper_id:newspaper_id,
                 hid_Date:hid_Date,
                 page_no:page_no,
                 status:status,
            },
            success: function(result){         
                    $('.success-msg').html(result.success);
                    $('.alert-success').css('display', 'block');
                    window.setTimeout(function(){
                        var redirectionURL = '{{ url("ep-admin/newspaperpage/list") }}'+'/'+newspaper_id;
                        window.location.href = redirectionURL;
                    }, 2000);
            },
            error: function(result){
                    var myJSON = result.responseText;
                    var jsonResponse = JSON.parse(myJSON);
                    var error = jsonResponse.errors;
                        for (var i in error) {
                                     $(".print-error-msg").find("ul").append('<li>' + error[i][0] + '</li>');
                                  }
                    $('.alert-danger').css('display', 'block');                 
            },
         });

         $('[data-toggle="tooltip"]').tooltip(); 
 });

</script>

@stop
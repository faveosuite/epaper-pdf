//$(function() {
$(document).ready(function() {
    $('#newspaperList').dataTable({
        "serverSide": true,
        "serverSide": true,
        "ajax": "http://localhost:88/epaperlaravel/public/ep-admin/newspaper/listajax",
        //"sAjaxSource": "ep-admin/newspaper/listajax",
        //"sAjaxSource": "{{ URL::to('ep-admin/newspaper/listajax') }}",
        
    });
});
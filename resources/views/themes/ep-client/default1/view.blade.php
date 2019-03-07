@extends('themes.ep-client.default1.layouts.client')
@section('date')
<span>{{ 
    date_format($d1, 'l jS F Y')
    }}
</span>

@stop
@section('search')
<b>Search By Date</b>
{!! Form::open(['url'=> '/search']) !!}
<input type="text"   id="datepicker" name="datepicker" >&nbsp;
<input type="submit" value="Search">
{!! Form::close() !!}
@stop
@section('content')
@if($newspaperPages)
<iframe src="{{ URL::asset('ep-content/uploads/'.$dateFormat.'/'.$newspaperPages->file_name) }}" width="100%" height = "100%" scrolling="no"></iframe>
@endif
@stop
@section('paging')
<div id="pagination" class="row">
    <center>
        <ul class="pagination pagination-lg">
            @if($newspaperPages1)
            @foreach($newspaperPages1 as $newspaperPages2)
            <li><a href="{{$siteurl}}/{{$dateFormat}}/{{$newspaperPages2->page_no}}">{{$newspaperPages2->page_no}}</a></li>
            @endforeach
            @endif
        </ul>
    </center>
</div>
@stop

@section('FooterInclude')
<script type="text/javascript">
    $(function() {
        // $('#NewspaperDate').daterangepicker();
        $("#datepicker").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
        //$("#PublishDate").inputmask("datetime");

        //Money Euro
        // $("[data-mask]").inputmask();

//$('#PublishDate').datetimepicker({
//      language: 'pt-BR'
//    });
        // $('#PublishDate').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'DD/MM/YYYY h:mm A'});
    });

</script>

@stop

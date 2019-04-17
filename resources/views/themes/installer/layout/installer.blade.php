<html lang="en-US">
    <head>
        <meta name="viewport" content="width=device-width">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        
        <link href="{{asset('css','ep-content/installer/css/jquery.ui.css')}}" rel="stylesheet" />
        <link href="{{asset('ep-content/installer/css/load-styles.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/css.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/admin.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/setup.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/activation.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/style.css')}}" rel="stylesheet" type="text/css" />
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/ggpopover.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/prism.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/chosen.css')}}" rel="stylesheet" type="text/css" />
        <script src="{{asset('ep-content/installer/js/jquery-3.1.1.min.js')}}" type="text/javascript"></script>



    </head>
    <body class="setup wp-core-ui">
        <center><a href="http://www.faveohelpdesk.com">
        <img src="{{ asset('ep-content/uploads/media/logo.png') }}" alt="faveo" width="200px" height="130px" style="margin-bottom: 20px;">



            </a></center>
    <ol class="setup-steps">
        <li class="done">Server Requirements</li>
        <li class="@yield('license')">License Agreement</li>
        <li class="@yield('database')">Database Setup</li>
        <li class="@yield('locale')">Locale Information</li>
        <li class="@yield('ready')">Ready</li>
    </ol>
    <div class="setup-content">
        @yield('content')
    </div>


    <p style="text-align: center;"> Copyright &copy; 2015 - <?php echo date('Y')?> · Ladybird Web Solution Pvt Ltd.  {!! Lang::get('lang.all_rights_reserved') !!}. {!! Lang::get('lang.powered_by') !!} <a target="_blank" href="http://www.faveohelpdesk.com">Faveo </a></p>
        

    <script src="{{asset('ep-content/installer/js/ggpopover')}}" type="text/javascript"></script>
    <script type="text/javascript">
        $('[data-toggle="popover"]').ggpopover();
    </script>

    <script src="{{asset('ep-content/installer/js/angular2.js')}}" type="text/javascript"></script>
    <script src="{{asset('ep-content/installer/js/chosen-jquery.js')}}" type="text/javascript"></script>
    <script src="{{asset('ep-content/installer/js/jquery-ui.js')}}" type="text/javascript"></script>
    <script src="{{asset('ep-content/installer/js/prism.js')}}" type="text/javascript"></script>
    <script src="{{asset('ep-content/installer/js/bootstrap.js')}}" type="text/javascript"></script>


    <script type="text/javascript">
        localStorage.setItem('LANGUAGE', '{{Lang::getLocale()}}');
        var config = {
            '.chosen-select': {},
            '.chosen-select-deselect': {
                allow_single_deselect: true
            },
            '.chosen-select-no-single': {
                disable_search_threshold: 10
            },
            '.chosen-select-no-results': {
                no_results_text: 'Oops, nothing found!'
            },
            '.chosen-select-width': {
                width: "95%"
            }
        }
        for (var selector in config) {
            $(selector).chosen(config[selector]);
        }
    </script>

</body>
</html>
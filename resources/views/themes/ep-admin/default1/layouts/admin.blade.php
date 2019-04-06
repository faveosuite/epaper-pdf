<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <title>{{ trans('sentence.epaper_manager') }} | {{ trans('sentence.dashboard') }}</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
        <!-- bootstrap 3.0.2 -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/bootstrap.min.css') }}

        <!-- font Awesome -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/font-awesome.min.css') }}

        <!-- Ionicons -->
        {{ Html::style('ep-content/themes/ep-admin/default1/admin/css/ionicons.min.css') }}

        <!-- Theme style -->
        {{ Html::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css') }}

        <!-- Bootstrap time Picker -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/daterangepicker/daterangepicker-bs3.css') }}
        <!-- daterange picker -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/timepicker/bootstrap-timepicker.min.css') }}
        <!DOCTYPE html>
        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
    @yield('HeadInclude')
</head>
<body class="skin-blue">
    <!-- header logo: style can be found in header.less -->
    <header class="header">
        <!-- <a href="#" class="logo"> -->
        <!-- Add the class icon to your logo image or logo icon to add the margining -->
        <a href="{{ url('ep-admin/newspaper/list') }}" class="logo">{{ trans('sentence.epaper_manager_pdf') }}</a>
        <!-- </a> -->
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
            <!-- Sidebar toggle button-->
            <a href="#" class="navbar-btn sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </a>
            <div class="navbar-right">
                
                <ul class="nav navbar-nav">
                    <!-- Messages: style can be found in dropdown.less-->

                    <!-- User Account: style can be found in dropdown.less -->
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="glyphicon glyphicon-user"></i> 
                            @if(Auth::check())     
                            <span>{{ trans('sentence.hello') }},  &nbsp;&nbsp; {{ ucfirst(Auth::user()->first_name) .'    '. ucfirst(Auth::user()->last_name) }}   <i class="caret"></i></span>
                            @endif
                        </a>
                        <ul class="dropdown-menu">
                            <!-- User image -->
                            <li class="user-header bg-light-blue">
                                <img src="{{ URL::asset('ep-content/themes/ep-admin/default1/images/avatar5.png') }}" class="img-circle" alt="User Image" />
                            <div>
                               @if(Auth::check())    
                                    <h3>{{   ucfirst(Auth::user()->first_name) .'   ' . ucfirst(Auth::user()->last_name)  }}</h3>
                               @endif      
                            </p>
                        </div>
                    </li>

                    <!-- Menu Body -->

                    <!-- Menu Footer-->
                    <li class="user-footer">
                        <div class="pull-left">
                            <a href="{{ URL::route('account-change-password') }}" class="btn btn-default">{{ trans('sentence.change_password') }}</a>
                        </div>
                        <div class="pull-right">
                            <a href="{{  url('/logout') }}" class="btn btn-default">{{ trans('sentence.sign_out') }}</a>
                        </div>
                    </li>
                </ul>
                </li>
                </ul>
            </div>

            <div class="navbar-right">
                <div class="dropdown">
                <?php
                    $currentLang = Lang::getLocale().'.png';  
                 ?>
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><img src="{{ url('/ep-content/common/flags/'.$currentLang ) }}"></img> &nbsp;<span class="caret"></span></a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ url('lang/en') }}"><img src="{{ url('/ep-content/common/flags/en.png') }}" width="20px" height="12x"> English</a></li>
                    <li><a class="dropdown-item" href="{{ url('lang/ar') }}"><img src="{{ url('/ep-content/common/flags/ar.png') }}" width="20px" height="12x"> Arabic</a></li>
                    <li><a class="dropdown-item" href="{{ url('lang/es') }}"><img src="{{ url('/ep-content/common/flags/es.png') }}" width="20px" height="12x"> Spanish</a></li>
                    <li><a class="dropdown-item" href="{{ url('lang/hi') }}"><img src="{{ url('/ep-content/common/flags/hi.png') }}" width="20px" height="12x">Hindi</a></li>
                </ul>
                </div>
            </div>

                
            </div>

            </nav>
    </header>
    <div class="wrapper row-offcanvas row-offcanvas-left">
        <!-- Left side column. contains the logo and sidebar -->
        <aside class="left-side sidebar-offcanvas">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar">
                <!-- Sidebar user panel -->
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="{{ URL::asset('ep-content/themes/ep-admin/default1/images/logo.png') }}"  alt="User Image" />
                    </div>

                </div>

                <!-- sidebar menu: : style can be found in sidebar.less -->
                <ul class="sidebar-menu">
                    <li class="active">
                        <a href="{{ url('ep-admin/newspaper/list')}}">
                            <i class="fa fa-dashboard"></i> <span>{{ trans('sentence.dashboard') }}</span>
                        </a>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-file-text-o"></i> <span>{{ trans('sentence.newspaper') }}</span> <i class="fa fa-angle-left pull-right"></i>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="{{ url('ep-admin/newspaper/add') }}"><i class="fa fa-angle-double-right"></i> {{ trans('sentence.add') }}</a></li>
                            <!-- <li><a href="/epaperlaravel/public/ep-admin/newspaper/edit"><i class="fa fa-angle-double-right"></i> Edit</a></li> -->
                            <li><a href= "{{ url('ep-admin/newspaper/list') }}"><i class="fa fa-angle-double-right"></i> {{ trans('sentence.lists') }}</a></li>
                            <!-- <li><a href="#"><i class="fa fa-angle-double-right"></i> Search</a></li> -->
                        </ul>
                    </li>
                  
                    <li >
                        <a href="{{ url('ep-admin/settings/general') }}">
                            <i class="fa fa-laptop"></i>
                            <span>{{ trans('sentence.settings') }}</span>
                        </a>
                    </li>
                  

                   
                    <li >
                        <a href="{{URL::route('account-create')}}">
                            <i class="fa fa-group"></i>
                            <span>{{ trans('sentence.create_admin') }}</span>
                        </a>
                    </li>

                </ul>
            </section>
            <!-- /.sidebar -->
        </aside>

        <!-- Right side column. Contains the navbar and content of the page -->
        <aside class="right-side">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                @yield('PageHeader')
                @yield('breadcrumbs')
            </section>

            <!-- Main content -->
            <!-- ----------------------------------------------------------------------------------- -->
            <!-- Main content -->
            <section class="content">

                @if(Session::has('global'))

                <p>{{Session::get('global')}}</p>



                @endif

                @yield('content')

            </section><!-- /.content -->
            <!-- -------------------------------------------------------------------------------------                 -->
        </aside><!-- /.right-side -->
    </div><!-- ./wrapper -->


    <!-- jQuery 2.0.2 -->
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
    <!-- Bootstrap -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/js/bootstrap.min.js') }}
    <!-- <script src="../../js/bootstrap.min.js" type="text/javascript"></script> -->
    <!-- AdminLTE App -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/AdminLTE/app.js') }}
   <!-- <script src="../../js/AdminLTE/app.js" type="text/javascript"></script> -->
    <!-- InputMask -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.js') }}
    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.date.extensions.js') }}
    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.extensions.js') }}

    <!-- date-range-picker -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/daterangepicker/daterangepicker.js') }}

    <!-- bootstrap time picker -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/timepicker/bootstrap-timepicker.min.js') }}
    <!-- AdminLTE for demo purposes -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/AdminLTE/demo.js') }}

    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/chunk/resumable.js') }}

    @yield('FooterInclude')
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <title>{{ trans('sentence.epaper_manager') }} | {{ trans('sentence.dashboard') }}</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
        
        <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
         {{-- Popper Js --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.5.3/umd/popper.min.js" integrity="sha512-53CQcu9ciJDlqhK7UD8dZZ+TF2PFGZrOngEYM/8qucuQba+a+BXOIRsp9PoMNJI3ZeLMVNIxIfZLbG/CdHI5PA==" crossorigin="anonymous"></script>
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

        {{-- Old --}}
        {{-- <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
        <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script> --}}
        {{-- /Old --}}

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/css/bootstrap-select.min.css" integrity="sha512-ARJR74swou2y0Q2V9k0GbzQ/5vJ2RBSoCWokg4zkfM29Fb3vZEQyv0iWBMW/yvKgyHSR/7D64pFMmU8nYmbRkg==" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/js/bootstrap-select.min.js" integrity="sha512-yDlE7vpGDP7o2eftkCiPZ+yuUyEcaBwoJoIhdXv71KZWugFqEphIS3PU60lEkFaz8RxaVsMpSvQxMBaKVwA5xg==" crossorigin="anonymous"></script>

        <!-- font Awesome -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

        <!-- Ionicons -->
        <link rel="stylesheet" href="http://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

        <!-- Theme style -->
        {{ Html::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css') }}

        <!-- Bootstrap time Picker -->
        {{ Html::style('ep-content/themes/ep-admin/default1/admin/css/daterangepicker/daterangepicker.css') }}
        <!-- daterange picker -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.min.css" integrity="sha512-/Ae8qSd9X8ajHk6Zty0m8yfnKJPlelk42HTJjOHDWs1Tjr41RfsSkceZ/8yyJGLkxALGMIYd5L2oGemy/x1PLg==" crossorigin="anonymous" />

        <style>
            #sidebar-logo {
                display: block;
                padding: 0.6rem;
            }
            .content-header h1{
                font-size: 1.6rem;
            }
            #sidebar-title-logo{
                font-size: 20px;
                line-height: 50px;
                text-align: center;
                padding: 3px 10px;
                font-family: 'Kaushan Script', cursive;
                font-weight: 500;
                background-color:rgb(54, 127, 169);
            }
        </style>
    @yield('HeadInclude')
</head>
<body class="skin-blue">
    <!-- header logo: style can be found in header.less -->
    <div class="wrapper">
        <!-- <a href="#" class="logo"> -->
        <!-- Add the class icon to your logo image or logo icon to add the margining -->
        {{-- <a href="{{ url('ep-admin/newspaper/list') }}" class="logo">{{ trans('sentence.epaper_manager_pdf') }}</a> --}}
        <!-- </a> -->
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="main-header navbar navbar-expand navbar-info navbar-dark" style="background-color: rgb(60, 141, 188);">
            <!-- Sidebar toggle button-->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#">
                        <i class="nav-icon fa fa-bars"></i>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" href="{{ url('/') }}">
                         Client Panel
                    </a>
                </li>
            </ul>
    
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <div class="dropdown">
                        <?php
                            $currentLang = Lang::getLocale().'.png';  
                        ?>
                        <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown" aria-expanded="true"><img src="{{ url('/ep-content/common/flags/'.$currentLang ) }}"></img> &nbsp;<span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ url('lang/en') }}"><img src="{{ url('/ep-content/common/flags/en.png') }}" width="20px" height="12x">&nbsp; English</a></li>
                            <li><a class="dropdown-item" href="{{ url('lang/ar') }}"><img src="{{ url('/ep-content/common/flags/ar.png') }}" width="20px" height="12x">&nbsp; Arabic</a></li>
                            <li><a class="dropdown-item" href="{{ url('lang/es') }}"><img src="{{ url('/ep-content/common/flags/es.png') }}" width="20px" height="12x">&nbsp; Spanish</a></li>
                            <li><a class="dropdown-item" href="{{ url('lang/hi') }}"><img src="{{ url('/ep-content/common/flags/hi.png') }}" width="20px" height="12x">&nbsp;Hindi</a></li>
                        </ul>
                    </div>
                </li>
                <!-- Messages: style can be found in dropdown.less-->
                <!-- User Account: style can be found in dropdown.less -->
                <li class="nav-item dropdown user user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                        <i class="glyphicon glyphicon-user"></i> 
                        @if(Auth::check())     
                        <span>{{ trans('sentence.hello') }},  &nbsp;&nbsp; {{ ucfirst(Auth::user()->first_name) .'    '. ucfirst(Auth::user()->last_name) }}   <i class="caret"></i></span>
                        @endif
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header bg-light-blue dropdown-item">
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
                        <li class="user-footer dropdown-item">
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
        </nav>
        <aside class="main-sidebar border-right-info text-center" style="height:100vh;">
            {{-- <a id="sidebar-title-logo" class="brand-link text-white logo font-italic" href="{{ url('ep-admin/newspaper/dashboard') }}">{{ trans('sentence.epaper_manager_pdf') }}</a> --}}
            <p id="sidebar-title-logo" class="brand-link text-white logo font-italic">{{ trans('sentence.epaper_manager_pdf') }}</p>
            <div class="wrapper row-offcanvas row-offcanvas-left text-left border bg-light" style="background-color:rgb(255, 255, 255);">
                <!-- Left side column. contains the logo and sidebar -->
                <div class="left-side sidebar-offcanvas">
                    <!-- sidebar: style can be found in sidebar.less -->
                    <div class="sidebar p-0">
                        <!-- Sidebar user panel -->
                        <div class="user-panel">
                            <div id="sidebar-logo" class="image">
                            <?php 
                              $option = \App\models\Option::where('option_name','logo')->value('option_value');
                            ?>
                            @if($option)
                               <img class="border w-100" src="{{ URL::asset('ep-content/themes/ep-admin/default1/images/'.$option) }}" 
                               style="height: 160px;" alt="User Image" />  
                            @else
                               <img class="border w-100" src="{{ URL::asset('ep-content/themes/ep-admin/default1/images/logo.png') }}"  alt="User Image"
                               style="height: 160px;" />
                            @endif
        
                            </div>
        
                        </div>
        
                        <!-- sidebar menu: : style can be found in sidebar.less -->
                        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                            <li class="nav-item active border-top border-bottom">
                                <a href="{{ url('ep-admin/newspaper/dashboard')}}" class="nav-link">
                                    <i class="nav-icon fa fa-dashboard"></i> <span>{{ trans('sentence.dashboard') }}</span>
                                </a>
                            </li>
                            <li class="nav-item has-treeview border-bottom">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fa fa-file-text-o"></i> <span>{{ trans('sentence.newspaper') }}</span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                <ul class="nav nav-pills nav-sidebar flex-column nav-treeview" data-widget="treeview" role="menu">
                                    <li class="nav-item"><a class="nav-link" href="{{ url('ep-admin/newspaper/add') }}"><i class="nav-icon fa fa-angle-double-right"></i> {{ trans('sentence.add') }}</a></li>
                                    <!-- <li><a href="/epaperlaravel/public/ep-admin/newspaper/edit"><i class="fa fa-angle-double-right"></i> Edit</a></li> -->
                                    <li class="nav-item"><a class="nav-link" href= "{{ url('ep-admin/newspaper/list') }}"><i class="nav-icon fa fa-angle-double-right"></i> {{ trans('sentence.lists') }}</a></li>
                                    <!-- <li><a href="#"><i class="fa fa-angle-double-right"></i> Search</a></li> -->
                                </ul>
                            </li>
                          
                            <li class="nav-item border-bottom">
                                <a class="nav-link" href="{{ url('ep-admin/settings/general') }}">
                                    <i class="nav-icon fa fa-laptop"></i>
                                    <span>{{ trans('sentence.settings') }}</span>
                                </a>
                            </li>
                          
        
                            <li class="nav-item has-treeview border-bottom">
                                <a class="nav-link" href="#">
                                    <i class="nav-icon fa fa-group"></i> <span>{{ trans('sentence.admin') }}</span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                <ul class="nav nav-pills nav-sidebar flex-column nav-treeview" data-widget="treeview" role="menu">
                                    <li class="nav-item"><a class="nav-link" href="{{ URL::route('account-create') }}"><i class="nav-icon fa fa-angle-double-right"></i> {{ trans('sentence.create') }}</a></li>
                                    <!-- <li><a href="/epaperlaravel/public/ep-admin/newspaper/edit"><i class="fa fa-angle-double-right"></i> Edit</a></li> -->
                                    <li class="nav-item"><a class="nav-link" href= "{{ url('ep-admin/adminlist') }}"><i class="nav-icon fa fa-angle-double-right"></i> {{ trans('sentence.admin_list') }}</a></li>
                                    <!-- <li><a href="#"><i class="fa fa-angle-double-right"></i> Search</a></li> -->
                                </ul>
                            </li>
        
                        </ul>
                    </div>
                    <!-- /.sidebar -->
                </div>
            </div><!-- ./wrapper -->
        </aside>
         <!-- Right side column. Contains the navbar and content of the page -->
         <div class="content-wrapper" style="background-color:#f9f9f9;">
            <!-- Content Header (Page header) -->
            <section class="content-header border-bottom p-2 shadow-sm shadow-bottom">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            @yield('PageHeader')
                        </div>
                        <div class="col-sm-6">
                            @yield('breadcrumbs')
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main content -->
            <!-- ----------------------------------------------------------------------------------- -->
            <!-- Main content -->
            <section class="content pt-2">

                @if(Session::has('global'))

                <p>{{Session::get('global')}}</p>



                @endif

                @yield('content')

            </section><!-- /.content -->
            <!-- -------------------------------------------------------------------------------------                 -->
        </div><!-- /.right-side -->
    </div>



   

   

    <!-- Bootstrap -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

      {{-- Old --}}
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
      <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
      {{-- /Old --}}
    
    <!-- AdminLTE App -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/AdminLTE/adminlte.js') }}
   
    
   <!-- InputMask -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/input-mask/jquery.inputmask.js') }}
    {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/input-mask/inputmask.date.extensions.min.js') }}
    {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/input-mask/inputmask.extensions.js') }}

    <!-- date-range-picker -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/daterangepicker/daterangepicker.js') }}

    <!-- bootstrap time picker -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.min.js" integrity="sha512-2xXe2z/uA+2SyT/sTSt9Uq4jDKsT0lV4evd3eoE/oxKih8DSAsOF6LUb+ncafMJPAimWAXdu9W+yMXGrCVOzQA==" crossorigin="anonymous"></script>

    <!-- AdminLTE for demo purposes -->
    {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/AdminLTE/demo.js') }}

    {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/chunk/resumable.js') }}

    @yield('FooterInclude')
</body>
</html>

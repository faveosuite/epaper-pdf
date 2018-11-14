<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>ePaper Manager | Dashboard</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
        <!-- bootstrap 3.0.2 -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/bootstrap.min.css'); }}

        <!-- font Awesome -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/font-awesome.min.css'); }}

        <!-- Ionicons -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/admin/css/font-ionicons.min.css'); }}

        <!-- Bootstrap time Picker -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/daterangepicker/daterangepicker-bs3.css'); }}
        <!-- daterange picker -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/timepicker/bootstrap-timepicker.min.css'); }}
        <!-- Theme style -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css'); }}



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

            <!-- Add the class icon to your logo image or logo icon to add the margining -->
            <a href="{{URL::route('home')}}" class="logo">ePaper Manager PDF</a>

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
                                <span>Jane Doe <i class="caret"></i></span>
                            </a>
                            <ul class="dropdown-menu">
                                <!-- User image -->
                                <li class="user-header bg-light-blue">
                                    <img src="{{ URL::asset('img/avatar3.png'); }}" class="img-circle" alt="User Image" />
                                    <p>
                                        Jane Doe - Web Developer
                                        <small>Member since Nov. 2012</small>
                                    </p>
                                </li>
                                <!-- Menu Body -->

                                <!-- Menu Footer-->
                                <li class="user-footer">
                                    <div class="pull-left">
                                        <a href="{{ URL::route('account-change-password') }}" class="btn btn-default btn-flat">Change password</a>
                                    </div>
                                    <div class="pull-right">
                                        <a href="{{ URL::route('account-sign-out') }}" class="btn btn-default btn-flat">Sign out</a>
                                    </div>
                                </li>
                            </ul>
                        </li>
                    </ul>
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
                            <img src="{{ URL::asset('ep-content/themes/ep-admin/default1/images/logo.png'); }}"  alt="User Image"/>
                        </div>
                    </div>                    
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <ul class="sidebar-menu">
                        <li class="active">
                            <a href="{{URL::route('home')}}">
                                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-file"></i> <span>Newspaper</span> <i class="fa fa-angle-left pull-right"></i>
                            </a>
                            <ul class="treeview-menu">
                                <li><a href="{{URL::route('newspaper.add')}}"><i class="fa fa-angle-double-right"></i> Add</a></li>
                                <li><a href="profile/newspaper/edit"><i class="fa fa-angle-double-right"></i> Edit</a></li>
                                <li><a href="{{URL::route('newspaper.newspapersearch')}}"><i class="fa fa-angle-double-right"></i> Search</a></li>
                            </ul>
                        </li>
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-file-o"></i>
                                <span>Newspaper Page</span>
                                <i class="fa fa-angle-left pull-right"></i>
                            </a>
                            <ul class="treeview-menu">
                                <li><a href="{{URL::route('newspaperpage.add')}}"><i class="fa fa-angle-double-right"></i> Add</a></li>
                                <li><a href="{{URL::route('newspaperpage.edit')}}"><i class="fa fa-angle-double-right"></i> Edit</a></li>
                                <li><a href="{{URL::route('newspaperpage.newspaperpagesearch')}}"><i class="fa fa-angle-double-right"></i> Search</a></li>
                            </ul>
                        </li>
                        <li >
                            <a href="{{URL::route('settings.general')}}">
                                <i class="fa fa-laptop"></i>
                                <span>Setting</span>

                            </a>

                        </li>


                        <li >
                            <a href="{{URL::route('account-create')}}">
                                <i class="fa fa-group"></i>
                                <span>Add User</span>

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
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/bootstrap.min.js'); }}
        <!-- <script src="../../js/bootstrap.min.js" type="text/javascript"></script> -->
        <!-- AdminLTE App -->
        {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/AdminLTE/app.js'); }}
       <!-- <script src="../../js/AdminLTE/app.js" type="text/javascript"></script> -->
        <!-- InputMask -->
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.js'); }}
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.date.extensions.js'); }}
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.extensions.js'); }}

        <!-- date-range-picker -->
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/daterangepicker/daterangepicker.js'); }}

        <!-- bootstrap time picker -->
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/timepicker/bootstrap-timepicker.min.js'); }}
        <!-- AdminLTE for demo purposes -->
        {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/AdminLTE/demo.js'); }}

        @yield('FooterInclude')

    </body>

</html> 
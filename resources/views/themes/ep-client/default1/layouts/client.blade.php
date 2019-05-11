<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> {{ trans('sentence.ladybird_epaper') }}</title>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js" type="text/javascript"></script>
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
        <!-- Custom Stylesheet -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/custom.css') }}
        <!-- Awesome Font Stylesheet -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/font-awesome.min.css') }}
        <!-- Theme style -->
        {{ Html::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css') }}
        <style type="text/css">
            .status{ background:#3c8dbc}
        </style>
    </head>

    <body class="status">
        <!-- Language Section -->
        <section id="page-frame" class="container">
         <div class="navbar-right">
                <div class="dropdown">
                <?php
                    $currentLang = Lang::getLocale().'.png';  
                 ?>
                 <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><img src="{{ url('/ep-content/common/flags/'.$currentLang ) }}"></img> &nbsp;<span class="caret"></span></a>
                 <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ url('lang/en') }}"><img src="{{ url('/ep-content/common/flags/en.png') }}" width="20px" height="12x">&nbsp;English</a></li>
                    <li><a class="dropdown-item" href="{{ url('lang/ar') }}"><img src="{{ url('/ep-content/common/flags/ar.png') }}" width="20px" height="12x">&nbsp; Arabic</a></li>
                    <li><a class="dropdown-item" href="{{ url('lang/es') }}"><img src="{{ url('/ep-content/common/flags/es.png') }}" width="20px" height="12x">&nbsp; Spanish</a></li>
                    <li><a class="dropdown-item" href="{{ url('lang/hi') }}"><img src="{{ url('/ep-content/common/flags/hi.png') }}" width="20px" height="12x">&nbsp;Hindi</a></li>
                 </ul>
                </div>
            </div>
        </div>

<div id="header" class="font-timesroman ">

<?php
    $logo =  \App\models\Option::where('option_name','logo')->value('option_value');
    $sitetitle     =  \App\models\Option::where('option_name','sitename')->value('option_value');
?>
<div class="row ">
<div class="col-sm-12">
                
                    <!-- Main Logo/Brand Row Begins -->
                    <!--  Logo Image Begins  -->
                    @if($logo)
                    <div class="col-sm-3 clearfix">
                        <img class="pull-right" src="{{URL::asset('ep-content\themes\ep-admin\default1\images')}}<?php echo "/"; echo $logo; ?>" style="width: 270px;height: 123px;margin-top: -21px;" alt="User Image" />
                    </div>
                    @else
                     <div class="col-sm-3 clearfix">
                        <img class="pull-right" src="{{ URL::asset('ep-content\themes\ep-admin\default1\images\logo.png')}}" style="width: 270px;height: 123px;margin-top: -21px;" alt="User Image" />
                    </div>
                    @endif
                    <!--  Logo Image Ends  -->

                    <!--  E-Paper Brand Name Begins  -->
                    <div class="col-sm-7">
                            <p id="brand-title">{{$sitetitle}}</p>
                    </div>
                    <!--  E-Paper Brand Name Ends  -->

                <!--  Header Begins  -->
                
                    <!--  Current Date and Paper Update Date Begins  -->
                    <div id="paper-issue-date-time" class="row date-row clearfix pull-right" style="margin-top: -60px;">
                        <div class="col-md-6">
                                @yield('date')
                        </div>
                        <!---->
                        <div class="col-md-6">
                            @yield('search')
                        </div>
                    </div>
                    </div>
                    <!--  Current Date and Paper Update Date Begins  -->    
                    <!--  Company Logo and Brand To Be Displayed Here  -->
                    </div>
                <!-- Main Logo/Brand Row Begins -->


                <!--  Ui Navbar Begins  -->

                <!--  Ui Navbar Ends  -->
            </div>
            <!--  Header Ends  -->


            <!--  Pdf Viewer Area Begins  -->
             
            <section id="pdf-viewer" class="bg-black" >
                
        
            @yield('content')
        
            @yield('error')
        


               
            </section>
            <!--  Pdf Viewer Area Ends  -->

            <!--  Pagination for Pdf Viewer Area Begins  -->
            @yield('paging')
            <!--  Pagination for Pdf Viewer Area Ends  -->

             <!--  Footer Begins -->
            <footer class="font-timesroman">
                <!--  Footer Container Begins  -->
                <div class="container">
                    
                  <?php 
                     $footer = \App\models\Option::where('option_name', '=', 'footer')->first();
                     $optionValue = ($footer) ? $footer->option_value : '';
                  ?>
                    <!--  Footer Copyright Section Begins  -->
                    <div id="copright-terms-row"class="row ">
                    <div id="powered-section" class="col-sm-3 clearfix ">
                    </div>
                        <!--  Footer Power By Section  -->
                        <div id="powered-section" class="col-sm-7 clearfix ">
                            
                               {{ trans('sentence.copyright_@') }} {{date('Y')}} {{ $optionValue }} {{ trans('sentence.all_rights_reserved') }} <a href="http://www.ladybirdweb.com/">  {{ trans('sentence.powered_by_ladybird') }}
                               <img src="{{ URL::asset('ep-content/themes/ep-admin/default1/images/ladybird.png') }}" alt="Ladybird web" title="Click Here to visit Ladybird Web Solution"/>
                            </a>
                        </div>
                        <div id="powered-section" class="col-sm-2 clearfix ">
                    </div>

                    </div>
                    <!--  Footer Copyright Section Ends  -->

                </div>
                <!--  Footer Container Ends  -->
            </footer>
            <!--  Footer Ends -->

        </section>
        <!-- Main Container Ends -->

        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.js') }}
        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.date.extensions.js') }}
        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.extensions.js') }}

        @yield('FooterInclude')

    </body>
</html>
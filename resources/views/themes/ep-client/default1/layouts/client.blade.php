<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> {{ trans('sentence.ladybird_epaper') }}</title>

        <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" integrity="sha512-mSYUmp1HYZDFaVKK//63EcZq4iFWFjxSL+Z3T/aCt4IO9Cejm03q3NKKYN6pFQzY0SBOr8h+eCIAZHPXcpZaNw==" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ==" crossorigin="anonymous"></script>
        
        <!-- Custom Stylesheet -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/custom.css') }}
        <!-- Awesome Font Stylesheet -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <!-- Theme style -->
        {{ Html::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css') }}
        <style type="text/css">
            .status{ background:#3c8dbc}
            @media only screen and (max-width: 991px) {
                #right-nav{
                    list-style-type:none; 
                    display:block;
                }
                #right-nav #paper-issue-date-time{
                    margin-bottom: 1.2rem;
                }
            }
        </style>
    </head>

    <body class="status">
        <!-- Language Section -->
        <section id="page-frame" class="container">
            <nav class="navbar navbar-expand navbar-light bg-white font-timesroman">
                <?php
                    $logo =  \App\models\Option::where('option_name','logo')->value('option_value');
                    $sitetitle     =  \App\models\Option::where('option_name','sitename')->value('option_value');
                ?>
                <ul class="navbar-nav">
                    <li class="nav-item my-auto">
                        <!-- Main Logo/Brand Row Begins -->
                            <!--  Logo Image Begins  -->
                            @if($logo)
                            <a href="{{ url('/') }}" class="navbar-brand">
                                <img class="" src="{{URL::asset('ep-content\themes\ep-admin\default1\images')}}<?php echo "/"; echo $logo; ?>" style="width: 270px;height: 123px;margin-top: -21px;" alt="User Image" />
                            </a>
                            @else
                            <a href="{{ url('/') }}" class="navbar-brand">
                                <img class="" src="{{ URL::asset('ep-content\themes\ep-admin\default1\images\logo.png')}}" style="width: 270px;height: 123px;margin-top: -21px;" alt="User Image" />
                            </a>
                            @endif
                        <!--  Logo Image Ends  -->
                    </li>
                    <li class="nav-item my-auto">
                        <!--  E-Paper Brand Name Begins  -->
                        <p id="brand-title">{{$sitetitle}}</p>
                        <!--  E-Paper Brand Name Ends  -->
                    </li>
                    
                </ul>
                <ul class="navbar-nav ml-auto" id="right-nav">
                    <li class="nav-item mx-2 my-auto">
                        <!--  Current Date and Paper Update Date Begins  -->
                       <div id="paper-issue-date-time" class="" >
                            <div>
                                @yield('date')
                            </div>
                       </div>
                   </li>
                   <li class="nav-item mx-2 my-auto">
                        <div id="" class="" >
                            <div>
                                @yield('search')
                            </div>
                        </div>
                   </li>
                    <li class="nav-item my-auto dropdown">
                        <?php
                            $currentLang = Lang::getLocale().'.png';  
                         ?>
                         <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown" aria-expanded="true"><img src="{{ url('/ep-content/common/flags/'.$currentLang ) }}"></img> &nbsp;<span class="caret"></span></a>
                         <ul class="dropdown-menu">
                            <li class="nav-item"><a class="nav-link dropdown-item" href="{{ url('lang/en') }}"><img src="{{ url('/ep-content/common/flags/en.png') }}" width="20px" height="12x">&nbsp;English</a></li>
                            <li class="nav-item"><a class="nav-link dropdown-item" href="{{ url('lang/ar') }}"><img src="{{ url('/ep-content/common/flags/ar.png') }}" width="20px" height="12x">&nbsp; Arabic</a></li>
                            <li class="nav-item"><a class="nav-link dropdown-item" href="{{ url('lang/es') }}"><img src="{{ url('/ep-content/common/flags/es.png') }}" width="20px" height="12x">&nbsp; Spanish</a></li>
                            <li class="nav-item"><a class="nav-link dropdown-item" href="{{ url('lang/hi') }}"><img src="{{ url('/ep-content/common/flags/hi.png') }}" width="20px" height="12x">&nbsp;Hindi</a></li>
                         </ul>
                    </li>
                </ul>
            </nav>


        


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
        {{-- {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.js') }}
        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.date.extensions.js') }}
        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.extensions.js') }} --}}

        {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/input-mask/jquery.inputmask.js') }}
        {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/input-mask/inputmask.date.extensions.min.js') }}
        {{ HTML::script('ep-content/themes/ep-admin/default1/admin/js/plugins/input-mask/inputmask.extensions.js') }}

        

        @yield('FooterInclude')

    </body>
</html> 
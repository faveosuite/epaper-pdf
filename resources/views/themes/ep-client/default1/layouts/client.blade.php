<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> {{ trans('sentence.ladybird_epaper') }}</title>

        <!-- Bootstrap -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/bootstrap.min.css') }}

        <!-- Custom Stylesheet -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/custom.css') }}

        <!-- Awesome Font Stylesheet -->
        {{ Html::style('ep-content/themes/ep-admin/default1/css/font-awesome.min.css') }}

        <!-- Theme style -->
        {{ Html::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css') }}
    </head>
    <body>
        <!-- Language Section -->
        <section id="page-frame" class="container">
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

<div id="header" class="font-timesroman ">

<?php
    $option =  \App\models\Option::where('option_name','=','logo')->first();
    $logo   =  ($option) ? $option->option_value : null;  
?>
<div class="row ">
<div class="col-sm-12">
<?php
    $option =    \App\models\Option::where('option_name','=','uselogo')->first();
    $uselogo   =  ($option) ? $option->option_value : null;

    $option     =  \App\models\Option::where('option_name','=','sitename')->first();
    $sitetitle    =  ($option) ? $option->option_value : null;
?>
                <!-- Main Logo/Brand Row Begins -->
               
                    <!--  Logo Image Begins  -->
                    <div class="col-sm-3 clearfix">
                        <img class="pull-right" src="{{URL::asset('ep-content/uploads/media')}}<?php echo "/"; echo $logo; ?>" alt="" title=""/>
                    </div>
                    <!--  Logo Image Ends  -->
 

            <!--  Header Begins  -->
            
                <!--  Current Date and Paper Update Date Begins  -->
                <div id="paper-issue-date-time" class="row date-row clearfix pull-right">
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

        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        {{ Html::script('ep-content/themes/ep-admin/default1/js/bootstrap.min.js') }}
        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.js') }}
        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.date.extensions.js') }}
        {{ Html::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.extensions.js') }}

        @yield('FooterInclude')

    </body>
</html>
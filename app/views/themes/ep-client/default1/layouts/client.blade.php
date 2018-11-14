<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ladybird E-Paper</title>

        <!-- Bootstrap -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/bootstrap.min.css'); }}

        <!-- Custom Stylesheet -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/custom.css'); }}

        <!-- Awesome Font Stylesheet -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/font-awesome.min.css'); }}

        <!-- Theme style -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css'); }}


        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>
        <!-- Main Container Begins -->
        <section id="page-frame" class="container">

<div id="header" class="font-timesroman ">

<?php
    $option =   Option::where('option_name','=','logo')->first();
    $logo   =   $option->option_value;  
?>
<div class="row ">
<div class="col-sm-12">
<?php
    $option =   Option::where('option_name','=','uselogo')->first();
    $uselogo   =   $option->option_value;

if($uselogo!=null)
    {
        ?>
                <!-- Main Logo/Brand Row Begins -->
                
                    <!--  Logo Image Begins  -->
                    <div class="col-sm-3 clearfix">
                        <img class="pull-right" src="{{URL::asset('ep-content/uploads/media')}}<?php echo "/"; echo $logo; ?>" alt="" title=""/>
                    </div>
                    <!--  Logo Image Ends  -->
        <?php
    }   else  { 
    $option     =   Option::where('option_name','=','sitename')->first();
    $sitetitle    =   $option->option_value;
?>
                    <!--  E-Paper Brand Name Begins  -->
                    <div class="col-sm-7">
                        <!-- <img src="{{URL::asset('ep-content/themes/ep-admin/default1/images/logo.png');}}" alt="Ladybird web"/> -->
                            <p id="brand-title">{{$sitetitle}}</p>
                            <!-- <p id="brand-caption" class="text-center">Aliquam porta nisi ac mattis interdum</p> -->
                    </div>
                    <!--  E-Paper Brand Name Ends  -->

 <?php }  ?>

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
                    
                  <?php $footer = Option::where('option_name', '=', 'footer')->first(); ?>
                    <!--  Footer Copyright Section Begins  -->
                    <div id="copright-terms-row"class="row ">
                    <div id="powered-section" class="col-sm-3 clearfix ">
                    </div>
                        <!--  Footer Power By Section  -->
                        <div id="powered-section" class="col-sm-7 clearfix ">
                            
                               Copyright © {{date('Y')}}. {{$footer->option_value}} All rights reserved.<a href="http://www.ladybirdweb.com/"> Powered By Ladybird
                               <img src="{{URL::asset('ep-content/themes/ep-admin/default1/images/ladybird.png');}}" alt="Ladybird web" title="Click Here to visit Ladybird Web Solution"/>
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
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/bootstrap.min.js'); }}
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.js'); }}
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.date.extensions.js'); }}
        {{ HTML::script('ep-content/themes/ep-admin/default1/js/plugins/input-mask/jquery.inputmask.extensions.js'); }}

        @yield('FooterInclude');

    </body>
</html>
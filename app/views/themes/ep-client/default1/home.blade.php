<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ladybird E-Paper</title>

        <!-- Bootstrap -->
        {{ HTML::style('ep-content/themes/default1/css/bootstrap.min.css'); }}


        <!-- Custom Stylesheet -->
        {{ HTML::style('ep-content/themes/default1/css/custom.css'); }}

        <!-- Awesome Font Stylesheet -->
        {{ HTML::style('ep-content/themes/default1/css/font-awesome.min.css'); }}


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


            <!--  Header Begins  -->
            <div id="header" class="font-timesroman">
                <!--  Current Date and Paper Update Date Begins  -->
                <div id="paper-issue-date-time" class="row date-row clearfix">
                    <div class="col-sm-offset-5 col-sm-4 clearfix">
                        <p id="current-date" class="epaper-date pull-left">
                            <span id="current-day">Wednesday&nbsp;</span>
                            <span id="current-month">September, </span>
                            <span id="current-year">2014</span>
                            <span class="date-pipe">|</span>
                        </p>

                        <p id="paper-updated-on" class="epaper-time pull-left">
                            <span>Updated</span>
                            <span id="update-time">11:47 AM</span>
                            <span id="time-zone">IST</span>
                        </p>
                    </div>
                </div>
                <!--  Current Date and Paper Update Date Begins  -->	
                <!--  Company Logo and Brand To Be Displayed Here  -->


                <!-- Main Logo/Brand Row Begins -->
                <div class="row">
                    <!--  Logo Image Begins  -->
                    <div class="col-sm-3 clearfix">
                        <a href="#"><img class="pull-right" src="images/logo.png" alt=" " title=""/></a>
                    </div>
                    <!--  Logo Image Ends  -->

                    <!--  E-Paper Brand Name Begins  -->
                    <div class="col-sm-6">
                        <a href="">
                            <p id="brand-title">The Times New E-Paper</p>
                            <p id="brand-caption" class="text-center">Aliquam porta nisi ac mattis interdum</p>
                        </a>
                    </div>
                    <!--  E-Paper Brand Name Ends  -->
                </div>
                <!-- Main Logo/Brand Row Begins -->


                <!--  Ui Navbar Begins  -->
                <nav id="ui-buttons" class="navbar navbar-inverse" role="navigation">

                    <div class="container">
                        <div class="row">
                            <div class="col-sm-3">
                                <ul class="nav navbar-nav">
                                    <li><a href="#"><span class="fa fa-home"></span></a></li>
                                    <li><a href="#"><span class="fa fa-image"></span></a></li>
                                    <li><a href="#"><span class="fa fa-link"></span></a></li>
                                    <li><a href="#"><span class="fa fa-download"></span></a></li>
                                    <li><a href="#"><span class="fa fa-th-large"></span></a></li>
                                </ul>
                            </div>


                            <div class="col-sm-3">
                                <ul class="nav navbar-nav">
                                    <li><a href="#"><span class="fa fa-arrow-left"></span></a></li>
                                    <li id="page-number-container">
                                        <span class="pipe"></span>
                                        <input type="text" name="page-number-input" id="page-number-input" class="form-control" placeholder="001" maxLength="3">
                                        <span class="pipe"></span>
                                    </li>
                                    <li><a href="#"><span class="fa fa-arrow-right"></span></a></li>
                                    <li><a href="#"><span class="fa fa-search-minus"></span></a></li>
                                    <li><a href="#"><span class="fa fa-search-plus"></span></a></li>
                                </ul>
                            </div>

                            <div class="col-sm-3">
                                <ul class="nav navbar-nav">
                                    <li><a href="#"><span class="fa fa-bookmark"></span></a></li>
                                    <li><a href="#"><span class="fa fa-rss"></span></a></li>
                                    <li><a href="#"><span class="fa fa-share-alt"></span></a></li>
                                    <li><a href="#"><span class="fa fa-print"></span></a></li>
                                    <li><a href="#"><span class="fa fa-th-question"></span></a></li>
                                </ul>
                            </div>

                        </div>

                    </div>
                </nav>	
                <!--  Ui Navbar Ends  -->
            </div>
            <!--  Header Ends  -->


            <!--  Pdf Viewer Area Begins  -->
            <section id="pdf-viewer" class="">
                @yield('content')

            </section>
            <!--  Pdf Viewer Area Ends  -->
            @yield('paging')
            <!--  Pagination for Pdf Viewer Area Begins  -->

            <!--  Pagination for Pdf Viewer Area Ends  -->

            <!--  Advertisment panel Begins  -->
            <div class="row">
                <center>
                    <a href="#">
                        <img src="images/advertisement-lg.jpg" alt="Advertisment Panel" Title="Click here"/>
                    </a>
                </center>
            </div>
            <!--  Advertisment panel Begins  -->

            <!--  Footer Begins -->
            <footer class="font-timesroman">
                <!--  Footer Container Begins  -->
                <div class="container">
                    <!--  Footer Navigation Begins  -->
                    <div class="row">
                        <!--  Column 1 -->
                        <div class="col-sm-3">
                            <img class="footer-logo-brand" src="images/footer-brand-logo.png" alt="" title="">
                            <p>Sed rutrum placerat sagittis. Vestibulum bibendum rhoncus quam, eu aliquam libero consequat sit amet. Fusce consequat urna vitae eros fringilla, vel tempus lectus ornare.</p><br/>

                            <h4>Contact</h4>
                            <p>Marxstr. 26-28<br/>
                                12083 Melbourne, Australia
                            </p>

                            <p>
                                <strong>Phone:</strong> 82347 483 23<br/>
                                <strong>Fax:</strong> 92374 2349 577
                            </p>
                        </div>

                        <!--  Column 2 -->
                        <div class="col-sm-3">
                            <h4 class="footer-nav-title">ELEMENTRIUM NULLA</h4>
                            <ul>
                                <li><a href="#">Nullam mi justo</a></li>
                                <li><a href="#">Placerat</a></li>
                                <li><a href="#">Quisque pellentesque</a></li>
                                <li><a href="#">Consequat felis</a></li>
                                <li><a href="#">Lorem Ipsum</a></li>
                                <li><a href="#">Arcu laoreet</a></li>
                                <li><a href="#">Elementum et eleifend</a></li>
                            </ul>	
                        </div>

                        <!--  Column 3 -->
                        <div class="col-sm-3">
                            <h4 class="footer-nav-title">NULLAM NI JUSTO</h4>
                            <ul>
                                <li><a href="#">Quisque pellentesque</a></li>
                                <li><a href="#">Elementum et eleifend</a></li>
                                <li><a href="#">Lorem Ipsum</a></li>
                                <li><a href="#">Consequat felis</a></li>
                                <li><a href="#">Arcu laoreet</a></li>
                                <li><a href="#">Placerat</a></li>
                                <li><a href="#">Nullam mi justo</a></li>
                            </ul>	
                        </div>

                        <!--  Column 3 -->
                        <div class="col-sm-3">
                            <h4 class="footer-nav-title">AMENM FUGIAT</h4>
                            <ul>
                                <li><a href="#">Nullam mi justo</a></li>
                                <li><a href="#">Quisque pellentesque</a></li>
                                <li><a href="#">Lorem Ipsum</a></li>
                                <li><a href="#">Consequat felis</a></li>
                                <li><a href="#">Placerat</a></li>
                                <li><a href="#">Arcu laoreet</a></li>
                                <li><a href="#">Elementum et eleifend</a></li>
                            </ul>	
                        </div>

                    </div>
                    <!--  Footer Navigation Ends  -->


                    <!--  Footer Subscribe Field Begins  -->
                    <div class="row font-timesnewroman">
                        <div id="subscribe-container" class="col-sm-offset-4 col-sm-7">
                            <form>
                                <div class="form-group pull-left">
                                    <input type="text" name="subscribe-input" id="subscribe-input" class="form-control" placeholder="Subscribe With Us">
                                </div>
                                <button type="submit" id="subscribe-btn" class="btn btn-default pull-left"><span class="fa fa-caret-right"></span></button>
                            </form>
                        </div>
                    </div>
                    <!--  Footer Subscribe Field Ends  -->


                </div>
                <!--  Footer Container Ends  -->
            </footer>
            <!--  Footer Ends -->

        </section>
        <!-- Main Container Ends -->

        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        {{ HTML::script('ep-content/themes/default1/js/bootstrap.min.js'); }}

    </body>
</html>
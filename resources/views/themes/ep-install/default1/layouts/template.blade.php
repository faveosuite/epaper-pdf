<html>
<head>
        <meta charset="UTF-8">
        <title>ePaper Manager | Insatller</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
        <!-- bootstrap 3.0.2 -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/bootstrap.min.css'); }}
        
        <!-- font Awesome -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/font-awesome.min.css'); }}
        
        <!-- Ionicons -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/admin/css/ionicons.min.css'); }}
        
        <!-- Theme style -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/admin/css/AdminLTE.css'); }}
        
        <!-- Bootstrap time Picker -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/daterangepicker/daterangepicker-bs3.css'); }}
        <!-- daterange picker -->
        {{ HTML::style('ep-content/themes/ep-admin/default1/css/timepicker/bootstrap-timepicker.min.css'); }}
        
<style type="text/css">
a:link    {color:#000;}  /* unvisited link  */
a:visited {color:#000;}  /* visited link    */
a:hover   {color:#000;}  /* mouse over link */
a:active  {color:#000;}

</style>
<style type="text/css">
     #access2{
        float: left;
        /*position: fixed;*/
        width: 100px;
        background: #E60000;
        font-weight: bold;
        padding: 10px;
        border: 0 none;
        border-radius: 3px;
        
}
     #access1{
        float: left;
        /*position: fixed;*/
        width: 100px;
        background: #27AE60;
        font-weight: bold;
        padding: 10px;
        border: 0 none;
        border-radius: 3px;
        
}
        #access{
        float: right;
        /*position: fixed;*/
        width: 100px;
        background: #27AE60;
        font-weight: bold;
        padding: 10px;
        border: 0 none;
        border-radius: 3px;
        
}
        #inputfield{
        /*padding: 10px;*/
        border: 0 none;            
        border-radius: 3px;
        }
</style>
<style type="text/css">
  
   .ok span, .warning span, .error span {
        font-weight: bolder;
      }
      
      .ok span {
        color: green;
      }
      
      .warning span {
        color: orange;
      }
      
      .error span {
        color: red;
      }

</style>

</head>
<body class="bg-white">
             


    <div class="form-box">               
<div>

@yield('content')
</div>
  <p id="footer">&copy;2009&dash;<?php echo date('Y') ?>. <a href="http://www.ladybirdweb.com">Ladybird Web Solution</a></p>
</div>
</body>
</html>

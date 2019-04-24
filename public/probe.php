<?php
error_reporting();
 
$extensions = [
    'curl',
    'ctype',
    'imap',
    'mbstring',
//      'mcrypt',
    'openssl',
    'tokenizer',
    'zip',
    'pdo',
    'mysqli',
    'bcmath',
    'iconv',
    'XML', //for HTML email processing
    'json',
    'fileinfo',
    //'ioncube_loader_dar_5.6',
];

?>
<html>
    <head>
         <meta name="viewport" content="width=device-width">
         <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                    <title>HELPDESK</title>
                    <link href="themes/default/common/images/whitefavicon.png"  rel="shortcut icon" />
                    <img src="themes/default/common/images/whitelabel.png" alt="faveo" width="200px" height="130px">

        <!-- <link href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery.ui.css" rel="stylesheet" /> -->
        <link href="{{asset('ep-content/installer/css/load-styles.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/css.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/admin.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/setup.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/activation.css')}}" rel="stylesheet" type="text/css" />
        <!-- <link href="themes/default/common/css/style.css" rel="stylesheet" type="text/css" /> -->
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/ggpopover.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/prism.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('ep-content/installer/css/chosen.css')}}" rel="stylesheet" type="text/css" />
        <ol class="setup-steps">
         <li class="active">Server Requirements</li>     
        <li class="@yield('license')">License Agreement</li>
        <!-- <li class="@yield('environment')">Environment Test</li> -->
        <li class="@yield('database')">Database Setup</li>
        <li class="@yield('locale')">Locale Information</li>
        <li class="@yield('ready')">Ready</li>
    </ol>
        <style> 
        .setup-actions .button-primary {
        background-color: #3AA7D9;
        border-color: #3AA7D9;
   
 
    /* text-shadow: 0 -1px 1px #8a4f7f, 1px 0 1px #8a4f7f, 0 1px 1px #8a4f7f, -1px 0 1px #8a4f7f; */
        }
        .setup-content h1
        {
                color: #666!important;
        }

        .setup-actions .button {
            float: right;
            font-size: 1.25em;
            padding: .5em 1em;
            line-height: 1em;
            height: auto;
            margin-bottom:50px;
            margin-right:-6px;
        }

        .button-primary, .button-large {
            padding: 0 10px 1px;
            cursor: pointer;
            border-width: 1px;
            border-style: solid;
         
            border-radius: 3px;

        }

        body {
            text-align: center;
        }
        table {
            width:100%;
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 5px;
            text-align: left;
        }
        table.t01 tr:nth-child(even) {
            background-color: #eee;
        }
        table.t01 tr:nth-child(odd) {
            background-color:#fff;
        }
        table.t01 th {
            background-color: #71BEE3;
            color: white;
        }
        </style>
    </head>

    <body>
        <div class="setup-content">
        <div style="height: auto; width: 500; margin: auto;">
            <h1 style="text-align: center; color: #71BEE3">Faveo Probe</h1>
            <?php
            $errorCount = 0;
            // var_export(__DIR__);
            // var_export(substr(__DIR__, 0, -6));
            // exit;
            $basePath = substr(__DIR__, 0, -6);
        //   $basePath = str_replace('public/', '', __DIR__);
           // $basePath = str_replace($r, '', __DIR__);
            // var_dump($basePath.DIRECTORY_SEPARATOR.'storage');
            $storagePermission = substr(sprintf('%o', fileperms($basePath.DIRECTORY_SEPARATOR.'storage')), -3);
            $bootstrapPermission = substr(sprintf('%o', fileperms($basePath.DIRECTORY_SEPARATOR.'bootstrap')), -3);
            ?>
                  <table class="t01">
          <tr>
            <th>Directory</th>
            <th style="width:130px;">Permissions</th>
          </tr>
          <tr>
            <td>storage</td>
            <?php if ($storagePermission >= 755) {
           ?>
              <td style='color:green'><?= $storagePermission; ?></td>
            <?php
             } else {
                $errorCount =  $errorCount +1;
            ?>

              <td style='color:red'><?= $storagePermission; ?>&nbsp; (Directory should be writable by your web server or Faveo will not run. Give preferred permissions as 755 for directory and 644 for files.)</td>
            <?php
            } ?>
                  </tr>
                  <tr>
            <td>bootstrap/cache</td>
            <?php if ($bootstrapPermission >= 755) {
             ?>
              <td style='color:green'><?= $bootstrapPermission; ?></td>
            <?php
            } else {
                 $errorCount =  $errorCount +1;
                ?>
                  <td style='color:red'><?= $bootstrapPermission; ?>&nbsp; (Directory should be writable by your web server or Faveo will not run. Give preferred permissions as 755 for directory and 644 for files.)</td>
                <?php
            } ?>
          </tr>
      </table>

      <br/>
            <table class="t01">
                <tr>
                    <th>Requirements</th>
                    <th style="width:130px;">Status</th>
                </tr>
                <?php
                echo '<tr>';
                if (version_compare(phpversion(), '7.0', '>=') == 1) {
                    echo "<td>PHP Version</td>  <td style='color:green'>".phpversion().'</td>';
                } else {
                     $errorCount =  $errorCount +1;
                    echo "<td>PHP Version</td>  <td style='color:red'>".phpversion().'<p>Please upgrade PHP Version to 7.1.3 or greater version </p></td>';
                }
                echo '</tr>';
                echo '<tr>';
                $env = '../.env';
                if (!is_file($env)) {
                    echo "<td>.env file</td>  <td style='color:green'>Not found</td>";
                } else {
                    $errorCount =  $errorCount +1;
                    echo "<td>.env file</td>  <td style='color:red'>Yes Found<p>Please delete  '$env' </p></td>";
                }
                echo '</tr>';
                echo '<tr>';
                // $redirect = in_array('mod_rewrite', apache_get_modules());
                // if ($redirect) {
                //     echo "<td>Rewrite Engine (User friendly URL)</td>  <td style='color:green'>ON</td>";
                // } else {
                //     echo "<td>Rewrite Engine (User friendly URL)</td>  <td style='color:red'>OFF</td>";
                // }
                echo '</tr>';
                ?>
            </table>
            <br/>
             <table class="t01">
                <tr>
                    <th>PHP Extensions</th>
                    <th style="width:130px;">Status</th>
                    
                </tr>
                <?php
                $count =0;
                foreach ($extensions as $extension) {

                    echo '<tr>';
                    if (!extension_loaded($extension)) {
                        echo '<td>'.$extension."</td>  <td style='color:red'>Not Enabled"
                        ."<p>To enable this, please open '".php_ini_loaded_file()."' and add 'extension = ".$extension."'</p>"
                        .'</td>';
                        $errorCount =  $errorCount +1;
                    } else {
                        echo '<td>'.$extension."</td>  <td style='color:green'>Enabled</td>";
                    }
                    echo '</tr>';
                    }
                    $display = ($errorCount == 0) ? ' <input type="submit" name="submit" id="submitme" class="button-primary button button-large button-next" style="color:#FFFFFF" value="Continue">' : '<button disabled="" class="button button-large" style="float: right;">Continue</button>';
                ?>

            <tfoot>
                <tr>
                    <td style="border: 1px solid #ffffff;"> </td>
                    <td style="border: 1px solid #ffffff;">
                    <form action="{{ url('pre-license') }}" method="post"  class="border-line">
                         <input type="hidden" name="count" value="<?php echo $errorCount ;?>">
                    <p class="setup-actions step"><?= $display ?></p>                                                                                                   
                    </form>
                </td>
                </tr>
            </tfoot>
        </table>
     </div>
    </div>
                  <span class="hide" style="text-align: center;"> Copyright &copy; 2015 - <?php echo date('Y')?>. Ladybird Web Solution Pvt Ltd. All rights reserved. Powered by <a target="_blank" href="https://www.faveohelpdesk.com/">Faveo </a></span>

 </body>
        <script src="themes/default/common/js/ggpopover.js" type="text/javascript"></script>

    <script type="text/javascript">
        $('[data-toggle="popover"]').ggpopover();
    </script>
  
    <script src="{{asset('ep-content/installer/js/chosen-jquery.js')}}" type="text/javascript"></script>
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
</html>
@extends('themes.ep-install.default1.layouts.template')
@section('content')
     
<?php
  /**
   * ePaper Probe
   *
   * Copyright (c) 2014 Ladybird Web Solution.
   *
   */
  // -- Please provide valid database connection parameters ------------------------------

  define('DB_HOST', $host); // Address of your MySQL server (usually localhost)
  define('DB_USER', $username); // Username that is used to connect to the server
  define('DB_PASS', $password); // User's password
  define('DB_NAME', $databasename); // Name of the database you are connecting to

  define('PROBE_VERSION', '4.2');
  define('PROBE_FOR', 'ePaper Manager pdf 1.0 and Newer');

  define('STATUS_OK', 'ok');
  define('STATUS_WARNING', 'warning');
  define('STATUS_ERROR', 'error');

  class TestResult {
    
    var $message;
    var $status;
    
    function TestResult($message, $status = STATUS_OK) {
      $this->message = $message;
      $this->status = $status;
    }
    
  } // TestResult

?>
 <h2>Database test</h2>
<?php if(DB_HOST && DB_USER && DB_NAME) { ?>
      <ul>
<?php

  $mysqli_ok = true;

  $results = array();
  // error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);

 error_reporting(0);

  if($connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS,DB_NAME)) {
    $results[] = new TestResult('Connected to database as ' . DB_USER . '@' . DB_HOST, STATUS_OK);
    
    if(mysqli_select_db($connection,DB_NAME)) {
      $results[] = new TestResult('Database "' . DB_NAME . '" selected', STATUS_OK);
      
      $mysqli_version = mysqli_get_server_info($connection);
      
      if(version_compare($mysqli_version, '5.0') >= 0) {
        $results[] = new TestResult('MySQL version is ' . $mysqli_version, STATUS_OK);
        
       // $have_inno = check_have_inno($connection);
        
       
      } else {
        $results[] = new TestResult('Your MySQL version is ' . $mysqli_version . '. We recommend upgrading to at least MySQL5!', STATUS_ERROR);
        $mysqli_ok = false;
      } // if
    } else {
      $results[] = new TestResult('Failed to select database. MySQL said: ' . mysqli_error(), STATUS_ERROR);
      $mysqli_ok = false;
    } // if
  } else {
    $results[] = new TestResult('Failed to connect to database. MySQL said: ' . mysqli_error(), STATUS_ERROR);
    $mysqli_ok = false;
  } // if
  
  // ---------------------------------------------------
  //  Validators
  // ---------------------------------------------------
  
  foreach($results as $result) {
    print '<li class="' . $result->status . '"><span>' . $result->status . '</span> &mdash; ' . $result->message . '</li>';
  } // foreach

?>
      </ul>
<?php } else { ?>
      <p>Database test is <strong>turned off</strong>. To turn it On, please open probe.php in your favorite text editor and set DB_XXXX connection parameters in database section at the beginning of the file:</p>
      <ul>
        <li>DB_HOST &mdash; Address of your MySQL server (usually localhost)</li>
        <li>DB_USER &mdash; Username that is used to connect to the server</li>
        <li>DB_PASS &mdash; User's password</li>
        <li>DB_NAME &mdash; Name of the database you are connecting to</li>
      </ul>
      <p>Once these settings are set, probe.php will check if your database meets the system requirements.</p>
<?php $mysqli_ok = null; ?>
<?php } // if ?>

<?php if($mysqli_ok !== null) { ?>
<?php if($mysqli_ok) { ?>
      <p id="verdict" class="all_ok">OK, this system can run ePaper</p>

<h1>You're All Set</h1>

<p>Thank You</p>
{{Form::open(['url'=>route('account')])}}
<button value="prev" id="access1"><a href="{{URL::route('configuration')}}" style="text-color:black">Prev</a></button> 
<input type="submit" value="submit" id="access"><br><p><br><p>
<?php } else {  ?>
      <p id="verdict" class="not_ok">This system does not meet ePaper Manager pdf system requirements</p>
      		<button value="prev" id="access2"><a href="{{URL::route('configuration')}}" style="color:black">Back</a></button><br>
      		<h2>Legend</h2>
      <?php } // if ?>
      <div id="legend">
        <ul>
          <li class="ok"><span>ok</span> &mdash; All OK</li>
          <li class="warning"><span>warning</span> &mdash; Not a deal breaker, but it's recommended to have this installed for some features to work</li>
          <li class="error"><span>error</span> &mdash; ePaper Manager pdf require this feature and can't work without it</li>
        </ul>
      </div>
<?php } // if ?>    
<?php
  if(function_exists('date_default_timezone_set')) {
    date_default_timezone_set('GMT');
  } // if
?>
</form>
@stop
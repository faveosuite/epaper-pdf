<?php

   /**
     * Sets up DB config for testing
     * @param  string $dbUsername  mysql username
     * @param  string $dbPassword  mysql password
     * @return null
     */
    function setupConfig($dbUsername, $dbPassword,$port='',$dbengine='')
    {
        Config::set('app.env', 'development');
        Config::set('database.connections.mysql.port', '');
        Config::set('database.connections.mysql.database', null);
        Config::set('database.connections.mysql.username', $dbUsername);
        Config::set('database.connections.mysql.password', $dbPassword);
        Config::set('database.connections.mysql.engine', $dbengine);
        Config::set('database.install', 0);
    }

    /**
     * check installed
     * @return boolean
    */
    function isInstall()
    {
        $check = false;
        $env   = base_path('.env');
        if (\File::exists($env) && \Config::get('database.install') == 1) {
            $check = true;
        }
        return $check;
    }

    /**
     * Creates an empty DB with given name
     * @param string $dbName    name of the DB
     * @return null
     */
    function createDB(string $dbName)
    {
        try{
             \DB::purge('mysql');
        // removing old db
        \DB::connection('mysql')->getPdo()->exec("DROP DATABASE IF EXISTS `{$dbName}`");

        // Creating testing_db
        \DB::connection('mysql')->getPdo()->exec("CREATE DATABASE `{$dbName}`");
        //disconnecting it will remove database config from the memory so that new database name can be
        // populated
        \DB::disconnect('mysql');
        }
        catch (\Exception $e) {
            return redirect()->back()->with('fails',$e->getMessage());
        }

    }
    
    /**
    * This function return time zone name with GMT format  ex:-(GMT-11:00)Pacific/Midway
    * @return type array
    */

    function timezoneFormat(){

            $timezonesList = \App\models\Timezone::orderBy('id','ASC')->get();

            foreach ($timezonesList as $timezone) {
                $display[]=(['id'=>$timezone->id ,'name'=> '('.$timezone->location.')'.' '.$timezone->name]);
            }
            //for display
            return array_column($display,'name','id');

        }


    /**
     * return date into string format according to default timezone and format
     * @param mixed $date
     * @param string $format
     * @param string $tz
     * @return string
     */
    function epaperDate($date = "", $format = "", $tz = "", $change_tz=true)
    {
        if (!$date) {
            $date = \Carbon\Carbon::now();
        }
        if (!is_object($date)) {
            $date = carbon($date);
        }
        if (!$format || !$tz) {
            $DateTimeFormat = App\models\Option::where('option_name','date_time_format')->value('option_value');
            $TimeZone = App\models\Option::where('option_name','timezone_string')->value('option_value');
        }
        if (!$format) {
            $format = $DateTimeFormat;
        }
        if (!$tz) {
            $tz = timezone();
        }
        try {
            if($change_tz) {
                 return $date->tz($tz)->format($format);
            }
        } catch (\Exception $ex) {
            return "invalid";
        }
    }

    /**
     * get system timezone
     * @return string
     */
    function timezone()
    {
        if (\Auth::check()) {
            $auth_timezone = \Auth::user()->agent_tzone;
            if ($auth_timezone && !is_numeric($auth_timezone)) {
                return \Auth::user()->agent_tzone;
            }
        }
        $optionId = App\models\Option::where('option_name','timezone_string')->value('option_value');
        $timezoneName = App\models\Timezone::where('id',$optionId)->value('name');
        $tz     = "UTC";
        if ($timezoneName) {
            $tz = $timezoneName;
        }
        return $tz;
    }


    /**
     * get timezone name based on id 
     * @return string
     */
    function getTimezoneName($id){
        $timezoneName = App\models\Timezone::where('id',$id)->value('name');
        $name = ($timezoneName) ? $timezoneName : null;
        return $name;
    }


    /**
     * get uploaded  sepcific file url based on $newpaperDate, $fileName
     * @return string
     */
    function getFilePath($newpaperDate, $fileName){

             $fileFolder = explode('-',$newpaperDate);
             $year = $fileFolder[0];   //year is named as the folder created
             $month = $fileFolder[1];  //similarly month
             $day = $fileFolder[2];    //& day

             if(\File::exists(public_path().'/ep-content/uploads'.'/'. $year .'/'. $month .'/'. $day.'/'.$fileName) && $year && $month && $day) {
                  $fileInfo = public_path().'/ep-content/uploads'.'/'. $year .'/'. $month .'/'. $day.'/'.$fileName;
                  return $fileInfo;
                  
            }else
            {
                return 'null';
            }
    }

    /**
     * get uploaded folder based  on date
     * @return string
     */
    function getFolderPath($newpaperDate){

             $fileFolder = explode('-',$newpaperDate);
             $year = $fileFolder[0];   //year is named as the folder created
             $month = $fileFolder[1];  //similarly month
             $day = $fileFolder[2];    //& day

             if($year && $month && $day) {
                  $folder = public_path().'/ep-content/uploads'.'/'. $year .'/'. $month .'/'. $day;
                  return $folder;
                  
            }else
            {
                return 'null';
            }
    }







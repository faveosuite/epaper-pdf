<?php

use Carbon\Carbon;
use McCool\LaravelAutoPresenter\BasePresenter;

class PostPresenter extends BasePresenter {

    public function __construct(NewsPaper $resource) {
        $this->wrappedObject = $resource;
    }

    public function publishing_time() {

 //Read User timezone from database
        $results = DB::table('options')->where('option_name', 'timezone_string')->first();
        $timezone = $results->option_value;

        //Read user date time format from database
        $results1 = DB::table('options')->where('option_name', 'date_time_format')->first();

       // $datetimeformat = "";
        $datetimeformat = $results1->option_value;

        $published = $this->wrappedObject->publishing_time;

        //Convert database saved UTC time to Users time zone   
        $src_tz = new DateTimeZone('UTC');
        $dest_tz = new DateTimeZone($timezone);

        $datetime = new DateTime($published,new DateTimeZone( "UTC"));
        $datetime->setTimeZone($dest_tz);
       // $datetime->setTimeZone($dest_tz);
         
      //  $dt = new DateTime($published, $src_tz);
        //$dt->setTimeZone($dest_tz);
        return $datetime->format($datetimeformat);
    }

    public function newspaper_date() {

        //Read user date format from database
        $results = DB::table('options')->where('option_name', 'date_format')->first();

        // $dateformat = "";
        $dateformat = $results->option_value;


        $newspaperDate = $this->wrappedObject->date;
        $d1 = new DateTime($newspaperDate);
        return $d1->format($dateformat);
    }

}

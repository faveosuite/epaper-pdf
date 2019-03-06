<?php

namespace App\Http\Controllers\core;
use App\Http\Controllers\core\BaseController;
use DateTime;
use App\models\NewsPaper;
/*
 * Class: ClientController
 * Class to perform various authentication operation
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 *
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class ClientController extends BaseController {

    /**
     * listall
     *
     * @return View
     */
    public function listAll() {

        //Read User timezone from database
        //$results = DB::table('options')->where('option_name', 'timezone_string')->first();
        // $timezone = $results->option_value;
        //Get now time based on UTC
        $nowUtc = new DateTime('now', new \DateTimeZone('UTC'));

        //Select latest active & published paper
        $newspaperDate = NewsPaper::where('publishing_time', '<=', $nowUtc)->where('status', '=', 1)->max('date');

        $d1 = new DateTime($newspaperDate);
        $dateFormat = $d1->format('Y/m/d');
        //$newspaperDate='2014-12-12';
//$now=date("Y-m-d H:i:s");
        //SELECT max(DateTime) as max FROM `newspaper` where publishing_time<='$now' and status='1'
        $newspaperID = NewsPaper::where('date', '=', $newspaperDate)
                ->select('id')
                ->first();
        //Get Latest newspaper ID
        //$newspaperID = NewsPaper::where('date', '=', $newspaperDate)->get(array('id'));
        //Get newspaper pages for newspaper id 
                try{
        $newspaperPages = NewsPaperPage::where('newspaper_id', '=', $newspaperID->id)->orderBy('page_no', 'asc')->first();
                } catch (Exception $e) {
                    // echo 'Newspaper not uploaded yet wait untill first upload';
                    return Redirect::Route('notfound');
                }
                 try{
        $newspaperPages1 = NewsPaperPage::where('newspaper_id', '=', $newspaperID->id)->orderBy('page_no', 'asc')->get();
                 } catch (Exception $e) {
                    // echo 'Newspaper not uploaded yet wait untill first upload';
                    return Redirect::Route('notfound');
                }
        //$newspaperPageCount = NewsPaperPage::where('newspaper_id', '=', $newspaperID)->orderBy('page_no', 'asc')->count();
        // ->first();
        //var_dump($newspaperPages);
        // $NewsPapers = NewsPaper::all();
        //dd($NewsPaper);
        //var_dump($newspaperPageCount);
        //return View::make('themes/ep-client/default1/view', compact($newspaperPages));
        //Read website URL structure
        $results = DB::table('options')->where('option_name', '=', 'siteurl')->first();
        $siteurl = $results->option_value;
        try{
        return View::make('themes/ep-client/default1/view')->with('newspaperPages', $newspaperPages)->with('dateFormat', $dateFormat)->with('newspaperPages1', $newspaperPages1)->with('d1', $d1)->with('siteurl', $siteurl);
    }catch (Exception $e) {
        return Redirect::Route('404');
    }
    }

    /**
     * listall1
     *
     * @return View
     */
    public function listAll1() {

        //Read User timezone from database
        //$results = DB::table('options')->where('option_name', 'timezone_string')->first();
        // $timezone = $results->option_value;
        //Get now time based on UTC
        $nowUtc = new DateTime('now', new DateTimeZone('UTC'));

        $newspaper = NewsPaper::where('publishing_time', '<=', $nowUtc)->where('status', '=', 1)->max('date');

        //foreach ($price as $price1) {
        var_dump($newspaper);
        // }
        $newspaper = NewsPaper::first()
                //->max('publishing_time')
                ->where('publishing_time', '<=', $nowUtc)
                ->where('status', '=', '1')
                ->first();
        // ->first();
    }

    /**
     * list page no
     *
     * @return View
     */
    public function listPageno($year, $month, $date, $pageno) {

        //Create date from url
        $date1 = $year . "-" . $month . "-" . $date;
        //Get Current UTC time
        $nowUtc = new DateTime('now', new DateTimeZone('UTC'));
        //Check pdateif the date/Newspaper passed has crossed the publish time
        $newspaperDate = NewsPaper::where('publishing_time', '<=', $nowUtc)->where('status', '=', 1)->where('date', '=', $date1)->first();

        $d1 = new DateTime($date1);
        $dateFormat = $d1->format('Y/m/d');
        $newspaperID = NewsPaper::where('date', '=', $date1)
                ->select('id')
                ->first();
        //Get the page selected
        $newspaperPages = NewsPaperPage::where('newspaper_id', '=', $newspaperID->id)->where('page_no', '=', $pageno)->orderBy('page_no', 'asc')->first();
        //Get all the page no of this date
        $newspaperPages1 = NewsPaperPage::where('newspaper_id', '=', $newspaperID->id)->orderBy('page_no', 'asc')->get();

        //Read website URL structure
        $results = DB::table('options')->where('option_name', '=', 'siteurl')->first();
        $siteurl = $results->option_value;


//Create View
        try{
        return View::make('themes/ep-client/default1/view')->with('newspaperPages', $newspaperPages)->with('d1', $d1)->with('dateFormat', $dateFormat)->with('newspaperPages1', $newspaperPages1)->with('siteurl', $siteurl);
    
    }catch (Exception $e) {
        return Redirect::Route('404');
    }
    }

    /**
     * change2ymd
     *
     * @return View
     */
    //Function to store the date in MySQL date format
    public function change2ymd($date) { //input format: d-m-y
        $dtmp = explode("/", $date);
        $dadate = mktime(0, 0, 0, $dtmp[1], $dtmp[0], $dtmp[2]);
        return date("Y-m-d", $dadate);
    }

    //Change the time to UTC before saving to database

    /**
     * search
     *
     * @return View
     */
    public function search() {

        $data = Input::all();
        $rules = array(
            'datepicker' => 'required',
        );

        //Convert date timezone to UTC
        //Check if this date record exist and publish time is passed
        //Retrive the records for the date
        $validator = Validator::make($data, $rules);
        if ($validator->passes()) {
            //Convert the date to MySql format        
            $datepicker1 = $this->change2ymd(Input::get('datepicker'));

            //Get now time based on UTC
            $nowUtc = new DateTime('now', new DateTimeZone('UTC'));

            //Check if the date/Newspaper passed has crossed the publish time
            $newspaperDate = NewsPaper::where('publishing_time', '<=', $nowUtc)->where('status', '=', 1)->where('date', '=', $datepicker1)->first();
//var_dump($newspaperDate);
            try{   
            $newspaper = NewsPaper::find($newspaperDate->id);
            } catch (Exception $e) {
                    return Redirect::Route('notfound');
                }

            $d1 = new DateTime($newspaperDate->date);
            $dateFormat = $d1->format('Y/m/d');
            $newspaperID = NewsPaper::where('date', '=', $d1)
                    ->select('id')
                    ->first();

            //Get the page selected
            $newspaperPages = NewsPaperPage::where('newspaper_id', '=', $newspaperID->id)->orderBy('page_no', 'asc')->first();
            //Get all the page no of this date
            $newspaperPages1 = NewsPaperPage::where('newspaper_id', '=', $newspaperDate->id)->orderBy('page_no', 'asc')->get();
//Read website URL structure
            $results = DB::table('options')->where('option_name', '=', 'siteurl')->first();
            $siteurl = $results->option_value;


//Create View
            try {
                return View::make('themes/ep-client/default1/view')->with('d1', $d1)->with('dateFormat', $dateFormat)->with('newspaperPages', $newspaperPages)->with('newspaperPages1', $newspaperPages1)->with('siteurl', $siteurl);
            } catch (Exception $e) {
     
            return Redirect::Route('notfound');
            }
            
        }
    }


   /*
    |NewspaperNotFound Error Page
    |
    |This will be loaded probably when the above functions will output an error
    |
    */
    public function NewspaperNotFound() {
        return View::make('themes/ep-client/default1/NewspaperNotfound');
    }
}

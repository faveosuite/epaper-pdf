<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Class: NewspaperController
 * Class to perform various Newspaper operations
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class NewspaperController extends BaseController {

    /**
     * get listAll
     *
     * @return View
     */
    public function listAll() {
        $NewsPapers = NewsPaper::all();
        try {
            return View::make('themes/ep-admin/default1/newspaper/list', array('table' => 'Foo',))->with('NewsPapers', $NewsPapers);
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/newspaper/list', array('table' => 'Foo',))->with('NewsPapers', $NewsPapers);
        }
    }

    /**
     * get listAjax
     *
     * This method is used to get the Newspaper lists data
     *
     *
     * @return View
     */
    public function listAjax() {
        return Datatable::collection(NewsPaper::all(array('id', 'date', 'no_of_pages')))
                        ->showColumns('id', 'date', 'no_of_pages')
                        ->addColumn('Add', function($model) {
                            return '<a href=../newspaperpage/add/' . $model->id . ' class="btn btn-success btn-flat">Add Page</a>&nbsp;<a href=../newspaper/edit/' . $model->id . ' class="btn btn-warning btn-flat">Edit</a>&nbsp;<a href=../newspaper/delete/' . $model->id . ' class="btn btn-danger btn-flat">Delete</a>&nbsp;<a href=../newspaperpage/list/' . $model->id . ' class="btn btn-info btn-flat">Manage</a>';
                        })
                        ->searchColumns('date')
                        ->orderColumns('date', 'id')
                        ->make();
    }

    /**
     *  get add
     *
     * @return View
     */
    public function add() {
        $options = Option::all();
        try {
            return View::make('themes/ep-admin/default1/newspaper/add', compact('options'), compact('date'));
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/newspaper/add', compact('options'));
        }
    }

    /**
     * post Add
     *
     * @return View
     */
    public function saveAdd() {
        // date format from database
        $results = DB::table('options')->where('option_name', '=', 'date_format')->first();
        $date = $results->option_value;
        // datetime format from database
        $results = DB::table('options')->where('option_name', '=', 'date_time_format')->first();
        $datetime = $results->option_value;
        // checking from validation
        $data = Input::all();
        $rules = array(
            'NewspaperDate' => array('required', 'date_format:"' . $date . '"'),
            //'NewspaperDate' => 'required|date_format:"'.$date.'"',
            'PublishDate' => array('required', 'date_format:"' . $datetime . '"'),
            'NoOfPages' => 'required|integer|min:1'
        );
        $validator = Validator::make($data, $rules);
        // if validation fails
        if ($validator->fails()) {
            try {
                return Redirect::route('newspaperadd')->with('fails', 'Unable to Add')->withErrors($validator);
            } catch (Exception $e) {
                return Redirect::route('400');
            }
        }
        //  if validation succeed
        else {
            try {
                $newspaper = new NewsPaper;
                $newspaper->date = $this->change2ymd(Input::get('NewspaperDate'));
                $newspaper->publishing_time = $this->change2utc($this->change2ymdhm(Input::get('PublishDate')));
                $newspaper->no_of_pages = Input::get('NoOfPages');
                $newspaper->status = Input::get('Status');

                $date = NewsPaper::where('date', '=', $newspaper->date)->first(); //check if date is exits in to database
                if (!$date) {
                    $newspaper->save();
                    return Redirect::route('newspaperadd')->with('success', 'Newspaper Added Successfully');
                } else {
                    return Redirect::route('newspaperadd')->with('fails', 'Date already exits');
                }
                // return Redirect::route('newspaperadd')->with('success','Added Successfully');
            } catch (Exception $e) {
                return Redirect::route('newspaperadd')->with('fails', 'Please Enter a valid Date');
            }
        }
    }

    /**
     * get edit
     *
     * @return View
     */
    public function edit(NewsPaper $newspaperID) {
        $options = Option::all();
        try {
            return View::make('themes/ep-admin/default1/newspaper/edit', compact('newspaperID'), compact('options'));
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/newspaper/edit', compact('newspaperID'));
        }
    }

    /**
     * post Edit
     *
     * @return View
     */
    public function doEdit() {
        // get date format from  database
        $results = DB::table('options')->where('option_name', '=', 'date_format')->first();
        $date = $results->option_value;
        // get datetime fromat from dataabase
        $results = DB::table('options')->where('option_name', '=', 'date_time_format')->first();
        $datetime = $results->option_value;
        // checking for validation
        $data = Input::all();
        $rules = array(
            'NewspaperID' => 'required',
            'NewspaperDate' => array('required', 'date_format:"' . $date . '"'),
            'NoOfPages' => 'required|integer|between:1,100',
            'PublishDate' => array('required', 'date_format:"' . $datetime . '"'),
            'Status' => 'required|min:0|max:1'
        );
        // if validation fails
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            try {
                return Redirect::route('newspaperedit', Input::get('NewspaperID'))->withErrors($validator)->with('fails', ' Please Check the fields');
            } catch (Exception $e) {
                return Redirect::route('newspaperedit', Input::get('NewspaperID'))->withErrors($validator)->with('fails', ' Please Check the fields');
            }
        }
        // if validation succeed
        else {
            try {
                $newspaper = NewsPaper::find(Input::get('NewspaperID'));
                $newspaper->date = $this->change3ymd(Input::get('NewspaperDate'));
                $newspaper->publishing_time = $this->change2utc($this->change2ymdhm(Input::get('PublishDate')));
                $newspaper->no_of_pages = Input::get('NoOfPages');
                $newspaper->status = Input::get('Status');
                $newspaper->save();
                return Redirect::route('newspaperedit', Input::get('NewspaperID'))->with('success', 'Updated Successfully');
            } catch (Exception $e) {
                return Redirect::route('newspaperedit', Input::get('NewspaperID'))->with('fails', 'Invalid Date fields');
            }
        }
    }

    /**
     * get delete
     *
     * @return View
     */
    public function delete(NewsPaper $newspaperID) {
        try {
            return View::make('themes/ep-admin/default1/newspaper/delete', compact('newspaperID'));
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/newspaper/delete', compact('newspaperID'));
        }
    }

    /**
     * post delete
     *
     * @return View
     */
    public function dodelete() {
        $validator = Validator::make(Input::All(), array());
        if ($validator->passes()) {
            try {
                $newspaper = NewsPaper::findOrFail(Input::get('id'));
                $newspaper->delete();
                return Redirect::route('npl')->with('success', 'success');
            } catch (Exception $e) {
                return Redirect::route('npl')->with('fails', 'first files are needed to be deleted');
                // return Redirect::route('404')->with('message', 'fail');
            }
        }
    }

    // public function change2ymd($date) { 
    //     $results = DB::table('options')->where('option_name','=' ,'date_format')->first();
    //     $datetime = $results->option_value;
    //     if($datetime=='d/m/Y')
    //     {
    //     $dadate = mktime(0, 0, 0, $dtmp[2], $dtmp[1], $dtmp[0]);
    //     return date("Y-m-d", $dadate);    
    //     }
    //     elseif($datetime=='m/d/Y')
    //     {
    //     $dadate = mktime(0, 0, 0, $dtmp[1], $dtmp[2], $dtmp[0]);
    //     return date("Y-m-d", $dadate);
    //     }
    //     elseif($datetime=='Y/m/d') 
    //     {
    //     $dadate = mktime(0, 0, 0, $dtmp[2], $dtmp[0], $dtmp[1]);
    //     return date("Y-m-d", $dadate);   
    //     }
    // }

    /**
     * function  change3ymd
     *
     *  function to change dateformat for newspaper edit
     *
     * @return View
     */
    public function change3ymd($date) {
        $results = DB::table('options')->where('option_name', '=', 'date_format')->first();
        $datetime = $results->option_value;
        $format = $datetime;
        $Date = DateTime::createFromFormat($format, $date);
        return $Date->format('Y-m-d');
    }

    /**
     * function change2ymd
     *
     *  function to change date format for newspaper add
     *
     * @return View
     */
    public function change2ymd($date) {
        $dtmp = explode("/", $date);
        $dadate = mktime(0, 0, 0, $dtmp[1], $dtmp[0], $dtmp[2]);
        return date("Y-m-d", $dadate);
    }

    /**
     * function change2ymdhm
     *
     * function to change datetime format for add and edit
     *
     * @return View
     */
    public function change2ymdhm($date) {
        $results = DB::table('options')->where('option_name', '=', 'date_time_format')->first();
        $datetime = $results->option_value;
        $format = $datetime;
        $publishDate = DateTime::createFromFormat($format, $date);
        return $publishDate->format('Y-m-d H:i');
    }

    /**
     * function change2utc
     *
     *  function to change datetime format  to utc
     *
     * @return View
     */
    public function change2utc($date) { //input format: d-m-y
        $original_datetime = $date; //'04/01/2013 03:08 PM';
        //Read Users Time Zone
        // This needs to be changed, need to read user time zone from the database options table and not from Laravel config file
        //Read time zone from Laravel config file
        //  $original_timezone = new DateTimeZone(Config::get('app.timezone'));
        // Read User time zone from database
        $results = DB::table('options')->where('option_name', '=', 'timezone_string')->first();
        $original_timezone = $results->option_value;

        // Instantiate the DateTime object, setting it's date, time and time zone.
        $datetime = new DateTime($original_datetime, new DateTimeZone($original_timezone));

        // Set the DateTime object's time zone to convert the time appropriately.
        $target_timezone = new DateTimeZone('UTC');
        $datetime->setTimeZone($target_timezone);

        // Outputs a date/time string based on the time zone you've set on the object.
        return $datetime->format('Y-m-d H:i:s');
    }

}

<?php

namespace App\Http\Controllers\core;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Controllers\core\BaseController;
use App\models\NewsPaper;
use App\models\Option;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Redirect;
use Illuminate\Http\Request;
use Carbon\Carbon;
Use File;

/**
 * Class: NewspaperController
 * Class to perform various Newspaper operations
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class NewspaperController extends BaseController {


    public function __construct(){

    $this->middleware('auth');    
    $this->middleware('admin');

    }

    /**
     * get listAll
     *
     * @return View
     */
    public function listAll() {
       
        $NewsPapers = NewsPaper::all();
        try {
             return view('themes/ep-admin/default1/newspaper/list',compact('NewsPapers'));
            }
        catch (Exception $e) {
            return 'Not found';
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

            return \DataTables::Collection(NewsPaper::all(array('id', 'date', 'no_of_pages')))
        
                    ->addColumn('id', function($model) {
                        return '<span>'. $model->id .'</span>';   
                    })
                    ->addColumn('date', function($model){
                        $time = strtotime($model->date);
                        $new_date_format = date('d-m-Y', $time);
                        return '<span>'. $new_date_format  .'</span>';
                    })
                    ->addColumn('no_of_pages', function($model) {
                        return '<span>' . $model->no_of_pages . '</span>';                
                    })
                    ->addColumn('action', function($model) {
                                
                        $add    ='<a href=../newspaperpage/add/' . $model->id . ' class="btn btn-success btn-flat">'. trans('sentence.add_page') .'</a>&nbsp;&nbsp;&nbsp;';
                        $edit   ='<a href=../newspaper/edit/' . $model->id . ' class="btn btn-warning btn-flat">'. trans('sentence.edit') .'</a>&nbsp;&nbsp;&nbsp;';
                        $delete = '<a href=../newspaper/delete/' . $model->id . ' class="btn btn-danger btn-flat">'.trans('sentence.delete') .'</a>&nbsp;&nbsp;&nbsp;';
                        $manage = '<a href=../newspaperpage/list/' . $model->id . ' class="btn btn-info btn-flat">'. trans('sentence.manage') .'</a>&nbsp;&nbsp;&nbsp;';
                        return $add.$edit.$delete.$manage;
                    })
                    ->rawColumns(['id', 'date', 'no_of_pages', 'action'])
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
            return view('themes/ep-admin/default1/newspaper/add', compact('options'));
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/newspaper/add', compact('options'));
        }
    }

    /**
     * post Add
     *
     * @return View
     */
    public function saveAdd(Request $request) {
        //dd($request->all());
            try {
                $request->validate([
                  'NewspaperDate' => 'required',
                  'NoOfPages' => 'required',
                  'PublishDate'=>'required',
                  'Status' => 'required'
                ]);
                $newspaper = new NewsPaper;
                $date =  date("Y-m-d", strtotime($request->NewspaperDate));
                $publishedDate = date("Y-m-d", strtotime($request->PublishDate));
                $findNewsPaperCount = NewsPaper::where('date', '=', $date)->where('status', '=', 1)->count();
                if($findNewsPaperCount > 0){
                    return Redirect::route('npl')->with('fails',trans('sentence.cannot_add_two_newspaper_on_same_date'));
                }
                $newspaper->date = $date;
                $newspaper->publishing_time = $publishedDate;
                $newspaper->no_of_pages = $request->NoOfPages;
                $newspaper->status = $request->Status;
                $newspaper->save();
                //return Redirect::route('newspaperadd')->with('success','Added Successfully');
                 return Redirect::route('npl')->with('success',trans('sentence.added_successfully'));
            } catch (Exception $e) {
                return redirect()->back()->with('fails', $e->getMessage());
            }
        }

    /**
     * get edit
     *
     * @return View
     */
    public function edit(NewsPaper $newspaperID) {
        
        try {
            return view('themes/ep-admin/default1/newspaper/edit', compact('newspaperID'));
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/newspaper/edit', compact('newspaperID'));
        }
    }

    /**
     * post Edit
     *
     * @return View
     */
    public function doEdit(Request $request) {
        // dd($request->all());
            try {
                $request->validate([
                  'date' => 'required',
                  'no_of_pages' => 'required',
                  'publishing_time'=>'required',
                  'status' => 'required'
                ]);
                $NewspaperID = $request->NewspaperID;
                $newspaper = NewsPaper::find($NewspaperID);
                $newspaper->fill($request->except('date','publishing_time'))->save();
                $date =  date("Y-m-d", strtotime($request->date));
                $publishedDate = date("Y-m-d", strtotime($request->publishing_time));
                $findNewsPaperCount = NewsPaper::where('date', '=', $date)->where('status', '=', 1)->count();
                if($findNewsPaperCount > 0){
                    return Redirect::route('npl')->with('fails',trans('sentence.cannot_add_two_newspaper_on_same_date'));
                }
                NewsPaper::where('id', $NewspaperID)->Update([ 'date'=> $date, 'publishing_time' => $publishedDate ]);
                
                return Redirect::route('npl', $NewspaperID)->with('success', trans('sentence.updated_successfully'));

                // 500 error with this code -> Input::get('NewspaperID')
                // return Redirect::route('npl', Input::get('NewspaperID'))->with('success', trans('sentence.updated_successfully'));
            } catch (Exception $e) 
            {
                $NewspaperID = $request->NewspaperID;
                return Redirect::route('newspaperedit', $NewspaperID)->with('fails', trans('sentence.invalid_date_fields'));

                // 500 error with this code -> Input::get('NewspaperID')
                // return Redirect::route('newspaperedit', Input::get('NewspaperID'))->with('fails', trans('sentence.invalid_date_fields'));
            }
    }

    /**
     * get delete
     *
     * @return View
     */
    public function delete(NewsPaper $newspaperID) {
        try {
            return view('themes/ep-admin/default1/newspaper/delete', compact('newspaperID'));
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/newspaper/delete', compact('newspaperID'));
        }
    }

    /**
     * post delete
     *
     * @return View
     */
    public function dodelete(Request $request) {
        // dd($request->all());
        $validator = Validator::make($request->all(), array());
        // $validator = Validator::make(Input::All(), array());
        if ($validator->passes()) {
            try {
                $newspaper = NewsPaper::findOrFail($request->id);
                $newspaperDate =  $newspaper->date;
                $folderPath =getFolderPath($newspaperDate);
                if($folderPath && $folderPath != null){
                    File::deleteDirectory($folderPath);
                }
                $newspaper->delete();
                return Redirect::route('npl')->with('success', trans('sentence.deleted_successfully'));
            } catch (Exception $e) {
                return Redirect::route('npl')->with('fails', trans('sentence.first_files_are_needed_to_be_deleted'));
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

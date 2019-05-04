<?php

namespace App\Http\Controllers\core;
use App\Http\Controllers\core\BaseController;
use App\models\Option;
use App\models\Timezone;
use App\models\DateTimeFormat;
Use App\User;
use Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\core\BaseController as  NewBaseController ;

/**
 * Class: SettingsController
 * Class to perform various authentication operation
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class SettingController extends NewBaseController {

    public function __construct(){

    $this->middleware('auth');    
    $this->middleware('admin');

    }

    /**
     * get generalEdit
     *
     * @return View
     */
    public function generalEdit() {
        try {
                 $options = Option::all();
                 $timezones = timezoneFormat();
                 $TimezoneModel = Option::where('option_name','timezone_string')->select('option_value')->first();
                 $selectedTimezone = Timezone::where('id', $TimezoneModel->option_value)->value('id');
                 $date_time_format = Option::where('option_name','date_time_format')->value('option_value');

                 return view('themes/ep-admin/default1/settings/general', compact('options','timezones','selectedTimezone','date_time_format'));
            }catch (Exception $e) {
                 return Redirect::route('401');
                }
    }

    /**
     * post generalupdate
     *
     * @return View
     */
    public function generalupdate(Request $request) {
        $data = $request->all();
        $rules = [
            'admin_email'      => 'required',
            'timezone_string'  => 'required',
            'sitename'         => 'required',
            'sitedescription'  => 'required',
            'date_time_format' => 'required',
            'footer'           => 'required',
        ];
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            try {
                return Redirect::action('SettingController@generalEdit')->withErrors($validator)->withInput()->with('fails', 'Unable to update check all the input fields');
            } catch (Exception $e) {
                return Redirect::route('400');
            }
        } else {
             
            $options = Option::where('option_name','admin_email')->update(['option_value' =>$request->admin_email]);
            $options = Option::where('option_name','timezone_string')->update(['option_value' =>$request->timezone_string]);
            $options = Option::where('option_name','sitename')->update(['option_value' =>$request->sitename]);
            $options = Option::where('option_name','sitedescription')->update(['option_value' =>$request->sitedescription]);
            $options = Option::where('option_name','date_time_format')->update(['option_value' =>$request->date_time_format]);
            $options = Option::where('option_name','footer')->update(['option_value' =>$request->footer]);
           //User model timezone update & date timeformat update
            $authId = Auth::user()->id;
            User::where('id',$authId)->update(['agent_tzone' => $request->timezone_string,'date_time_format' =>$request->date_time_format]);
        



            // /*-----------------------------------------------
            //  |  SMTP Configuration
            //  |-----------------------------------------------  
            //  |   The SMPT data are requested by the admin to 
            //  |   mail or any other emailing techniques required
            //  |  
            //  |  
            //  */

            // $port=Input::get('port');
            // $host=Input::get('host');
            // $encryption=Input::get('encryption');
            // $username=Input::get('username');
            // $password=Input::get('password');
            // // use port
            // $port = Option::find('19');
            // $port->option_value = Input::get('port');
            // $port->save();
            // // use host
            // $host = Option::find('20');
            // $host->option_value = Input::get('host');
            // $host->save();
            // // use host
            // $encryption = Option::find('21');
            // $encryption->option_value = Input::get('encryption');
            // $encryption->save();
            // // use host
            // $username = Option::find('22');
            // $username->option_value = Input::get('username');
            // $username->save();
            // // use host
            // $password = Option::find('23');
            // $password->option_value = Input::get('password');
            // $password->save();



            // /*-----------------------------------------------
            //  |  Logo File Upload
            //  |-----------------------------------------------  
            //  |   Logo file path  is set to upload the  logo 
            //  |   and save the logo name in the database
            //  |   and further logo name in requested from 
            //  |   database  
            //  |  
            //  */
            // if((Input::file('file'))!=null)
            // {
            // //Upload path is stored in a variable                
            // $upload_path= '../../../../public/ep-content/uploads/';                     
            // // $upload_path= '/uploads';                     
            // //moving the uploaded pdf file in the uploads/year/month/day directory    
            // $suc=Input::file('file')->move(__DIR__.'../../../../public/ep-content/uploads/media/',Input::file('file')->getClientOriginalName());

            // $options = Option::find('26');
            // $options->option_value=Input::file('file')->getClientOriginalName();
            // $options->save();
            // }


            try {
                return Redirect::route('settings')->with('success', 'Updated Successfully');
            } catch (Exception $e) {
                return Redirect::action('SettingController@generalEdit')->with('success', 'Updated Successfully');
            }
        }
    }

    /**
     * post generalupdate
     *
     * @return string
     */
    public static function port()  
    {
        $port=Option::where('option_name','=','port')->first();
        $portvalue=$port->option_value;

        return $portvalue;
    }
 
    /**
     * post generalupdate
     *
     * @return string
     */
    public static function host()  
    {
        $host=Option::where('option_name','=','host')->first();
        $hostvalue=$host->option_value;

        return $hostvalue;
    }

    /**
     * post generalupdate
     *
     * @return string
     */
        public static function username()  
    {
        $username=Option::where('option_name','=','username')->first();
        $uservalue=$username->option_value;

        return $uservalue;
    }

    /**
     * post generalupdate
     *
     * @return string
     */
        public static function password()  
    {
        $password=Option::where('option_name','=','password')->first();
        $passvalue=$password->option_value;

        return $passvalue;
    }

    /**
     * post generalupdate
     *
     * @return string
     */
        public static function encryption()  
    {
        $encryption=Option::where('option_name','=','encryption')->first();
        $encryptvalue=$encryption->option_value;

        return $encryptvalue;
    }


}

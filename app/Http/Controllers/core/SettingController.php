<?php

namespace App\Http\Controllers\core;
use App\Http\Controllers\core\BaseController;
use App\models\Option;
use Auth;
use Illuminate\Support\Facades\Redirect;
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

        $options = Option::all();
        //if (Auth::check()) {
            // if (Auth::user()->authority == "admin") {
                try {
                    return view('themes/ep-admin/default1/settings/general', compact('options'));
                } catch (Exception $e) {
                    return Redirect::route('401');
                }
            // }
        //}
        return Redirect::route('401');
    }

    /**
     * post generalupdate
     *
     * @return View
     */
    public function generalupdate() {

        $data = Input::all();
        $rules = array(
            'sitename'              => 'required',
            'sitedescription'       => 'required',
            // 'home' => 'required',
            // 'siteurl' => 'required',
            'adminemail'            => 'required',
            'timezonestring'        => 'required',
            'dateformat'            => 'required',
            'datetimeformat'        => 'required',
            'startofweek'           => 'required',
            'port'                  => 'required',
            'host'                  => 'required',
            'encryption'            => 'required',
            'username'              => 'required',
            'password'              => 'required',
            'footer'                => 'required',
            'file'                  => 'mimes:png',
            'uselogo'               =>  ''
        );
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            try {
                return Redirect::action('SettingController@generalEdit')->withErrors($validator)->withInput()->with('fails', 'Unable to update check all the input fields');
            } catch (Exception $e) {
                return Redirect::route('400');
            }
        } else {
            $sitename = Option::find('5');
            $sitename->option_value = Input::get('sitename');
            $sitename->save();

            $sitedescription = Option::find('6');
            $sitedescription->option_value = Input::get('sitedescription');
            $sitedescription->save();


            $adminemail = Option::find('7');
            $adminemail->option_value = Input::get('adminemail');
            $adminemail->save();

            $timezonestring = Option::find('14');
            $timezonestring->option_value = Input::get('timezonestring');
            $timezonestring->save();

            $dateformat = Option::find('2');
            $dateformat->option_value = Input::get('dateformat');
            $dateformat->save();

            $datetimeformat = Option::find('4');
            $datetimeformat->option_value = Input::get('datetimeformat');
            $datetimeformat->save();

            $startofweek = Option::find('17');
            $startofweek->option_value = Input::get('startofweek');
            $startofweek->save();
            
            $footer = Option::find('24');
            $footer->option_value = Input::get('footer');
            $footer->save();

            // use logo
            $uselogo = Option::find('25');
            $uselogo->option_value = Input::get('uselogo');
            $uselogo->save();

            /*-----------------------------------------------
             |  SMTP Configuration
             |-----------------------------------------------  
             |   The SMPT data are requested by the admin to 
             |   mail or any other emailing techniques required
             |  
             |  
             */

            $port=Input::get('port');
            $host=Input::get('host');
            $encryption=Input::get('encryption');
            $username=Input::get('username');
            $password=Input::get('password');
            // use port
            $port = Option::find('19');
            $port->option_value = Input::get('port');
            $port->save();
            // use host
            $host = Option::find('20');
            $host->option_value = Input::get('host');
            $host->save();
            // use host
            $encryption = Option::find('21');
            $encryption->option_value = Input::get('encryption');
            $encryption->save();
            // use host
            $username = Option::find('22');
            $username->option_value = Input::get('username');
            $username->save();
            // use host
            $password = Option::find('23');
            $password->option_value = Input::get('password');
            $password->save();



            /*-----------------------------------------------
             |  Logo File Upload
             |-----------------------------------------------  
             |   Logo file path  is set to upload the  logo 
             |   and save the logo name in the database
             |   and further logo name in requested from 
             |   database  
             |  
             */
            if((Input::file('file'))!=null)
            {
            //Upload path is stored in a variable                
            $upload_path= '../../../../public/ep-content/uploads/';                     
            // $upload_path= '/uploads';                     
            //moving the uploaded pdf file in the uploads/year/month/day directory    
            $suc=Input::file('file')->move(__DIR__.'../../../../public/ep-content/uploads/media/',Input::file('file')->getClientOriginalName());

            $options = Option::find('26');
            $options->option_value=Input::file('file')->getClientOriginalName();
            $options->save();
            }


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

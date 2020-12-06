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
use Exception;
use File;
use App\Http\Requests\Settings\SettingsRequest;
use App\Http\Controllers\core\BaseController as  NewBaseController ;
use App\models\MailSetting;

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
                 $logo = ( Option::where('option_name','logo')->value('option_value')) ? Option::where('option_name','logo')->value('option_value') : null;

                 return view('themes/ep-admin/default1/settings/general', compact('options','timezones','selectedTimezone','date_time_format','logo'));
            }catch (Exception $e) {
                 return Redirect::route('401');
                }
    }

    /**
     * post generalupdate
     *
     * @return View
     */
    public function generalupdate(SettingsRequest $request) {
        
        try {
                $options = Option::where('option_name','admin_email')->update(['option_value' =>$request->admin_email]);
                $options = Option::where('option_name','timezone_string')->update(['option_value' =>$request->timezone_string]);
                $options = Option::where('option_name','sitename')->update(['option_value' =>$request->sitename]);
                $options = Option::where('option_name','sitedescription')->update(['option_value' =>$request->sitedescription]);
                $options = Option::where('option_name','date_time_format')->update(['option_value' =>$request->date_time_format]);
                $options = Option::where('option_name','footer')->update(['option_value' =>$request->footer]);
                //User model timezone update
                $authId = Auth::user()->id;
                User::where('id',$authId)->update(['agent_tzone' => $request->timezone_string]);

                if($request->hasFile('file')){
                    $image = $request->file('file');
                    $name =  $image->getClientOriginalName();
                    $destinationPath = public_path('/ep-content/themes/ep-admin/default1/images');
                    $image->move($destinationPath, $name);
                    $options = Option::Create(['option_name' =>'logo','option_value' => $name]);
                    $optionDelete = Option::where('option_name','logo')->delete();
                    $options = Option::Create(['option_name' =>'logo','option_value' => $name]);
                }

                    /*-----------------------------------------------
                     |  SMTP Configuration
                     |-----------------------------------------------  
                     |   The SMPT data are requested by the admin to 
                     |   mail or any other emailing techniques required
                     |  
                     |  
                     */
                    (Option::where('option_name', '=', 'mail_username')->count() > 0) ? (Option::where('option_name','mail_username')->update(['option_value' =>$request['username']])) : (Option::Create(['option_name' =>'mail_username','option_value' => $request['username']]));
                    (Option::where('option_name', '=', 'mail_password')->count() > 0) ? (Option::where('option_name','mail_password')->update(['option_value' =>$request['password']])) : (Option::Create(['option_name' =>'mail_password','option_value' => $request['password']]));
                    (Option::where('option_name', '=', 'mail_port')->count() > 0) ? (Option::where('option_name','mail_port')->update(['option_value' =>$request['port']])) : (Option::Create(['option_name' =>'mail_port','option_value' => $request['port']]));
                    (Option::where('option_name', '=', 'mail_host')->count() > 0) ? (Option::where('option_name','mail_host')->update(['option_value' =>$request['host']])) : (Option::Create(['option_name' =>'mail_host','option_value' => $request['host']]));
                    (Option::where('option_name', '=', 'mail_encryption')->count() > 0) ? (Option::where('option_name','mail_encryption')->update(['option_value' =>$request['encryption']])) : (Option::Create(['option_name' =>'mail_encryption','option_value' => $request['encryption']]));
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
                    return Redirect::route('settings')->with('success', trans('sentence.updated_successfully'));
            }catch(Exception $ex){
                    return redirect()->back()->with('fails', $ex->getMessage()); 
            }           
    }
        

    /**
     * Delete logo
     *
     * @return string
     */
    public static function deleteLogo($name)  
    {
      try {
            $image_path = public_path().'/ep-content/themes/ep-admin/default1/images/'.$name;
            if(File::exists($image_path)){
                unlink($image_path);
            }
            $option = Option::where([ ['option_name','logo'], ['option_value', $name] ])->delete();
            return Redirect::route('settings')->with('success', trans('sentence.deleted_successfully'));
      } catch (Exception $ex) {
            return redirect()->back()->with('fails', $ex->getMessage());   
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

<?php

namespace App\Http\Controllers\core;
use  App\Http\Controllers\core\BaseController;

/**
 * Class: InstallController
 * Class to perform various insstall operation
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class InstallController extends BaseController {

    /**
     * validating licence agreement
     */
    public function licence() {
        return View::make('themes/ep-install/default1/display/view1');
    }

    public function licencecheck() {
        $accept = (Input::has('accept1')) ? true : false;
        if ($accept == 'accept') {
            return Redirect::intended('/step2');
        } else {
            return Redirect::route('licence')->with('fails', 'Failed! first accept the licence agreeement');
        }
    }

    /**
     * checking prerequisites
     */
    public function prerequisites() {
        return View::make('themes/ep-install/default1/display/view2');
    }

    public function prerequisitescheck() {
        return Redirect::route('localization');
    }

    /**
     * Localization
     */
    public function localization() {
        return View::make('themes/ep-install/default1/display/view3');
    }

    public function localizationcheck() {

        Session::put('language', Input::get('language'));
        Session::put('timezone', Input::get('timezone'));
        Session::put('date', Input::get('date'));
        Session::put('datetime', Input::get('datetime'));
        // var_dump($var);
        // return View::make('themes/ep-install/default1/display/view4')->with('language',$language)->with('timezone',$timezone)->with('date',$date)->with('datetime',$datetime);
        // return Redirect::route('configuration')->with('language',$language)->with('timezone',$timezone)->with('date',$date)->with('datetime',$datetime);
        // return View::make('themes/ep-install/default1/display/view4');
        // return Redirect::route('configuration')->with('language',$language)->with('timezone',$timezone)->with('date',$date)->with('datetime',$datetime);
        return Redirect::route('configuration');
    }

    /**
     * Configuration
     */
    public function configuration() {
        return View::make('themes/ep-install/default1/display/view4');
    }

    public function configurationcheck() {
        $host = Input::get('host');
        $databasename = Input::get('databasename');
        $username = Input::get('username');
        $password = Input::get('password');

        Session::put('host', Input::get('host'));
        Session::put('databasename', Input::get('databasename'));
        Session::put('username', Input::get('username'));
        Session::put('password', Input::get('password'));


        // return Redirect::route('database')->with('host',$host)->with('databasename',$databasename)->with('username',$username);
        return View::make('themes/ep-install/default1/display/view5')->with('host', $host)->with('databasename', $databasename)->with('username', $username)->with('password', $password);
    }

    /**
     * database
     */
    public function database() {
        return View::make('themes/ep-install/default1/display/view5');
    }

    // public function databasecheck()
    // {
    // 	return View::make('themes/ep-install/default1/display/view5');
    // }
    // /**
    // *account
    // */
    public function account() {
        return View::make('themes/ep-install/default1/display/view6');
    }

    public function accountcheck() {
        $validator = Validator::make(Input::all(), array(
                    'firstname' => 'required|max:20',
                    'Lastname' => 'required|max:20',
                    'email' => 'required|max:50|email',
                    'username' => 'required|max:20|min:3',
                    'password' => 'required|min:6',
                    'confirmpassword' => 'required|same:password',
        ));
        if ($validator->fails()) {
            return View::make('themes/ep-install/default1/display/view6')
                            ->withErrors($validator);
        } else {
            $firstname = Input::get('firstname');
            $lastname = Input::get('lastname');
            $email = Input::get('email');
            $username = Input::get('username');
            $password = Input::get('password');

            $language = Input::get('language');
            $timezone = Input::get('timezone');
            $date = Input::get('date');
            $datetime = Input::get('datetime');

            $host = Input::get('host');
            $databasename = Input::get('databasename');
            $username = Input::get('username');
            $password = Input::get('password');

            $user = User::create(array(
                        'firstname' => $firstname,
                        'lastname' => $lastname,
                        'email' => $email,
                        'username' => $username,
                        'password' => Hash::make($password),
                        'authority' => 'admin',
                        'active' => 1
            ));


            // Config::set('database.array.of.content');

            $options = Option::find('18');
            $options->option_value = Input::get('language');
            $options->save();

            $options = Option::find('14');
            $options->option_value = Input::get('timezonestring');
            $options->save();

            $options = Option::find('2');
            $options->option_value = Input::get('dateformat');
            $options->save();

            $options = Option::find('4');
            $options->option_value = Input::get('datetimeformat');
            $options->save();


            if ($user) {
                return Redirect::route('final');
            }
        }
    }

    /**
     * finalize
     */
    public function finalize() {
        return View::make('themes/ep-install/default1/display/view7');
    }

    public function finalcheck() {
        return Redirect::route('account-sign-In');
    }

}

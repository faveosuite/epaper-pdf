<?php

namespace App\Http\Controllers\Installer;

// controllers
use App\Http\Controllers\Controller;

// models
use App\User;
use Artisan;
use App\models\Option;
use App\models\Timezone;
// classes
use Cache;
use Crypt;
use Config;
use DB;
use Exception;
use File;
use Hash;
use Illuminate\Http\Request;
use Redirect;
use Session;
use View;
use Illuminate\Database\Schema\Blueprint;
use UnAuth;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\core\LanguageController;

/**
 * |=======================================================================
 * |Class: InstallController
 * |=======================================================================.
 *
 *  Class to perform the first install operation without this the database
 *  settings could not be started
 *
 *  @author     Ladybird <info@ladybirdweb.com>
 */
class InstallController extends Controller
{

   
    /**
     * Get License Agreement Page
     * @return type view
     */
    public function licAgreement(Request $request)
    {
         if (Session::has('fails')) {
            Session::flush();
         }
          $count = 0;
        //Check if any errors are being sent from probe.php
        $errorCount = $request->input('count');
        if($errorCount == "0" && $errorCount == 0) {
             if (Cache::get('step4') == 'step4') {
            return Redirect::route('account');
        }
        // checking if the installation is running for the first time or not
        if (isInstall()) {
            return redirect('/auth/login');
        } else {
                \Cache::flush();
                Artisan::call('config:clear');
                \Cache::forever('pre-license', 'pre-license');
                 return Redirect::route('licence');
         }
        } else {
            return redirect()->back();
        }
    }


    /**
     * Get Licence (step 1).
     *
     * @return type view
     */
    public function licence(Request $request)
    { 
        return view('themes/installer/epaper/view1');   
    }

    /**
     * Post Licencecheck.
     *
     * @return type view
     */
    public function licencecheck(Request $request)
    {
        // checking if the user have accepted the licence agreement
        if (isset($request->accept1) && $request->accept1 == 'Continue') {
            Cache::forever('step1', 'step1');
            return Redirect::route('configuration');
        } else {
            return Redirect::route('licence')->with('fails', 'Failed! first accept the licence agreeement');
        }
    }

    /**
     * Get Configuration (step 4)
     * checking prerequisites.
     *
     * @return type view
     */
    public function configuration(Request $request)
    {
        // checking if the installation is running for the first time or not
        if (Cache::get('step1') == 'step1') {
            return View::make('themes/installer/epaper/view3');
        } else {
            return Redirect::route('licence');
        }
    }

    /**
     * Post configurationcheck
     * checking prerequisites.
     *
     * @return type view
     */
    public function configurationcheck(Request $request)
    {
        Cache::forever('step3', 'step3');
        Session::put('default', $request->input('default'));
        Session::put('host', $request->input('host'));
        Session::put('databasename', $request->input('databasename'));
        Session::put('username', $request->input('username'));
        Session::put('password', $request->input('password'));
        Session::put('port', $request->input('port'));
        return Redirect::route('database');
    }

    /**
     * Get database
     * checking prerequisites.
     *
     * @return type view
     */
    public function database(Request $request)
    { 
    // checking if the installation is running for the first time or not
        if (Cache::get('step3') == 'step3'){
            return View::make('themes/installer/epaper/view4');
        } else{
            return Redirect::route('configuration');
        }
    }

    /**
     * Get account
     * checking prerequisites.
     *
     * @return type view
     */
    public function account(Request $request)
    {
        // checking if the installation is running for the first time or not
        if (Cache::get('step3') == 'step3') {
            $request->session()->put('step4', $request->input('step4'));
            $timezones = timezoneFormat();
            return View::make('themes/installer/epaper/view5',compact('timezones'));
        } else {
            return Redirect::route('configuration');
        }
    }

    /**
     * Post accountcheck
     * checking prerequisites.
     *
     * @param type InstallerRequest $request
     *
     * @return type view
     */
    public function accountcheck(Request $request)
    {
        $validator = \Validator::make($request->all(), [
                    'firstname' => 'required|max:20',
                    'Lastname' => 'required|max:20',
                    'email' => 'required|max:50|email',
                    'password' => 'required|min:6',
                    'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return redirect('postaccount')
                            ->withErrors($validator)
                            ->withInput();
        }
        // checking is the installation was done previously
        // Set variables fetched from input request
        $email = $request->email;
        Session::put('email', $email);
        $path = url('/');
        $lang_path = base_path('resources/lang');

        //check user input language package is available or not in the system
        if (array_key_exists($request->language, \Config::get('languages')) && in_array($request->language, scandir($lang_path))) {
            $newLang = new LanguageController();
            $newLang->lang($request->language);
        } else {
            return \Redirect::back()->with('fails', 'Invalid language');
        }
        $options = [ ['option_name'=>'admin_email', 'option_value'=> $request->email],
                     ['option_name'=>'password', 'option_value'=> Hash::make($request->email)],
                     ['option_name'=>'timezone_string', 'option_value'=> $request->timezone],
                     ['option_name'=>'sitename', 'option_value'=> 'e Paper manager'],
                     ['option_name'=>'sitedescription', 'option_value'=> 'Beta version'],
                     ['option_name'=>'date_time_format', 'option_value'=> $request->datetime],
                     ['option_name'=>'footer', 'option_value'=> 'Ladybirdweb'],
                     ['option_name'=>'url', 'option_value'=> $path],
                     ['option_name'=>'mail_username', 'option_value'=> 'example@example.com'],
                     ['option_name'=>'mail_password', 'option_value'=> 'd278e68b087db2'],
                     ['option_name'=>'mail_port', 'option_value'=> '2525'],
                     ['option_name'=>'mail_host', 'option_value'=> 'smtp.mailtrap.io'],
                     ['option_name'=>'mail_encryption', 'option_value'=> 'tls'],
                     ['option_name'=>'from_mail', 'option_value'=> 'mail@example.com'],
                     ['option_name'=>'from_mail_name', 'option_value'=> 'Example'],
                     ['option_name'=>'mail_driver', 'option_value'=> 'smtp'], ];
        
        foreach ($options as $key => $value) {
        	Option::create($value);
         }

        $tzone = Timezone::select('id')->where('id', $request->timezone)->first();
        // creating an user
        User::create([ 'id' => 1,'first_name' => $request->firstname,'last_name' => $request->Lastname,
                       'email' => $email,'password'=> Hash::make($request->password),
                       'agent_tzone' => $tzone->id, 'date_time_format' =>$request->datetime, 'authority' => 'admin' ]);

        Cache::forever('step6', 'step6');
        $this->updateInstalEnv();
        return Redirect::route('list');

        }



    public function createEnv(Request $request, $api = true)
    {
        try {
            if ($request['default']) {
                $default = $request['default'];
            } else {
                $default = Session::get('default');
            }
            if ($request['host']) {
                $host = $request['host'];
            } else {
                $host = Session::get('host');
            }
            if ($request['databasename']) {
                $database = $request['databasename'];
            } else {
                $database = Session::get('databasename');
            }
            if ($request['username']) {
                $dbusername = $request['username'];
            } else {
                $dbusername = Session::get('username');
            }
            if ($request['password']) {
                $dbpassword = $request['password'];
            } else {
                $dbpassword = Session::get('password');
            }
            if ($request['port']) {
                $port = $request['port'];
            } else {
                $port = Session::get('port');
            }
            $this->env($default, $host, $port, $database, $dbusername, $dbpassword);
        } catch (Exception $ex) {
            $result = ['error' => $ex->getMessage()];
            return response()->json(compact('result'), 500);
        }
        if ($api) {
            $url = url('preinstall/check');
            $result = ['success' => 'Environment configuration file has been created successfully', 'next' => 'Running pre migration test', 'api' => $url];
            return response()->json(compact('result'));
        }
    }



    public function env($default, $host, $port, $database, $dbusername, $dbpassword, $appUrl = null)
    {
        $ENV['APP_NAME'] = 'epaper';
        $ENV['APP_ENV'] = 'null';
        $ENV['APP_KEY'] = 'base64:Vgr0D+sw5x6EP+i065OZ3z+18fetT4ME17AKmFfJwTw=';
        $ENV['APP_DEBUG'] = 'false';
        $ENV['APP_URL'] = $appUrl ? $appUrl : url('/'); // for CLI installation
        $ENV['LOG_CHANNEL'] = 'stack';
        $ENV['DB_TYPE'] = $default;
        $ENV['DB_HOST'] = '"'.$host.'"';
        $ENV['DB_PORT'] = '"'.$port.'"';
        $ENV['DB_DATABASE'] = '"'.$database.'"';
        $ENV['DB_USERNAME'] = '"'.$dbusername.'"';
        $ENV['DB_PASSWORD'] = '"'.$dbpassword.'"';

        $ENV['BROADCAST_DRIVER'] = 'log';
        $ENV['CACHE_DRIVER'] = 'file';
        $ENV['SESSION_DRIVER'] = 'file';
        $ENV['SESSION_LIFETIME'] = '120';
        $ENV['QUEUE_CONNECTION'] = 'sync';

        $ENV['REDIS_HOST'] = '127.0.0.1';
        $ENV['REDIS_PASSWORD'] = 'null';
        $ENV['REDIS_PORT'] = '6379';


        $ENV['DB_ENGINE']   = 'MyISAM'; //must be removed after fixing code for foreign key contraints for InnoDB
        $ENV['MAIL_DRIVER'] = 'smtp';
        $ENV['MAIL_HOST'] = 'smtp.mailtrap.io';
        $ENV['MAIL_PORT'] = '2525';
        $ENV['MAIL_USERNAME'] = 'null';
        $ENV['MAIL_PASSWORD'] = 'null';
        $ENV['MAIL_ENCRYPTION'] = 'null';

        $ENV['AWS_ACCESS_KEY_ID'] = 'null';
        $ENV['AWS_SECRET_ACCESS_KEY'] = 'null';
        $ENV['AWS_DEFAULT_REGION'] = 'us-east-1';
        $ENV['AWS_BUCKET'] = 'null';

        $ENV['PUSHER_APP_ID'] = 'null';
        $ENV['PUSHER_APP_KEY'] = 'null';
        $ENV['PUSHER_APP_SECRET'] = 'null';
        $ENV['PUSHER_APP_CLUSTER'] = 'mt1';
       
        $ENV['SESSION_COOKIE_NAME'] = 'faveo_'.  rand(0, 10000);
        //$ENV['QUEUE_DRIVER'] = 'sync';

        $config = '';
        foreach ($ENV as $key => $val) {
            $config .= "{$key}={$val}\n";
        }
        if (is_file(base_path() . DIRECTORY_SEPARATOR . '.env')) {
            unlink(base_path() . DIRECTORY_SEPARATOR . '.env');
        }
        if (!is_file(base_path() . DIRECTORY_SEPARATOR . 'example.env')) {
            fopen(base_path() . DIRECTORY_SEPARATOR . 'example.env', "w");
        }

        // Write environment file
        $fp = fopen(base_path() . DIRECTORY_SEPARATOR . 'example.env', 'w');
        fwrite($fp, $config);
        fclose($fp);
        rename(base_path() . DIRECTORY_SEPARATOR . 'example.env', base_path() . DIRECTORY_SEPARATOR . '.env');
    }



    public function checkPreInstall()
    {
        try {
            $check_for_pre_installation = Option::select('id')->first();
            if ($check_for_pre_installation) {
                throw new Exception('This database already has tables and data. Please provide fresh database', 100);
            }
        } catch (Exception $ex) {
            if ($ex->getCode() == 100) {
                Artisan::call('droptables');
                $this->createEnv(false);
            }
        }
        Artisan::call('key:generate', ['--force' => true]);

        $url = url('migrate');
        $result = ['success' => 'Pre migration has been tested successfully', 'next' => 'Migrating tables in database', 'api' => $url];
        return response()->json(compact('result'));
    }


    public function migrate()
    {
        $db_install_method = '';
        try {
            $tableNames = \Schema::getConnection()->getDoctrineSchemaManager()->listTableNames();
            if (count($tableNames) === 0) {
                Artisan::call('migrate');
                Artisan::call('db:seed');
            }
        } catch (Exception $ex) {
            $this->rollBackMigration();
            $result = ['error' => $ex->getMessage()];
            return response()->json(compact('result'), 500);
        }

        $message = 'Database has been setup successfully.';
        $result = ['success' => $message, 'next' => 'Seeding pre configurations data'];
        return response()->json(compact('result'));
    }


    public function rollBackMigration()
    {
        try {
            Artisan::call('migrate:reset', ['--force' => true]);
        } catch (Exception $ex) {
            $result = ['error' => $ex->getMessage()];
            return response()->json(compact('result'), 500);
        }
    }

    public function updateInstalEnv()
    {

        $env = base_path() . DIRECTORY_SEPARATOR . '.env';
        if (is_file($env)) {
            $txt = "DB_INSTALL=1";
            $txt1 = "APP_ENV=production";
            file_put_contents($env, $txt . PHP_EOL, FILE_APPEND | LOCK_EX);
            file_put_contents($env, $txt1 . PHP_EOL, FILE_APPEND | LOCK_EX);
        } else {
            throw new Exception('.env not found');
        }
    }


}

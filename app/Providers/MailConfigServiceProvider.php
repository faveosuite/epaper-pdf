<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Mail;
use Config;
use App\models\Option;
use Illuminate\Support\Facades\Schema;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        if((null !== env('APP_NAME')) && (Schema::hasTable('options'))){
            $mailHost = (Option::where('option_name', 'mail_host')->exists()) ? (Option::where('option_name', 'mail_host')->first()->option_value) : 'smtp.mailgun.org';
            $mailDriver = (Option::where('option_name', 'mail_driver')->exists()) ? (Option::where('option_name', 'mail_driver')->first()->option_value) : 'smtp';
            $mailEncryption = (Option::where('option_name', 'mail_encryption')->exists()) ? (Option::where('option_name', 'mail_encryption')->first()->option_value) : 'tls';
            $mailPort = (Option::where('option_name', 'mail_port')->exists()) ? (Option::where('option_name', 'mail_port')->first()->option_value) : '587';
            $mailFromAddress = (Option::where('option_name', 'mail_from_address')->exists()) ? (Option::where('option_name', 'mail_from_address')->first()->option_value) : 'hello@example.com';
            $mailFromName= (Option::where('option_name', 'mail_from_name')->exists()) ? (Option::where('option_name', 'mail_from_name')->first()->option_value) : 'Example';
            $mailUsername = (Option::where('option_name', 'mail_username')->exists()) ? (Option::where('option_name', 'mail_username')->first()->option_value) : null;
            $mailPassword = (Option::where('option_name', 'mail_password')->exists()) ? (Option::where('option_name', 'mail_password')->first()->option_value) : null;
            $config = array(
                'driver'     => $mailDriver,
                'host'       => $mailHost,
                'port'       => $mailPort,
                'username'   => $mailUsername,
                'password'   => $mailPassword,
                'encryption' => $mailEncryption,
                'from'       => array('address' => $mailFromAddress, 'name' => $mailFromName)
            );

            Config::set('mail', $config);
        }        
    }
}

<?php
namespace App\models;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Model as Eloquent;

class Option extends Eloquent {

	use Authenticatable, CanResetPassword;

    public $table = 'options';
    protected $fillable = ['option_name','option_value','created_at','updated_at'];
    use Authenticatable, CanResetPassword;   
}


	
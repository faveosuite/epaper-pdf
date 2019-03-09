<?php

namespace App\models;
use Illuminate\Database\Eloquent\Model as Eloquent;

class Zone extends Eloquent {

    public $table = 'zone';
    protected $fillable = ['zone_id','country_code','zone_name'];
    
}
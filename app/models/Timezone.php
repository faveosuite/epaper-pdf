<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class Timezone extends Model
{
    public $table = 'timezones';
    protected $fillable = ['id','name','location'];

}

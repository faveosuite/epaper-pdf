<?php

namespace App\models;
use Illuminate\Database\Eloquent\Model as Eloquent;

class NewsPaper extends Eloquent {

    public $table = 'newspaper';
    protected $fillable = ['id', 'no_of_pages', 'date', 'publishing_time', 'status'];
    protected $guarded = array();
   
}



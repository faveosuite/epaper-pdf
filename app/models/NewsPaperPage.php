<?php

namespace App\models;
use Illuminate\Database\Eloquent\Model;

class NewsPaperPage extends Model{

	public $table = 'newspaperpage';
    protected $fillable = ['id','page_no','newspaper_id','file_name','status'];
 
}


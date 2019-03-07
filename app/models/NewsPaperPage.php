<?php

// app/models/Task.php
//use Example\Accounts\User;
//use app\PostPresenter;
namespace App\models;
use McCool\LaravelAutoPresenter\PresenterInterface;
use Illuminate\Database\Eloquent\Model as Eloquent;

class NewsPaperPage extends Eloquent{

	public $table = 'newspaperpage';
    protected $fillable = ['id','page_no','newspaper_id','file_name','status'];
	protected $guarded = array();
    // public function getPresenter() {
    //     return PostPresenter::class;
    // }

   
}


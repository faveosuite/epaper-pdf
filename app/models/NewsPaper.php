<?php

// app/models/Task.php
//use Example\Accounts\User;
//use app\PostPresenter;
namespace App\models;
use McCool\LaravelAutoPresenter\PresenterInterface;
use Illuminate\Database\Eloquent\Model as Eloquent;
// use Illuminate\Database\Eloquent\ModelNotFoundException;
use McCool\LaravelAutoPresenter\HasPresenter;

class NewsPaper extends Eloquent implements HasPresenter{

    public $table = 'newspaper';
    protected $fillable = ['id', 'no_of_pages', 'date', 'publishing_time', 'status'];
    protected $guarded = array();
   
    public function getPresenterClass()
    {
        return PostPresenter::class;
    }
}



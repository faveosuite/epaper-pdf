<?php

// app/models/Task.php
//use Example\Accounts\User;
//use app\PostPresenter;
use McCool\LaravelAutoPresenter\PresenterInterface;
use Illuminate\Database\Eloquent\Model as Eloquent;
// use Illuminate\Database\Eloquent\ModelNotFoundException;

class NewsPaper extends Eloquent implements PresenterInterface{

    public $table = 'newspaper';
    protected $fillable = ['id', 'no_of_pages', 'date', 'publishing_time', 'status'];
    protected $guarded = array();
    public function getPresenter() {
        return PostPresenter::class;
    }
}



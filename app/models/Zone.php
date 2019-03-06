<?php
use Illuminate\Auth\UserTrait;
use Illuminate\Auth\UserInterface;
use Illuminate\Auth\Reminders\RemindableTrait;
use Illuminate\Auth\Reminders\RemindableInterface;

class Zone extends Eloquent implements UserInterface, RemindableInterface {

    public $table = 'zone';
    protected $fillable = ['zone_id','country_code','zone_name'];
    use UserTrait, RemindableTrait;   
}
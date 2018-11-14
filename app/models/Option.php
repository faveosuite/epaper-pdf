 <?php
use Illuminate\Auth\UserTrait;
use Illuminate\Auth\UserInterface;
use Illuminate\Auth\Reminders\RemindableTrait;
use Illuminate\Auth\Reminders\RemindableInterface;

class Option extends Eloquent implements UserInterface, RemindableInterface {

    public $table = 'options';
    protected $fillable = ['option_name','option_value','created_at','updated_at'];
    use UserTrait, RemindableTrait;   
}


	
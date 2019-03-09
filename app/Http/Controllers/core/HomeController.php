<?php
namespace App\Http\Controllers\core;
use  App\Http\Controllers\core\BaseController;
/**
 * Class: HometController
 * This is just a home controller
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class HomeController extends BaseController {
    /*
      |--------------------------------------------------------------------------
      | Default Home Controller
      |--------------------------------------------------------------------------
      |
      | You may wish to use controllers instead of, or in addition to, Closure
      | based routes. That's great! Here is an example controller method to
      | get you started. To route to this controller, just add the route:
      |
      |	Route::get('/', 'HomeController@showWelcome');
      |
     */

    /**
     * showWelcome
     *
     * @return View
     */
    public function showWelcome() {
        return View::make('hello');
    }

}

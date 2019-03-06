<?php
namespace App\Http\Controllers\core;
use App\Http\Controllers\Controller;
/**
 * Class: BaseController
 * This is the main base controller from where all the other classes derived
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class BaseController extends Controller {


    /**
     * Setup the layout used by the controller.
     *
     * @return void
     */
    protected function setupLayout() {
        if (!is_null($this->layout)) {
            $this->layout = View::make($this->layout);
        }
    }

}

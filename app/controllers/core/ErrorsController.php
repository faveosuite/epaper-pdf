<?php

/**
 * Class: ErrorsController
 * Class to perform various Error operation
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class ErrorsController extends BaseController {

    /**
     * badrequest
     *
     * @return View
     */
    public function badrequest() {
        try {
            return View::make('themes/ep-admin/default1/errors/400');
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/errors/400');
        }
    }

    /**
     * unauthorised
     *
     * @return View
     */
    public function unauthorised() {
        try {
            return View::make('themes/ep-admin/default1/errors/401');
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/errors/401');
        }
    }

    /**
     * forbidden
     *
     * @return View
     */
    public function forbidden() {
        try {
            return View::make('themes/ep-admin/default1/errors/403');
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/errors/403');
        }
    }

    /**
     * notfound
     *
     * @return View
     */
    public function notfound() {
        try {
            return View::make('themes/ep-admin/default1/errors/404');
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/errors/404');
        }
    }

    /**
     * servererror
     *
     * @return View
     */
    public function servererror() {
        try {
            return View::make('themes/ep-admin/default1/errors/500');
        } catch (Exception $e) {
            return View::make('themes/ep-admin/default1/errors/500');
        }
    }

}

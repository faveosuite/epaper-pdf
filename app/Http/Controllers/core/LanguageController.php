<?php

namespace App\Http\Controllers\core;

use Illuminate\Http\Request;
use App;
use App\Http\Controllers\Controller;


class LanguageController extends Controller
{
 
	public function lang($locale){

	  	App::setLocale($locale);
	  	session()->put('locale', $locale);
	  	return redirect()->back();

	}


}

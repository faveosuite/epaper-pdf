<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

 Auth::routes();

// Route::get('/home', 'HomeController@index')->name('home');

Route::group(['middleware' => ['redirect']], function () {

//Authenticated Group-----------------------------------
Route::group(array('before' => 'auth'), function() {


//CSRF Protection Group----------------------------------
    Route::group(array('before' => 'csrf'), function() {
//Change Password(get)-----------------------------------
    Route::get('ep-admin/account/change-password', array(
        'as' => 'account-change-password',
        'uses' => 'core\AccountController@getChangePassword'
    ));
//Change password(post)----------------------------------
        Route::post('ep-admin/account/change-password', array(
            'as' => 'account-change-password-post',
            'uses' => 'core\AccountController@postChangePassword'
        ));
    });
//Create Account(GET)-------------------------------------
    Route::get('ep-admin/account/create', array(
        'as' => 'account-create',
        'uses' => 'core\AccountController@getCreate'
    ));    
//Create Account(POST)------------------------------------
    Route::post('ep-admin/account/create', array(
        'as' => 'account-create-post',
        'uses' => 'core\AccountController@postCreate'
    ));
//Create Admin without activation link
    Route::post('ep-admin/admin/create',[ 'as' => 'admin.create', 'uses' => 'core\AccountController@postAdmin' ]);

//logout
    Route::get('logout', '\App\Http\Controllers\Auth\LoginController@logout'); 

//home--------------------------------------------------
    Route::get('ep-admin/newspaper/list', ['as' => 'home', 'uses' => 'core\HomeController@home']);

//Newspaper
//Model binding
    Route::model('newspaperID', 'App\models\NewsPaper');
//Newspaper list
    Route::get('ep-admin/newspaper/list', ['as' => 'npl', 'uses' => 'core\NewspaperController@listAll']);

    Route::get('ep-admin/newspaper/listajax', ['as' => 'ep-admin.newspaper.listajax', 'uses' => 'core\NewspaperController@listAjax']);
//Nwspaper add
    Route::get('ep-admin/newspaper/add', ['as' => 'newspaperadd', 'uses' => 'core\NewspaperController@add',]);
    Route::post('ep-admin/newspaper/add', ['uses' => 'core\NewspaperController@saveAdd', 'as' => 'add']);
//Nwspaper delete
    Route::get('ep-admin/newspaper/delete/{newspaperID}', 'core\NewspaperController@delete');
    Route::post('ep-admin/newspaper/delete', 'core\NewspaperController@dodelete');
//Nwspaper edit
    Route::get('ep-admin/newspaper/edit/{newspaperID}', ['as' => 'newspaperedit', 'uses' => 'core\NewspaperController@edit']);
    Route::post('ep-admin/newspaper/edit', 'core\NewspaperController@doedit');

//Newspaper page
//Model binding
    Route::model('Page', 'App\models\NewsPaperPage');
//Newspaper page add
    Route::get('ep-admin/newspaperpage/add/{newspaperID}',['as' => 'newspaperpageadd', 'uses' => 'core\NewspaperpageController@add']);
    Route::post('ep-admin/newspaperpage/add', 'core\NewspaperpageController@update');
    
    Route::post('ep-admin/upload-advanced', 'core\NewspaperpageController@uploadFile');
    
//Newspaper page list
    Route::get('ep-admin/newspaperpage/list/{newspaperID}', ['as' => 'newspaperpagelist', 'uses' => 'core\NewspaperpageController@pagelist']);
//Newspaper page edit
    Route::get('ep-admin/newspaperpage/edit/{Page}', ['as' => 'newspaperpageedit', 'uses' => 'core\NewspaperpageController@edit']);
    Route::post('ep-admin/newspaperpage/edit', 'core\NewspaperpageController@doedit');
//Newspaper page delete
    Route::get('ep-admin/newspaperpage/delete/{Page}', 'core\NewspaperpageController@delete');
    Route::post('ep-admin/newspaperpage/delete', 'core\NewspaperpageController@dodelete');

//Setting
    Route::get('ep-admin/settings/general', ['as'=>'settings','uses' => 'core\SettingController@generalEdit']);
    Route::post('ep-admin/settings/general', ['uses' => 'core\SettingController@generalupdate']);

// Errors
    // App::error(function(Exception $e) {
    //     return Redirect::route('404');
    // });
    // App::error(function(FatalErrorException $e) {
    //     return Redirect::route('500');
    // });
    Route::get('ep-admin/errors/400', ['as' => '400', 'uses' => 'core\ErrorsController@badrequest']);
    Route::get('ep-admin/errors/401', ['as' => '401', 'uses' => 'core\ErrorsController@unauthorised']);
    Route::get('ep-admin/errors/403', ['as' => '403', 'uses' => 'core\ErrorsController@forbidden']);
    Route::get('ep-admin/errors/404', ['as' => '404', 'uses' => 'core\ErrorsController@notfound']);
    Route::get('ep-admin/errors/500', ['as' => '500', 'uses' => 'core\ErrorsController@servererror']);

//Sign Out(get)-------------------------------------------		
    Route::get('/account/sign-out', [
        'as' => 'account-sign-out',
        'uses' => 'core\AccountController@getSignOut'
    ]);
});
//UnAuthenticated Group-----------------------------------
Route::group(array('before' => 'guest'), function() {

//CSRF Protection-----------------------------------------
    Route::group(array('before' => 'csrf'), function() {

//Sign In(POST)-------------------------------------------
        Route::post('ep-admin/account/sign-In', [
            'as' => 'account-sign-In-post',
            'uses' => 'core\AccountController@postSignIn'
        ]);

//Forgot Password(POST)-----------------------------------
        Route::post('ep-admin/account/forgot-password', [
            'as' => 'account-forgot-password-post',
            'uses' => 'core\AccountController@postForgotPassword'
        ]);
    });

//Forgot Password(GET)------------------------------------
    Route::get('ep-admin/account/forgot-password', [
        'as' => 'account-forgot-password',
        'uses' => 'core\AccountController@getForgotPassword'
    ]);

//Recover Password----------------------------------------
    Route::get('ep-admin/account/recover/{code}', [
        'as' => 'account-recover',
        'uses' => 'core\AccountController@getRecover'
    ]);

//Sign In(GET)--------------------------------------------
    Route::get('ep-admin/account/sign-In', [
        'as' => 'account-sign-In',
        'uses' => 'core\AccountController@getSignIn'
    ]);

//Account Activate----------------------------------------	
    Route::get('ep-admin/account/activate/{code}', [
        'as' => 'account-activate',
        'uses' => 'core\AccountController@getActivate'
    ]);
});

//Client
Route::get('/', 'core\ClientController@listall')->name('list');
Route::post('/search', 'core\ClientController@search');
Route::get('/{year}/{month}/{date}/{pageno}', 'core\ClientController@listPageno');


Route::get('/NewspaperNotFound' , ['as'=>'notfound','uses'=>'core\ClientController@NewspaperNotfound']);

//to change langugae
Route::get('lang/{locale}', 'core\LanguageController@lang');  
//epaperdate
Route::get('date/get', function() {
            return epaperDate("", Illuminate\Support\Facades\Input::get('format'), Illuminate\Support\Facades\Input::get('tz'));
        });

});

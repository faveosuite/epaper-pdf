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

// Auth::routes();

// Route::get('/home', 'HomeController@index')->name('home');


//Authenticated Group-----------------------------------
Route::group(array('before' => 'auth'), function() {

//CSRF Protection Group----------------------------------
    Route::group(array('before' => 'csrf'), function() {

//Change password(post)----------------------------------
        Route::post('ep-admin/account/change-password', array(
            'as' => 'account-change-password-post',
            'uses' => 'AccountController@postChangePassword'
        ));
    });

//Create Account(POST)------------------------------------
    Route::post('ep-admin/account/create', array(
        'as' => 'account-create-post',
        'uses' => 'AccountController@postCreate'
    ));
//Create Account(GET)-------------------------------------
    Route::get('ep-admin/account/create', array(
        'as' => 'account-create',
        'uses' => 'AccountController@getCreate'
    ));
//Change Password(get)-----------------------------------
    Route::get('ep-admin/account/change-password', array(
        'as' => 'account-change-password',
        'uses' => 'AccountController@getChangePassword'
    ));
//home--------------------------------------------------
    Route::get('ep-admin/newspaper/list', array(
        'as' => 'home',
        'uses' => 'HomeController@home'
    ));

//Newspaper
//Model binding
    Route::model('newspaperID', 'NewsPaper');
//Newspaper list
    Route::get('ep-admin/newspaper/list', array('as' => 'npl', 'uses' => 'NewspaperController@listAll'));
    Route::get('ep-admin/newspaper/listajax', array('as' => 'ep-admin.newspaper.listajax', 'uses' => 'NewspaperController@listAjax'));
//Nwspaper add
    Route::get('ep-admin/newspaper/add', ['uses' => 'NewspaperController@add', 'as' => 'newspaperadd']);
    Route::post('ep-admin/newspaper/add', ['uses' => 'NewspaperController@saveAdd', 'as' => 'add']);
//Nwspaper delete
    Route::get('ep-admin/newspaper/delete/{newspaperID}', 'NewspaperController@delete');
    Route::post('ep-admin/newspaper/delete', 'NewspaperController@dodelete');
//Nwspaper edit
    Route::get('ep-admin/newspaper/edit/{newspaperID}', array('as' => 'newspaperedit', 'uses' => 'NewspaperController@edit'));
    Route::post('ep-admin/newspaper/edit', 'NewspaperController@doedit');

//Newspaper page
//Model binding
    Route::model('Page', 'NewsPaperPage');
//Newspaper page add
    Route::get('ep-admin/newspaperpage/add/{newspaperID}', array('as' => 'newspaperpageadd', 'uses' => 'NewspaperpageController@add'));
    Route::post('ep-admin/newspaperpage/add', 'NewspaperpageController@upload');
//Newspaper page list
    Route::get('ep-admin/newspaperpage/list/{newspaperID}', array('as' => 'newspaperpagelist', 'uses' => 'NewspaperpageController@pagelist'));
//Newspaper page edit
    Route::get('ep-admin/newspaperpage/edit/{Page}', array('as' => 'newspaperpageedit', 'uses' => 'NewspaperpageController@edit'));
    Route::post('ep-admin/newspaperpage/edit', 'NewspaperpageController@doedit');
//Newspaper page delete
    Route::get('ep-admin/newspaperpage/delete/{Page}', 'NewspaperpageController@delete');
    Route::post('ep-admin/newspaperpage/delete', 'NewspaperpageController@dodelete');

//Setting
    Route::get('ep-admin/settings/general', ['as'=>'settings','uses' => 'SettingController@generalEdit']);
    Route::post('ep-admin/settings/general', ['uses' => 'SettingController@generalupdate']);

// Errors
    // App::error(function(Exception $e) {
    //     return Redirect::route('404');
    // });
    // App::error(function(FatalErrorException $e) {
    //     return Redirect::route('500');
    // });
    Route::get('ep-admin/errors/400', array('as' => '400', 'uses' => 'ErrorsController@badrequest'));
    Route::get('ep-admin/errors/401', array('as' => '401', 'uses' => 'ErrorsController@unauthorised'));
    Route::get('ep-admin/errors/403', array('as' => '403', 'uses' => 'ErrorsController@forbidden'));
    Route::get('ep-admin/errors/404', array('as' => '404', 'uses' => 'ErrorsController@notfound'));
    Route::get('ep-admin/errors/500', array('as' => '500', 'uses' => 'ErrorsController@servererror'));

//Sign Out(get)-------------------------------------------		
    Route::get('/account/sign-out', array(
        'as' => 'account-sign-out',
        'uses' => 'AccountController@getSignOut'
    ));
});
//UnAuthenticated Group-----------------------------------
Route::group(array('before' => 'guest'), function() {

//CSRF Protection-----------------------------------------
    Route::group(array('before' => 'csrf'), function() {

//Sign In(POST)-------------------------------------------
        Route::post('ep-admin/account/sign-In', array(
            'as' => 'account-sign-In-post',
            'uses' => 'AccountController@postSignIn'
        ));

//Forgot Password(POST)-----------------------------------
        Route::post('ep-admin/account/forgot-password', array(
            'as' => 'account-forgot-password-post',
            'uses' => 'AccountController@postForgotPassword'
        ));
    });

//Forgot Password(GET)------------------------------------
    Route::get('ep-admin/account/forgot-password', array(
        'as' => 'account-forgot-password',
        'uses' => 'AccountController@getForgotPassword'
    ));

//Recover Password----------------------------------------
    Route::get('ep-admin/account/recover/{code}', array(
        'as' => 'account-recover',
        'uses' => 'AccountController@getRecover'
    ));

//Sign In(GET)--------------------------------------------
    Route::get('ep-admin/account/sign-In', array(
        'as' => 'account-sign-In',
        'uses' => 'AccountController@getSignIn'
    ));

//Account Activate----------------------------------------	
    Route::get('ep-admin/account/activate/{code}', array(
        'as' => 'account-activate',
        'uses' => 'AccountController@getActivate'
    ));
});

//Client
Route::get('/', 'core\ClientController@listall');
Route::post('/search', 'core\ClientController@search');
Route::get('/{year}/{month}/{date}/{pageno}', 'core\ClientController@listPageno');


Route::get('/NewspaperNotFound' , array('as'=>'notfound','uses'=>'core\ClientController@NewspaperNotfound'));

// App::error(function(Exception $e) {
//     return Redirect::route('404');
// });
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

Auth::routes();

Route::group(['middleware' => ['redirect']], function () {

//Authenticated Group-----------------------------------
Route::group(array('before' => 'auth'), function() {


    //CSRF Protection Group----------------------------------
    Route::group(array('before' => 'csrf'), function() {
    
        // Admin Change Password
        Route::get('ep-admin/account/change-password', [
            'as' => 'account-change-password',
            'uses' => 'core\AccountController@getChangePassword'
        ]);
        Route::post('ep-admin/account/change-password', [
            'as' => 'account-change-password-post',
            'uses' => 'core\AccountController@postChangePassword'
        ]);
    });
    // For Dashboard
    Route::get('ep-admin/newspaper/dashboard', function(){
        return view('themes.ep-admin.default1.layouts.admin');
    });

    
    //Manual Admin Create Operations
    Route::get('ep-admin/account/create', [
        'as' => 'account-create',
        'uses' => 'core\AccountController@getAdmin'
    ]);
    Route::post('ep-admin/admin/create',[ 
        'as' => 'admin.create', 
        'uses' => 'core\AccountController@postAdmin' ]);

    Route::get('ep-admin/edit/{id}', [
        'as' => 'account-edit',
        'uses' => 'core\AccountController@getEdit'
    ]);
    Route::patch('ep-admin/update/{id}',[ 
        'as' => 'admin.update', 
        'uses' => 'core\AccountController@patchAdmin' ]);
    Route::get('ep-admin/adminlist', [
        'as' => 'adminlist',
        'uses' => 'core\AccountController@adminList'
    ]);
    Route::get('get/admins', [
        'as' => 'get.admins',
        'uses' => 'core\AccountController@getAdminList'
    ]);
    Route::get('ep-admin/delete/{id}', [
        'as' =>'delete.admin', 
        'uses' => 'core\AccountController@deleteAdmin']);
    Route::get('logout', '\App\Http\Controllers\Auth\LoginController@logout'); 

     
    //Create Account(POST)------------------------------------[Not Using]
    Route::post('ep-admin/account/create', array(
        'as' => 'account-create-post',
        'uses' => 'core\AccountController@postCreate'
    ));

 
    //home--------------------------------------------------
    Route::get('ep-admin/newspaper/list', [
        'as' => 'home', 
        'uses' => 'core\HomeController@home']);
    

    //Newspaper Model binding
    Route::model('newspaperID', 'App\models\NewsPaper');
    Route::get('ep-admin/newspaper/list', [
        'as' => 'npl', 
        'uses' => 'core\NewspaperController@listAll']);
    Route::get('ep-admin/newspaper/listajax', [
        'as' => 'ep-admin.newspaper.listajax',
        'uses' => 'core\NewspaperController@listAjax']);
    //Newspaper add
    Route::get('ep-admin/newspaper/add', [
        'as' => 'newspaperadd', 
        'uses' => 'core\NewspaperController@add',]);
    Route::post('ep-admin/newspaper/add', [
        'uses' => 'core\NewspaperController@saveAdd', 
        'as' => 'add']);
    //Newspaper delete
    Route::get('ep-admin/newspaper/delete/{newspaperID}', 'core\NewspaperController@delete');
    Route::post('ep-admin/newspaper/delete', 'core\NewspaperController@dodelete');
    //Newspaper edit
    Route::get('ep-admin/newspaper/edit/{newspaperID}', [
        'as' => 'newspaperedit', 
        'uses' => 'core\NewspaperController@edit']);
    Route::post('ep-admin/newspaper/edit', 'core\NewspaperController@doedit');


    //Newspaper page Model binding
    Route::model('Page', 'App\models\NewsPaperPage');
    //Newspaper page add
    Route::get('ep-admin/newspaperpage/add/{newspaperID}',[
        'as' => 'newspaperpageadd', 
        'uses' => 'core\NewspaperpageController@add']);
    Route::post('ep-admin/newspaperpage/add', 'core\NewspaperpageController@update');
    Route::post('ep-admin/upload-advanced', 'core\NewspaperpageController@uploadFile');
    //Newspaper page list
    Route::get('ep-admin/newspaperpage/list/{newspaperID}', [
        'as' => 'newspaperpagelist', 
        'uses' => 'core\NewspaperpageController@pagelist']);
    //Newspaper page edit
    Route::get('ep-admin/newspaperpage/edit/{Page}', [
        'as' => 'newspaperpageedit', 
        'uses' => 'core\NewspaperpageController@edit']);
    Route::post('ep-admin/newspaperpage/edit', 'core\NewspaperpageController@doedit');
    //Newspaper page delete
    Route::get('ep-admin/newspaperpage/delete/{Page}', 'core\NewspaperpageController@delete');
    Route::post('ep-admin/newspaperpage/delete', 'core\NewspaperpageController@dodelete');


    //Setting
    Route::get('ep-admin/settings/general', ['as'=>'settings','uses' => 'core\SettingController@generalEdit']);
    Route::post('ep-admin/settings/general', ['as'=>'settings.post', 'uses' => 'core\SettingController@generalupdate']);
    Route::get('delete/logo/{name}', ['uses' => 'core\SettingController@deleteLogo']);


    //Errors [old routes shold remove one by one . previous guy was used these routes/ check all controller n remove]
    Route::get('ep-admin/errors/400', ['as' => '400', 'uses' => 'core\ErrorsController@badrequest']);
    Route::get('ep-admin/errors/401', ['as' => '401', 'uses' => 'core\ErrorsController@unauthorised']);
    Route::get('ep-admin/errors/403', ['as' => '403', 'uses' => 'core\ErrorsController@forbidden']);
    Route::get('ep-admin/errors/404', ['as' => '404', 'uses' => 'core\ErrorsController@notfound']);
    Route::get('ep-admin/errors/500', ['as' => '500', 'uses' => 'core\ErrorsController@servererror']);

    
    //Sign Out(get)-------------------------------------------[Not Using]		
    Route::get('/account/sign-out', [
        'as' => 'account-sign-out',
        'uses' => 'core\AccountController@getSignOut'
    ]);
});



//UnAuthenticated Group-----------------------------------
Route::group(array('before' => 'guest'), function() {

//CSRF Protection-----------------------------------------
    Route::group(array('before' => 'csrf'), function() {

       //Sign In(POST)-------------------------------------------[Not Using]
        Route::post('ep-admin/account/sign-In', [
            'as' => 'account-sign-In-post',
            'uses' => 'core\AccountController@postSignIn'
        ]);
        //Forgot Password(POST)-----------------------------------[Not Using]
        Route::post('ep-admin/account/forgot-password', [
            'as' => 'account-forgot-password-post',
            'uses' => 'core\AccountController@postForgotPassword'
        ]);
    });

        //Forgot Password(GET)------------------------------------[Not Using]
        Route::get('ep-admin/account/forgot-password', [
            'as' => 'account-forgot-password',
            'uses' => 'core\AccountController@getForgotPassword'
        ]);

        //Recover Password----------------------------------------[Not Using]
        Route::get('ep-admin/account/recover/{code}', [
            'as' => 'account-recover',
            'uses' => 'core\AccountController@getRecover'
        ]);

        //Sign In(GET)--------------------------------------------[Not Using]
        Route::get('ep-admin/account/sign-In', [
            'as' => 'account-sign-In',
            'uses' => 'core\AccountController@getSignIn'
        ]);

        //Account Activate----------------------------------------[Not Using]	
        Route::get('ep-admin/account/activate/{code}', [
            'as' => 'account-activate',
            'uses' => 'core\AccountController@getActivate'
        ]);
});



        //Client Panel
        Route::get('/', 'core\ClientController@listall')->name('list');
        Route::post('/search', 'core\ClientController@search');
        Route::get('/{year}/{month}/{date}/{pageno}', 'core\ClientController@listPageno');


        Route::get('/NewspaperNotFound' , ['as'=>'notfound','uses'=>'core\ClientController@NewspaperNotfound']);

        //Common Routes
        Route::get('lang/{locale}', 'core\LanguageController@lang');  
        //epaperdate
        Route::get('date/get', function() {
            return epaperDate("", Illuminate\Support\Facades\Input::get('format'), Illuminate\Support\Facades\Input::get('tz'));
        });

});

<?php


Route::post('pre-license', [
    'as' => 'licAgreement',
    'uses' => 'Installer\InstallController@licAgreement'
]);
 
//Installation
Route::get('/step1', [
    'as' => 'licence', 
    'uses' => 'Installer\InstallController@licence'
]);
Route::post('/step1post', [
    'as' => 'postlicence', 
    'uses' => 'Installer\InstallController@licencecheck'
]);

Route::get('/step2', [
    'as' => 'configuration',
    'uses' => 'Installer\InstallController@configuration'
]);

Route::post('/step3post', [
    'as' => 'postconfiguration',
    'uses' => 'Installer\InstallController@configurationcheck'
]);

Route::get('/step3', [
    'as' => 'database',
    'uses' => 'Installer\InstallController@database'
]);

Route::get('/step4', [
    'as' => 'account',
    'uses' => 'Installer\InstallController@account'
]);

Route::post('/step6post', [
    'as' => 'postaccount',
    'uses' => 'Installer\InstallController@accountcheck'
]);

Route::get('create/env', [
    'as' => 'create.env',
    'uses' => 'Installer\InstallController@createEnv'
]);

Route::get('preinstall/check', [
    'as' => 'preinstall.check',
    'uses' => 'Installer\InstallController@checkPreInstall'
]);

Route::get('migrate', [
    'as' => 'migrate',
    'uses' => 'Installer\InstallController@migrate'
]);

Route::get('update/install', [
    'as' => 'update.install',
    'uses' => 'Installer\InstallController@updateInstalEnv'
]);



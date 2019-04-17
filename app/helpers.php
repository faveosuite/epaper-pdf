<?php

   /**
     * Sets up DB config for testing
     * @param  string $dbUsername  mysql username
     * @param  string $dbPassword  mysql password
     * @return null
     */
    function setupConfig($dbUsername, $dbPassword,$port='',$dbengine='')
    {
        Config::set('app.env', 'development');
        Config::set('database.connections.mysql.port', '');
        Config::set('database.connections.mysql.database', null);
        Config::set('database.connections.mysql.username', $dbUsername);
        Config::set('database.connections.mysql.password', $dbPassword);
        Config::set('database.connections.mysql.engine', $dbengine);
        Config::set('database.install', 0);
    }

    /**
     * check installed
     * @return boolean
    */
    function isInstall()
    {
        $check = false;
        $env   = base_path('.env');
        if (\File::exists($env) && \Config::get('database.install') == 1) {
            $check = true;
        }
        return $check;
    }

    /**
     * Creates an empty DB with given name
     * @param string $dbName    name of the DB
     * @return null
     */
    function createDB(string $dbName)
    {
        try{
             \DB::purge('mysql');
        // removing old db
        \DB::connection('mysql')->getPdo()->exec("DROP DATABASE IF EXISTS `{$dbName}`");

        // Creating testing_db
        \DB::connection('mysql')->getPdo()->exec("CREATE DATABASE `{$dbName}`");
        //disconnecting it will remove database config from the memory so that new database name can be
        // populated
        \DB::disconnect('mysql');
        }
        catch (\Exception $e) {
            return redirect()->back()->with('fails',$e->getMessage());
        }

    }

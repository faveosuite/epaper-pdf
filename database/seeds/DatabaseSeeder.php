<?php

use Illuminate\Database\Seeder;
use App\models\Country;
use App\models\Timezone;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
     public function run()
     {
          // $this->call(UsersTableSeeder::class);
          $this->TimezoneSeeder();
     }
    
     public function TimezoneSeeder(){
            $timezoneData = $this->getTimezoneData();
            if($timezoneData){
                 foreach ($timezoneData   as  $value) {
                    $timezoneName = $value['name'];
                    $timezoneLocation =  $value['location'];
                    Timezone::updateOrCreate( [ 'name'=> $timezoneName , 'location'=> $timezoneLocation ] ); 
                 }         
            } 
     }

     public function getTimezoneData(){

          $timezone = [

                 ['name' => 'Pacific/Midway','location' => 'GMT-11:00'],
                 ['name' => 'US/Samoa','location' => 'GMT-11:00'],
                 ['name' => 'US/Hawaii','location' => 'GMT-10:00'],
                 ['name' => 'US/Alaska','location' => 'GMT-09:00'],
                 ['name' => 'US/Pacific','location' => 'GMT-08:00'],
                 ['name' => 'America/Tijuana','location' => 'GMT-08:00'],
                 ['name' => 'US/Arizona','location' => 'GMT-07:00'],
                 ['name' => 'US/Mountain','location' => 'GMT-07:00'],
                 ['name' => 'America/Chihuahua','location' => 'GMT-07:00'],
                 ['name' => 'America/Mazatlan','location' => 'GMT-07:00'],
                 ['name' => 'America/Mexico_City','location' => 'GMT-06:00'],
                 ['name' => 'America/Monterrey','location' => 'GMT-06:00'],
                 ['name' => 'America/Santo_Domingo','location' => 'GMT-04:00'],
                 ['name' => 'Canada/Saskatchewan','location' => 'GMT-06:00'],
                 ['name' => 'US/Central','location' => 'GMT-06:00'],
                 ['name' => 'US/Eastern','location' => 'GMT-05:00'],
                 ['name' => 'US/East-Indiana','location' => 'GMT-05:00'],
                 ['name' => 'America/Bogota','location' => 'GMT-05:00'],
                 ['name' => 'America/Lima','location' => 'GMT-05:00'],
                 ['name' => 'America/Caracas','location' => 'GMT-04:30'],
                 ['name' => 'Canada/Atlantic','location' => 'GMT-04:00'],
                 ['name' => 'America/La_Paz','location' => 'GMT-04:00'],
                 ['name' => 'America/Santiago','location' => 'GMT-04:00'],
                 ['name' => 'Canada/Newfoundland','location' => 'GMT-03:30'],
                 ['name' => 'America/Buenos_Aires','location' => 'GMT-03:00'],
                 ['name' => 'Greenland','location' => 'GMT-03:00'],
                 ['name' => 'Atlantic/Stanley','location' => 'GMT-02:00'],
                 ['name' => 'Atlantic/Azores','location' => 'GMT-01:00'],
                 ['name' => 'Atlantic/Cape_Verde','location' => 'GMT-01:00'],
                 ['name' => 'Africa/Casablanca','location' => 'GMT'],
                 ['name' => 'Europe/Dublin','location' => 'GMT'],
                 ['name' => 'Europe/Lisbon','location' => 'GMT'],
                 ['name' => 'Europe/London','location' => 'GMT'],
                 ['name' => 'Africa/Monrovia','location' => 'GMT'],
                 ['name' => 'Europe/Amsterdam','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Belgrade','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Berlin','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Bratislava','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Brussels','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Budapest','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Copenhagen','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Ljubljana','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Madrid','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Paris','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Prague','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Rome','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Sarajevo','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Skopje','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Stockholm','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Vienna','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Warsaw','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Zagreb','location' => 'GMT+01:00'],
                 ['name' => 'Europe/Athens','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Bucharest','location' => 'GMT+02:00'],
                 ['name' => 'Africa/Cairo','location' => 'GMT+02:00'],
                 ['name' => 'Africa/Harare','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Helsinki','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Istanbul','location' => 'GMT+02:00'],
                 ['name' => 'Asia/Jerusalem','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Kiev','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Minsk','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Riga','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Sofia','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Tallinn','location' => 'GMT+02:00'],
                 ['name' => 'Europe/Vilnius','location' => 'GMT+02:00'],
                 ['name' => 'Asia/Baghdad','location' => 'GMT+03:00'],
                 ['name' => 'Asia/Kuwait','location' => 'GMT+03:00'],
                 ['name' => 'Africa/Nairobi','location' => 'GMT+03:00'],
                 ['name' => 'Asia/Riyadh','location' => 'GMT+03:00'],
                 ['name' => 'Asia/Tehran','location' => 'GMT+03:30'],
                 ['name' => 'Europe/Moscow','location' => 'GMT+04:00'],
                 ['name' => 'Asia/Baku','location' => 'GMT+04:00'],
                 ['name' => 'Europe/Volgograd','location' => 'GMT+04:00'],
                 ['name' => 'Asia/Muscat','location' => 'GMT+04:00'],
                 ['name' => 'Asia/Dubai','location' => 'GMT+04:00'],
                 ['name' => 'Asia/Tbilisi','location' => 'GMT+04:00'],
                 ['name' => 'Asia/Yerevan','location' => 'GMT+04:00'],
                 ['name' => 'Asia/Kabul','location' => 'GMT+04:30'],
                 ['name' => 'Asia/Karachi','location' => 'GMT+05:00'],
                 ['name' => 'Asia/Tashkent','location' => 'GMT+05:00'],
                 ['name' => 'Asia/Kolkata','location' => 'GMT+05:30'],
                 ['name' => 'Asia/Kathmandu','location' => 'GMT+05:45'],
                 ['name' => 'Asia/Yekaterinburg','location' => 'GMT+06:00'],
                 ['name' => 'Asia/Almaty','location' => 'GMT+06:00'],
                 ['name' => 'Asia/Dhaka','location' => 'GMT+06:00'],
                 ['name' => 'Asia/Novosibirsk','location' => 'GMT+07:00'],
                 ['name' => 'Asia/Bangkok','location' => 'GMT+07:00'],
                 ['name' => 'Asia/Ho_Chi_Minh','location' => 'GMT+07.00'],
                 ['name' => 'Asia/Jakarta','location' => 'GMT+07:00'],
                 ['name' => 'Asia/Krasnoyarsk','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Chongqing','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Hong_Kong','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Kuala_Lumpur','location' => 'GMT+08:00'],
                 ['name' => 'Australia/Perth','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Singapore','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Taipei','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Ulaanbaatar','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Urumqi','location' => 'GMT+08:00'],
                 ['name' => 'Asia/Irkutsk','location' => 'GMT+09:00'],
                 ['name' => 'Asia/Seoul','location' => 'GMT+09:00'],
                 ['name' => 'Asia/Tokyo','location' => 'GMT+09:00'],
                 ['name' => 'Australia/Adelaide','location' => 'GMT+09:30'],
                 ['name' => 'Australia/Darwin','location' => 'GMT+09:30'],
                 ['name' => 'Asia/Yakutsk','location' => 'GMT+10:00'],
                 ['name' => 'Australia/Brisbane','location' => 'GMT+10:00'],
                 ['name' => 'Australia/Canberra','location' => 'GMT+10:00'],
                 ['name' => 'Pacific/Guam','location' => 'GMT+10:00'],
                 ['name' => 'Australia/Hobart','location' => 'GMT+10:00'],
                 ['name' => 'Australia/Melbourne','location' => 'GMT+10:00'],
                 ['name' => 'Pacific/Port_Moresby','location' => 'GMT+10:00'],
                 ['name' => 'Australia/Sydney','location' => 'GMT+10:00'],
                 ['name' => 'Asia/Vladivostok','location' => 'GMT+11:00'],
                 ['name' => 'Asia/Magadan','location' => 'GMT+12:00'],
                 ['name' => 'Pacific/Auckland','location' => 'GMT+12:00'],
                 ['name' => 'Pacific/Fiji','location' => 'GMT+12:00']

            ];

          return $timezone;  
     }



}

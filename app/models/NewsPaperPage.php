<?php

namespace App\models;
use Illuminate\Database\Eloquent\Model;

class NewsPaperPage extends Model{

	public $table = 'newspaperpage';
    protected $fillable = ['id','page_no','newspaper_id','file_name','status'];

    /**
     *Relation with newspaper page
     *
     * @return View
     */

    public function newspaper(){

    	return $this->belongsTo('App\models\NewsPaper');
    }
    
    /**
     *To delete specific file
     *
     * @return View
     */
    
    public function deleteFile(){

       $data = $this->newspaper()->get()->toArray();
       
       if($data){
         foreach ($data as $value) {
            $date = $value['date'];
            $fileName = $this->file_name;
             $url =  getFilePath($date, $fileName);
            if(\File::exists($url)){
              \File::delete($url);
            }
         }
       }

    }
 
}


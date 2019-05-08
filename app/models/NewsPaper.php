<?php

namespace App\models;
use Illuminate\Database\Eloquent\Model as Eloquent;

class NewsPaper extends Eloquent {

    public $table = 'newspaper';
    protected $fillable = ['id', 'no_of_pages', 'date', 'publishing_time', 'status'];
    protected $guarded = array();

    /**
     *Relation with newspaper page
     *
     * @return View
     */
    public function newsPaperPage(){
    	return $this->hasMany('App\models\NewsPaperPage','newspaper_id');
    }
    
    /**
     *To delete related newspaper page
     *
     * @return View
     */
    public function delete(){
    	$this->newsPaperPage()->delete();
    	return parent::delete();
    }
   
}



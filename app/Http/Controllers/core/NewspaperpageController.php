<?php

namespace App\Http\Controllers\core;
use App\Http\Controllers\core\BaseController;
use App\models\NewsPaper;
use App\models\NewsPaperPage;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Redirect;

/**
 * Class: NewspaperpageController
 * Class to perform various authentication operation
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class NewspaperpageController extends BaseController {

    /**
     * get add
     *
     * @return View
     */
    public function add(NewsPaper $newspaperID) {
        try {
            return view('themes/ep-admin/default1/newspaperpage/add', compact('newspaperID'));
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/newspaperpage/add', compact('newspaperID'));
        }
    }

    /**
     * post add
     *
     * @return View
     */
    public function upload() {
        $validator = Validator::make(Input::all(), [
                    'file' => 'required|mimes:pdf', //to check the uploadedfile is in pdf or not
                    'hid_Date' => 'required'   //get date to make the directory for the file to be uploaded
        ]);
        if ($validator->fails()) {
            try {
                return Redirect::route('newspaperpageadd', Input::get('newspaper_id'))->withErrors($validator)->with('fails', 'Check the required fields');
            } catch (Exception $e) {
                return Redirect::route('newspaperpageadd', Input::get('newspaper_id'))->withErrors($validator)->with('fails', 'Check the required fields');
            }
        } else {
            $des_folder = explode('-', $_REQUEST['hid_Date']);  //date is separated in the following order
            $year = $des_folder[0] . "/";        //year is named as the folder created
            $month = $des_folder[1] . "/";        //similarly month
            $day = $des_folder[2] . "/";        //& day
            $upload_path = '../../../../public/ep-content/uploads/';      //Upload path is stored in a variable

            if (is_dir("$upload_path" . $year))      //checking the directory for the uploaded path
                mkdir(__DIR__ . "$upload_path" . $year);    //if not create path

            if (is_dir("$upload_path" . $year . $month))
                mkdir(__DIR__ . "$upload_path" . $year . $month);

            if (is_dir("$upload_path" . $year . $month . $day))
                mkdir(__DIR__ . "$upload_path" . $year . $month . $day);   //untill the last folder of the day




                
//moving the uploaded pdf file in the uploads/year/month/day directory    
            $suc = Input::file('file')->move(__DIR__ . '../../../../public/ep-content/uploads/' . $year . $month . $day, Input::file('file')->getClientOriginalName());
            try {
                $page = new NewsPaperPage;
                $page->newspaper_id = Input::get('newspaper_id');
                $page->page_no = Input::get('page_no');
                $page->file_name = Input::file('file')->getClientOriginalName();
                $page->status = Input::get('Status');
                $page->save();

                return Redirect::route('newspaperpageadd', Input::get('newspaper_id'))->with('success', 'Page Uploaded Successfully');
            } catch (Exception $e) {
                return Redirect::route('400');
            }
        }
    }

    /**
     * get edit
     *
     * @return View
     */
    public function edit(NewsPaperPage $Page) {
        try {
            return view('themes/ep-admin/default1/newspaperpage/edit', compact('Page'));
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/newspaperpage/edit', compact('Page'));
        }
    }

    /**
     * post edit
     *
     * @return View
     */
    public function doedit() {
        //checking for validation 
        $data = Input::all();
        $rules = array(
            'NewspaperpageID' => 'required',
            'newspaperid' => 'required',
            'pageno' => 'required|integer|between:1,100',
            'filename' => 'required',
            'Status' => 'required'
        );
        $validator = Validator::make($data, $rules);
        //  if validation fails
        if ($validator->fails()) {
            try {
                return Redirect::route('newspaperpagelist', Input::get('newspaperid'))->with('fails', 'Unable to edit please check the required fields');
            } catch (Exception $e) {
                return Redirect::route('newspaperpagelist', Input::get('newspaperid'))->with('fails', 'Unable to edit please check the required fields');
            }
        }
        //  if validation succeed
        else {
            $page = NewsPaperPage::find(Input::get('NewspaperpageID'));
            $page->page_no = Input::get('pageno');
            $page->newspaper_id = Input::get('newspaperid');
            $page->file_name = Input::get('filename');
            $page->status = Input::get('Status');
            $page->save();

            try {
                return Redirect::route('newspaperpagelist', Input::get('newspaperid'))->with('success', 'Edited Successfully');
            } catch (Exception $e) {
                return Redirect::route('newspaperpagelist', Input::get('newspaperid'))->with('success', 'Edited Successfully');
            }
        }
    }

    /**
     * get newspaperlist
     *
     * @return View
     */
    public function pagelist(NewsPaper $newspaperID) {
        $NewsPaperPage = NewsPaperPage::all();
        try {
            return view('themes/ep-admin/default1/newspaperpage/list', compact('newspaperID','NewsPaperPage'));
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/newspaperpage/list', compact('newspaperID','NewsPaperPage'));
        }
    }

    // /**
    //  * 
    //  *
    //  * @return View
    //  */
    // public function listfunction() {
    //     $NewsPaperPage = NewsPaperPage::all();
    //     try {
    //         return View::make('themes/ep-admin/default1/newspaperpage/edit', compact('NewsPaperPage'));
    //     } catch (Exception $e) {
    //         return View::make('themes/ep-admin/default1/newspaperpage/edit', compact('NewsPaperPage'));
    //     }
    // }

    /**
     *  get delete
     *
     * @return View
     */
    public function delete(NewsPaperPage $Page) {
        try {
            return view('themes/ep-admin/default1/newspaperpage/delete', compact('Page'));
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/newspaperpage/delete', compact('Page'));
        }
    }

    /**
     * post delete
     *
     * @return View
     */
    public function dodelete() {
        $newspaperpage = NewsPaperPage::findOrFail(Input::get('id'));
        $newspaperpage->delete();
        try {
            return Redirect::route('newspaperpagelist', Input::get('newspaperID'))->with('success', 'Deleted Successfully');
        } catch (Exception $e) {
            return Redirect::route('newspaperpagelist', Input::get('newspaperID'))->with('success', 'Deleted Successfully');
        }
    }

//<?php //This function separates the extension from the rest of the file name and returns it 
// function findexts($filename) {
//  	$filename = strtolower($filename) ;
//  	$exts = split("[/\\.]", $filename) ;
//  	$n = count($exts)-1; $exts = $exts[$n];
// return $exts;
// } 
// //This applies the function to our file 
// $ext = findexts ($_FILES['uploaded']['name']) ;
// //This line assigns a random number to a variable. You could also use a timestamp here if you prefer. 
// $ran = rand () ; 
// //This takes the random number (or timestamp) you generated and adds a . on the end, so it is ready of the file extension to be appended. 
// $ran2 = $ran."."; 
// //This assigns the subdirectory you want to save into... make sure it exists! 
// $target = "images/";
//  //This combines the directory, the random file name, and the extension 
// $target = $target . $ran2.$ext;
// if(move_uploaded_file($_FILES['uploaded']['tmp_name'], $target)) 
// 	{ 
// 		echo "The file has been uploaded as ".$ran2.$ext; 
// 	} 
// 	else 
// 	{ 
// 		echo "Sorry, there was a problem uploading your file."; 
// 	} 
//  public function postAdd()
// {
//     $path = 'uploads/noticias';
//     $file = Input::file('archivo'); 
//     $archivo = value(function() use ($file){
//         $filename = str_random(10) . '.' . $file->getClientOriginalExtension();
//         return strtolower($filename);
//     });
//     $tamano = $file->getSize();
//     $upload = $file->move($path, $archivo);
//     if($upload) {
//         $inputs=Input::All();
//         $n= new Noticias;
//         $n->titulo = $inputs["titulo"];
//         $n->contenido=$inputs["contenido"];
//         $n->seo_slug=$inputs["titulo"];
//         $n->fecha=date("Y-m-d");
//         $n->foto=$archivo;
//         $n->save();
//         return Redirect::to('add');
//     } else {
//         return Redirect::to('add');
//     }
// } 
// 'NewspaperID'=>'required',		//added lately
    //'pageno'=>'required',
    // $newspaperpage=new NewsPaperPage;   //added lately
    // $newspaperpage->newspaper_id= Input::get('NewspaperID');
    // $newspaperpage->page_no= Input::get('NoOfPages');
    // $newspaperpage->status= Input::get('Status');
    //    $newspaperpage->save();
    // $file=Input::file('myfile'); 
    // $archivo = value(function() use ($file){
    //    $filename = str_random(10) . '.' . $file->getClientOriginalExtension();
    //    return strtolower($filename);
    //    });
// public function destroy($id)
//     {
//     $file = Upload::find($id);
//     $filename = Input::get('database field name for file');
//     $path = public_path().'/path/to/file/';
//     if (!File::delete($path.$filename))
//       {
//       	Session::flash('flash_message', 'ERROR deleted the File!');
//       	return Redirect::to('page name');
//       }
//     else
//       {
//       	$file->delete();
//       Session::flash('flash_message', 'Successfully deleted the File!');
//       return Redirect::to('page name');
//       }
//   }
}

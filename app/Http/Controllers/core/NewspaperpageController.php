<?php

namespace App\Http\Controllers\core;
use App\Http\Controllers\core\BaseController;
use App\models\NewsPaper;
use App\models\NewsPaperPage;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Redirect;
use Illuminate\Http\Request;
use File;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Illuminate\Http\UploadedFile;
use Exception;
use App\Http\Requests\NewsPaperPage\UpdateNewsPaperPageRequest;

/**
 * Class: NewspaperpageController
 * Class to perform various authentication operation
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class NewspaperpageController extends BaseController {


        public function __construct(){

        $this->middleware('auth');    
        $this->middleware('admin');

        }

        /**
         * get add
         *
         * @return View
         */
        public function add(NewsPaper $newspaperID) {
            // dd($newspaperID);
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
        public function update(UpdateNewsPaperPageRequest $request) { 
            try{
                $news = $request->toArray();
                NewsPaperPage::updateOrCreate(['newspaper_id' => $request->newspaper_id, 'page_no'=> $request->page_no ], $news);
                return response()->json(['success' => trans('sentence.updated_successfully')]);
            }catch(\Exception $ex){
                return response()->json(['errors', $ex->getMessage()]); 
            }             
        }

        /**
         * Handles the file upload
         *
         * @param Request $request
         *
         * @return \Illuminate\Http\JsonResponse
         *
         * @throws UploadMissingFileException
         * @throws \Pion\Laravel\ChunkUpload\Exceptions\UploadFailedException
         */
        public function uploadFile(Request $request) {
            
            // create the file receiver
            $receiver = new FileReceiver("file", $request, HandlerFactory::classFromRequest($request));

            // check if the upload is success, throw exception or return response you need
            if ($receiver->isUploaded() === false) {
                throw new UploadMissingFileException();
            }

            // receive the file
            $save = $receiver->receive();

            // check if the upload has finished (in chunk mode it will send smaller files)
            if ($save->isFinished()) {
                // save the file and return any response you need, current example uses `move` function. If you are
                // not using move, you need to manually delete the file by unlink($save->getFile()->getPathname()
                    return $this->saveFile($save->getFile(), $request);
            }

            // we are in chunk mode, lets send the current progress
            /** @var AbstractHandler $handler */
            $handler = $save->handler();

            return response()->json([
                "done" => $handler->getPercentageDone(),
            ]);
        }

        /**
         * Saves the file
         *
         * @param UploadedFile $file
         *
         * @return \Illuminate\Http\JsonResponse
         */
        protected function saveFile(UploadedFile $file, $request)
        {
                    $fileName = $file->getClientOriginalName();
                    $des_folder = explode('-', $request->hid_Date);  //date is separated in the following order
                    $year = $des_folder[0];        //year is named as the folder created
                    $month = $des_folder[1];       //similarly month
                    $day = $des_folder[2];        //& day
                    $upload_path = public_path().'/ep-content/uploads/';      //Upload path is stored in a variable
                    
                    if($year && $month && $day) {

                       File::makeDirectory($upload_path.'/'. $year .'/'. $month .'/'. $day, $mode = 0755, true, true);
                    }

                    $path = $upload_path.'/'.$year.'/'.$month.'/'.$day;
                    if($path){
                       $file->move($path, $file->getClientOriginalName());
                    } 

                    return response()->json([
                        'path' => $path,
                        'name' => $fileName,
                        'mime_type' => ['jpg', 'pdf'],
                    ]);  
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
        public function doedit(Request $request) {
            //checking for validation 
            $data = $request->all();

            // $data = Input::all();

            $rules = array(
                'NewspaperpageID' => 'required',
                'newspaperid' => 'required',
                'pageno' => 'required|integer|between:1,100',
                'filename' => 'required',
                'Status' => 'required'
            );
            $validator = Validator::make($data, $rules);
            $newspaperid = $request->newspaperid;
            //  if validation fails
            if ($validator->fails()) {
                try {
                    return Redirect::route('newspaperpagelist', $newspaperid)->with('fails', 'Unable to edit please check the required fields');
                } catch (Exception $e) {
                    return Redirect::route('newspaperpagelist', $newspaperid)->with('fails', 'Unable to edit please check the required fields');
                }
            }
            //  if validation succeed
            else {
                $page = NewsPaperPage::find($request->NewspaperpageID);
                $page->page_no = $request->pageno;
                $page->newspaper_id = $request->newspaperid;
                $page->file_name = $request->filename;
                $page->status = $request->Status;
                $page->save();

                try {
                    return Redirect::route('newspaperpagelist', $request->newspaperid)->with('success', trans('sentence.updated_successfully'));
                } catch (Exception $e) {
                    return Redirect::route('newspaperpagelist', $request->newspaperid)->with('success', trans('sentence.updated_successfully'));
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
        public function dodelete(Request $request) {
            $newspaperpage = NewsPaperPage::findOrFail($request->id);
            $newspaperpage->deleteFile();
            $newspaperpage->delete();
            try {
                return Redirect::route('newspaperpagelist', $request->newspaperID)->with('success',trans('sentence.deleted_successfully'));
            } catch (Exception $e) {
                return Redirect::route('newspaperpagelist', $request->newspaperID)->with('success', trans('sentence.deleted_successfully'));
            }
        }


}

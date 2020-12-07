<?php

namespace App\Http\Controllers\core;
use App\Http\Controllers\core\BaseController;
use Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use App\User;
use Hash;
use Illuminate\Http\Request;
/**
 * Class: AccountController
 * Class to perform various authentication operation
 *
 * @package    epaper-pdf
 * @subpackage Controller
 * @author     Ladybird <info@ladybirdweb.com>
 */
class AccountController extends BaseController {

    
    public function __construct(){

    $this->middleware('auth');    
    $this->middleware('admin');

    }

    /**
     * Get sign in
     *
     * @return View
     */
    public function getSignIn() {
        try {
            return view('themes/ep-admin/default1/account/signIn');
        } catch (Exception $e) {
            return Redirect::Route('account-sign-In');
        }
    }

    /**
     * post sign in
     *
     * @return View
     */
    public function postSignIn() {
        // checking for  validation
        $validator = Validator::make(Input::all(), array(
                    'email' => 'required|email',
                    'password' => 'required'
        ));
        //if validation fails
        if ($validator->fails()) {
            try {
                return Redirect::route('account-sign-In')
                                ->withErrors($validator)
                                ->withInput();
            } catch (Exception $e) {
                return Redirect::route('account-sign-In');
            }
        } //if validation succeed
        else {
            $remember = (Input::has('remember')) ? true : false;
            $auth = Auth::attempt(array(
                        'email' => Input::get('email'),
                        'password' => Input::get('password'),
                        'active' => 1,
                            ), $remember);

            if ($auth) {
                try {
                    return Redirect::intended('/ep-admin/newspaper/list');
                } catch (Exception $e) {
                    return Redirect::route('500');
                }
            } else {
                try {
                    return Redirect::route('account-sign-In')
                                    ->with('fails', 'Email/password wrong, or account not activated.');
                } catch (Exception $e) {
                    return Redirect::route('account-sign-In');
                }
            }
        }
        try {
            return Redirect::route('account-sign-In')
                            ->with('fails', 'there was a problem signing you in. ');
        } catch (Exception $e) {
            return Redirect::route('account-sign-In');
        }
    }

    /**
     * get signout
     *
     * @return View
     */
    public function getSignOut() {
        //  authentication logout
        Auth::logout();
        try {
            return Redirect::route('account-sign-In')->with('success', 'Successfully signed out');
        } catch (Exception $e) {
            return Redirect::route('account-sign-In')->with('success', 'Successfully signed out');
        }
    }

    /**
     * Post Create Account
     *
     * @return View
     */
    public function postCreate() {
        //checking for validation 
        $validator = Validator::make(Input::all(), array(
                    'email' => 'required|max:50|email|unique:users',
                    'username' => 'required|max:20|min:3|unique:users',
                    'password' => 'required|min:6',
                    'password_again' => 'required|same:password',
                    'authority' => 'required'
        ));
        // if validation fails
        if ($validator->fails()) {
            try {
                return view('/themes/ep-admin/default1/account.create')
                                ->withErrors($validator)
                                ->with('Input');
            } catch (Exception $e) {
                return Redirect::route('400');
            }
        }
        //if validation succceed
        else {
            $email = Input::get('email');
            $username = Input::get('username');
            $password = Input::get('password');
            $authority = Input::get('authority');
            $code = str_random(60);

            $user = User::create(array(
                        'email' => $email,
                        'username' => $username,
                        'password' => Hash::make($password),
                        'authority' => $authority,
                        'code' => $code,
                        'active' => 0
            ));
            //if user created try sending mail for user account verification
            if ($user) {
                Mail::send('/themes/ep-admin/default1/emails.auth.activate', array('link' => URL::route('account-activate', $code), 'username' => $username), function($message) use($user) {
                    $message->to($user->email, $user->username)->subject('active your account');
                });
                try {
                    return Redirect::route('account-create')->with('success', 'Account has been created! An email have been sent to activate account');
                } catch (Exception $e) {
                    return Redirect::route('400');
                }
            }
        }
    }

    /**
     * Gat Activate Code
     *
     * @return View
     */
    public function getActivate($code) {
        $user = User::where('code', '=', $code)->where('active', '=', 0);
        if ($user->count()) {
            $user = $user->first();

            //update user to active state
            $user->active = 1;
            $user->code = '';

            if ($user->save()) {
                try {
                    return Redirect::route('home')
                                    ->with('success', 'Activated! u can now sign in!');
                } catch (Exception $e) {
                    return Redirect::route('home')->with('success', 'Activated! u can now sign in!');
                }
            }
        }
        try {
            return Redirect::route('home')
                            ->with('fails', 'We could not activate your account. try again later.');
        } catch (Exception $e) {
            return Redirect::route('home')
                            ->with('fails', 'We could not activate your account. try again later.');
        }
    }

    /**
     * Get Change Password
     *
     * @return View
     */
    public function getChangePassword() {
        try {
            return view('themes/ep-admin/default1/account.password');
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/account.password');
        }
    }

    /**
     * Post Change Password
     *
     * @return View
     */
    public function postChangePassword() {
        // checking for validation 
        $validator = Validator::make(Input::all(), array(
                    'old_password' => 'required',
                    'password' => 'required|min:6',
                    'confirm_password' => 'required|same:password'
        ));
        //if validation fails
        if ($validator->fails()) {
            try {
                return Redirect::route('account-change-password')
                                ->withErrors($validator);
            } catch (Exception $e) {
                return Redirect::route('account-change-password')
                                ->withErrors($validator);
            }
        }
        // if validation succeed
        else {
            $user = User::find(Auth::user()->id);
            $old_password = Input::get('old_password');
            $password = Input::get('password');
            if (Hash::check($old_password, $user->getAuthPassword())) {
                $user->password = Hash::make($password);
                //if password saved redirect to succcesss
                if ($user->save()) {
                    try {
                        return redirect('ep-admin/account/change-password')->with('success', trans('sentence.your_password_has_been_changed'));

                    } catch (Exception $e) {
                        return Redirect::route('400');
                    }
                }
            } // else redirect to fails
            else {
                try {
                    return Redirect::route('account-change-password')
                                    ->with('fails', trans('sentence.your_old_password_is_incorrect'));
                } catch (Exception $e) {
                    return Redirect::route('500');
                }
            }
        }
        try {
            return Redirect::route('account-change-password')
                            ->with('fails',trans('sentence.your_password_could_not_be_changed'));
        } catch (Exception $e) {
            return Redirect::route('500');
        }
    }

    /**
     * Get Forgot Password
     *
     * @return View
     */
    public function getForgotPassword() {
        try {
            return view('themes/ep-admin/default1/account.forgot');
        } catch (Exception $e) {
            return view('themes/ep-admin/default1/account.forgot');
        }
    }

    /**
     * Post Forgot Password
     *
     * @return View
     */
    public function postForgotPassword() {
        $validator = Validator::make(Input::all(), array(
                    'email' => 'required|email'
        ));
        if ($validator->fails()) {
            try {
                return Redirect::route('account-forgot-password')
                                ->withErrors($validator)
                                ->withInput();
            } catch (Exception $e) {
                return Redirect::route('account-forgot-password');
            }
        } else {
            $user = User::where('email', '=', Input::get('email'));

            if ($user->count()) {
                $user = $user->first();
                //gen new code and pass
                $code = str_random(60);
                $password = str_random(10);

                $user->code = $code;
                $user->password_temp = Hash::make($password);

                if ($user->save()) {
                    Mail::send('themes/ep-admin/default1/emails.auth.forgot', array('link' => URL::route('account-recover', $code), 'username' => $user->username, 'password' => $password), function($message) use($user) {
                        $message->to($user->email, $user->username)->subject('your new password');
                    });
                    try {
                        return Redirect::route('account-forgot-password')
                                        ->with('success', 'We have sent you a new password by Email');
                    } catch (Exception $e) {
                        return Redirect::route('500')
                                        ->with('success', 'We have sent you a new password by Email');
                    }
                }
            }
        }
        try {
            return Redirect::route('account-forgot-password')
                            ->with('fails', 'Could not request new Password.');
        } catch (Exception $e) {
            return Redirect::route('account-forgot-password')
                            ->with('fails', 'Could not request new Password.');
        }
    }

    /**
     * Get Account recovery code
     *
     * @return View
     */
    public function getRecover($code) {
        $user = User::where('code', '=', $code)
                ->where('password_temp', '!=', '');
        if ($user->count()) {
            $user = $user->first();
            $user->password = $user->password_temp;
            $user->password_temp = '';
            $user->code = '';

            if ($user->save()) {
                try {
                    return Redirect::route('home')
                                    ->with('success', 'your account has been recovered');
                } catch (Exception $e) {
                    return Redirect::route('home')
                                    ->with('success', 'your account has been recovered');
                }
            }
        }
        try {
            return Redirect::route('home')
                            ->with('fails', 'could not recover your account.');
        } catch (Exception $e) {

            return Redirect::route('home')
                            ->with('fails', 'could not recover your account.');
        }
    }

    







    /**
     * Get Create Admin Account
     *
     * @return View
     */
    public function getAdmin() {
                try {
                     return view('themes/ep-admin/default1/account.create');
                } catch (Exception $e) {
                     return Redirect::Route('401');
                }
    }

    /**
     * Post Admin Account
     *
     * @return View
     */
    public function postAdmin(Request $request){
        try {
                //checking for validation 
                $validator = Validator::make($request->all(),[
                            'first_name' =>'required',
                            'last_name' =>'required',
                            'email' => 'required|max:50|email|unique:users',
                            'password' => 'required|min:8',
                            'password_again' => 'required|same:password',
                            'authority' => 'required',
                            'agent_tzone' => 'required',
                ]);
                if ($validator->fails()) {
                        return view('/themes/ep-admin/default1/account.create')
                                    ->withErrors($validator)
                                    ->with('Input');
                }
                User::create([ 'name' => $request->name, 'first_name' => $request->first_name, 
                               'last_name'=>$request->last_name, 'email' => $request->email, 
                               'user_name'=> $request->user_name, 'password' => Hash::make($request->password), 
                               'authority' => $request->authority, 'agent_tzone'=> $request->agent_tzone ]);
                return Redirect::route('adminlist')->with('success', trans('sentence.account_has_been_created'));
                    
        } catch (Exception $e) {
                return Redirect::route('account-create')->with('fails', $e->getMessage())->withInput();  
        }
    }

    /**
     * Get Edit Admin
     *
     * @return View
     */
    public function getEdit($id){
        try {
            $user = User::findOrFail($id);
                return view('themes/ep-admin/default1/account.edit', compact('user'));
            }catch (Exception $e) {
                return Redirect::Route('401');
            }
    }

     /**
     * Post Admin Account
     *
     * @return View
     */
    public function patchAdmin($id, Request $request){
        try {
                //checking for validation 
                $validator = Validator::make($request->all(),[
                            'first_name' =>'required',
                            'last_name' =>'required',
                            'email' => 'required|max:50|email|unique:users,email,'.$id,
                            'authority' => 'required',
                            'agent_tzone' => 'required',
                ]);

                if ($validator->fails()) {
                         $user = User::findOrFail($id);
                        return view('themes/ep-admin/default1/account.edit',compact('user'))
                                    ->withErrors($validator)
                                    ->with('Input');
                }
                User::where('id',$id)->update(['first_name' => $request->first_name, 'last_name' => $request->last_name,
                                                'email' => $request->email, 'authority'=>$request->authority, 
                                                'agent_tzone' => $request->agent_tzone ]);
                return Redirect::route('adminlist')->with('success', trans('sentence.account_has_been_updated'));            
        } catch (Exception $e) {
                return Redirect::route('account-edit')->with('fails', $e->getMessage());  
        }
    }

    /**
     * delete admin
     *
     */
    public function deleteAdmin($id) {
       try {
            $user = User::findOrFail($id);
            $user->delete();
            return Redirect::route('adminlist')
                            ->with('success',trans('sentence.account_has_been_deleted'));
       } catch (Exception $ex) {
            return Redirect::back()->with('fails', $ex->getMessage());
       }          
    }

    /**
     * Get adminlist 
     * @return View
     */
    public function adminList() {
                try {
                     return view('themes/ep-admin/default1/account.list');
                } catch (Exception $e) {
                     return Redirect::Route('401');
                }
    }

    /**
     * get yajra list of all admin
     */
    public function getAdminList() {

            return \DataTables::Collection(User::all(['id', 'first_name', 'last_name', 'email','authority']))
        
                    ->addColumn('name', function($model) {
                        return '<span>'. ucfirst($model->first_name).'&nbsp;'.ucfirst($model->last_name).'</span>';   
                    })
                    ->addColumn('email', function($model){
                        return '<span>'. $model->email  .'</span>';
                    })
                    ->addColumn('role', function($model) {
                        return '<b style=color:green;>' . ucfirst($model->authority) . '</b>';                
                    })
                    ->addColumn('action', function($model) {
                        $edit   ='<a href='.url('ep-admin/edit/'.$model->id).' class="btn btn-warning btn-flat">'. trans('sentence.edit') .'</a>&nbsp;&nbsp;&nbsp;';
                        $delete = '<a href='.url('ep-admin/delete/'.$model->id) .' class="btn btn-danger btn-flat">'.trans('sentence.delete') .'</a>&nbsp;&nbsp;&nbsp;';
                        if($model->id == 1){
                            return $edit;
                        }else{
                            return $edit.$delete;
                        }
                    })
                    ->rawColumns(['name', 'email', 'role', 'action'])
                    ->make();
    }

}

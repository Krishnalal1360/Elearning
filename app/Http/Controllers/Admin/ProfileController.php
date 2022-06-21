<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmployeeManagerCreate;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use Image;
use File;
use Hash;
use DB;
/**
 * Class ProfileController.
 */
class ProfileController extends Controller
{
    /**
     * @var model
     
     */
    protected $model;
    
    /**
     * ProfileController constructor.
     *
     * @param model $model
     * @param masterBranchModel $masterBranchModel
     * @param branchUserModel $branchUserModel
     
     */
    public function __construct()
    {
        $this->model = new User;
    }


    /**
     * ProfileController password change method.
     *
     */
    public function password_change()
    {
        return view('admin.pages.profile.password');            
    }


    /**
     * ProfileController update password method.
     *
     */
    public function update_password(Request $req)
    {
        if ($req->post()) {
            $id = Auth::guard('admin')->user()->id;
            $user = $this->model->where('id', $id)->first();
            $update = 0;

            if($user){
                if(Hash::check($req->old_password, $user->password)){
                    $data['password'] = Hash::make($req->password);
                    $data['show_password'] = $req->password;
                    $update = $this->model->where('id', $id)->update($data);
                    if($update){
                        $response = array('status' => 200, 'message' => 'User Password Update Successfully', 'result' => []);
                    }else{
                        $response = array('status' => 201, 'message' => 'User Password Not Update Successfully', 'result' => []);
                    }
                }else{
                    $response = array('status' => 202, 'message' => 'Old password is not matched', 'result' => []);
                }
                
            }else{
                $response = array('status' => 201, 'message' => 'User Not Found', 'result' => []);
            }
        }else{
            $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
        }

        return response()->json($response);
        die;
    }


    // public function uploadAvatar(Request $req){
    //     if ($req->hasFile('image')) {
    //         $filename = $req->image->getClientOriginalName();
    //         $req->image->storeAs('admin/images/avatars',$filename,'public');
    //         user::find($req)->upadate(['avatar' => $filename]);
    //     }
        
    //     return redirect()->back();
    // }

}

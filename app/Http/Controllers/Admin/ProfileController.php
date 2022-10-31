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
     * ProfileController profile page method.
     *
     */
    public function profile()
    {
        $user = $this->model->where('id', Auth::guard('admin')->user()->id)->first();
        return view('admin.pages.profile.edit')
                    ->withUser($user);
    }
    /**
     * ProfileController profile update method.
     *
     */
    public function update_profile(Request $req)
    {
        if ($req->post()) {
            $name = $req->name;
            $update_arr = [
                'name' => $name
            ];
            

            $filename = '';
            if($req->file('avatar')){
                if($req->file('avatar')->isValid()){
                    $file = $req->file('avatar');
                    if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                        // $image_info = getimagesize($file);
                        // if($image_info){
                        //     if($image_info[0] >= 250 && $image_info[1] >= 250){
                                $filename = time().'.'.$file->getClientOriginalExtension();
                                $path = 'avaters';
                                $destination = public_path('admin/images/avaters');
                                $upload_location = $path.'/'.$filename;
                                $img = Image::make($file->getRealPath());
                                $img->fit(250, 250, function ($constraint) {
                                    $constraint->aspectRatio();
                                })->save($destination.'/'.$filename);
                        //     }
                        // }
                    }
                }
            }
            if($filename){
                $update_arr['avater'] = $filename;
            }

            $update = $this->model->where('id', Auth::guard('admin')->user()->id)->update($update_arr);

            if($update){
                $response = array('status' => 200, 'message' => 'User Profile Update Successfully', 'result' => []);
            }else{
                $response = array('status' => 201, 'message' => 'user profile not updated', 'result' => []);
            }
        }else{
            $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
        }

        return response()->json($response);
        die;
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

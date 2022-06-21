<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterBranch;
use App\Models\MasterState;
use App\Models\GenUser;
use App\Models\LoanAppData;
use Illuminate\Support\Facades\Mail;
use Image;
use DB;
use Auth;
use File;
use Illuminate\Support\Facades\Validator;

class EmailController extends Controller
{


    public function email_activate($id)
    {
       // dd($id);
        $id = base64_decode($id);
        $user = GenUser::where('id', $id)->first();
        //dd($user);
       
            $update = GenUser::where('id', $id)->update(['is_email_active' => 1, 'email_verified_at' => date('Y-m-d H:i:s')]);
            
            if($update)
            {
                
                return view('success');
            }else{
                return view('error');
            }
                   
                  
               
      
    }

    public function email_verification($id)
    {
        $id = base64_decode($id);
        $user = GenUser::where('id', $id)->first();
        if($user){
            $update = GenUser::where('id', $id)->update(['is_email_active' => 1, 'email_verified_at' => date('Y-m-d H:i:s')]);
            if($update){
                return view('success');
            }else{
                return view('error');
            }
        }else{
            return view('error');
        }
    }
    

    
}


<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class VerificationController extends Controller
{
    /**
     * VerificationController index method.
     *
    */
    public function index(Request $req){
        $id = base64_decode($req->id);       
        $studentdata = Student::where('id',$id)->first();
        return view('admin.auth.verify',compact(['studentdata']));
    }
    /** VerificationController verified method.
     *
     * @param $req
     *
     * @return json
     */
    public function verified(Request $req){
        try{             
            $id = base64_decode(base64_decode($req->sid));            
            $success = Student::where('id', $id)->update(['email_verified' => 1,'status' => 1,'email_verified_at' => date('Y-m-d')]);            
            return redirect(route('student.email.verication.link',base64_encode($id)));
        }
        catch(Exception $ex) {
            return response()->json(['success' => false, 'result' => [] ], 201);
        }
    }
}

<?php

namespace App\Http\Controllers\API\v1\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use DB, Hash, Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Tymon\JWTAuth\Exceptions\JWTException;
use Image;
use Exception;
use App\Traits\ApiResponseTrait;
use App\Traits\CommonTrait;
use App\Services\DefaultServices;
use App\Library\ApiHelpers;
use App\Models\Student;
use App\Models\Studentdevicetoken;
use App\Models\Degreetype;
use App\Models\Classtype;
use App\Models\Tradetype;
use App\Models\Category;
use Laravel\Passport\Token;

class AuthController extends Controller
{
    use ApiHelpers;

    protected $defaultServices;
    protected $apiKey;

    // public function __construct(DefaultServices $defaultServices)
    // {
    //     $this->defaultServices = $defaultServices;
    // }
    public function signup(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'uname' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'full_name' => 'required',
            'email' => 'required|email',
            //  'email_verified_at' => 'required',
            //  'email_verified' => 'required',
            'mobile' => 'required',
            //'mobile_verified' => 'required',
            'status' => 'required',
            'educational_board' => 'required',
            'college_name' => 'required',
            'category_id' => 'required',
            //'batch_id'=>'required',
            'class_type_id' => 'required',
            'degree_type_id' => 'required',
            'trade_type_id' => 'required',
            // 'isactive'=>'required',
            'password' => 'required',
            // 'confirm_password' => 'required|same:password',
            'device_type' => 'required',
            'device_token' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Error validation', $validator->errors());
        }


        $input = $request->all();
        $studentData = [];
        $studentDataDevice = [];
        $success = [];
        //check email exits or not
        $existemail = Student::where('email', $input['email'])->count();
        // dd($existemail);
        if ($existemail > 0) {
            return $this->sendError('email already exits', ['error' => 'email already exits'], 400);
        }
        //check number exits or not
        $existnumbr = Student::where('mobile', $input['mobile'])->count();
        if ($existnumbr > 0) {
            return $this->sendError('number already exits', ['error' => 'number already exits'], 400);
        }

        $studentData['uname'] = $input['uname'];
        $studentData['first_name'] = $input['first_name'];
        $studentData['last_name'] = $input['last_name'];
        $studentData['full_name'] = $input['full_name'];
        $studentData['email'] = $input['email'];
        // $studentData ['email_verified_at'] =$input['email_verified_at'];
        // $studentData['email_verified'] = $input['email_verified'];
        $studentData['mobile'] = $input['mobile'];
        // $studentData['mobile_verified'] = $input['mobile_verified'];
        $studentData['password'] = Hash::make($input['password']);
        $studentData['status'] = $input['status'];
        $studentData['educational_board'] = $input['educational_board'];
        $studentData['college_name'] = $input['college_name'];
        $studentData['category_id'] = $input['category_id'];
        // $studentData['batch_id'] = $input['batch_id'];
        $studentData['class_type_id'] = $input['class_type_id'];
        $studentData['degree_type_id'] = $input['degree_type_id'];
        $studentData['trade_type_id'] = $input['trade_type_id'];
        $studentData['isactive'] = 1;


        //register student data 
        $student = Student::create($studentData);

        $studentDataDevice['student_id'] = $student->id;
        $studentDataDevice['device_type'] = $input['device_type'];
        $studentDataDevice['device_token'] = $input['device_token'];
        $studentDataDevice['login_status'] = 1;
        $studentDataDevice['is_active'] = 1;
        //create device token 
        $studentdevicetoken = Studentdevicetoken::create($studentDataDevice);
        $studentCat = Category::where('id', $student->category_id)->first();
        $studentClss = Classtype::where('id', $student->class_type_id)->first();
        $studentDgree = Degreetype::where('id', $student->degree_type_id)->where('class_type_id', $student->class_type_id)->first();
        $studentTrde = Tradetype::where('id', $student->trade_type_id)->where('class_type_id', $student->class_type_id)->where('degree_type_id', $student->degree_type_id)->first();



        $success['student_data'] =  $student;
        $success['student_category'] =  $studentCat;
        $success['student_class'] =  $studentClss;
        $success['student_degree'] =  $studentDgree;
        $success['student_trade'] =  $studentTrde;

        return $this->sendResponse($success, 'Student created successfully.');
    }
    public function signin(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
            'device_token' => 'required',
            'device_type' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];
        $checkexistUser = '';

        //student is authenticated or not
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $checkexistUser = Token::where('user_id', Auth::user()->id)
                ->count();
            //  dd($checkexistUser);
            if ($checkexistUser > 0) {
                $userTokenRemove = Token::where('user_id', Auth::user()->id)
                    ->update(['revoked' => true]);

                return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
            } else {
                // dd(Auth::user()->id);

                $student = Student::findOrFail(Auth::user()->id);
                $studentCat = Category::where('id', $student->category_id)->first();
                $studentClss = Classtype::where('id', $student->class_type_id)->first();
                $studentDgree = Degreetype::where('id', $student->degree_type_id)->where('class_type_id', $student->class_type_id)->first();
                $studentTrde = Tradetype::where('id', $student->trade_type_id)->where('class_type_id', $student->class_type_id)->where('degree_type_id', $student->degree_type_id)->first();

                //update device token 
                $device_token = Studentdevicetoken::where('student_id', Auth::user()->id)->update([
                    'device_token' => $request->device_token,
                    'device_type' => $request->device_type,
                    'login_status' => 1,
                    'is_active' => 1
                ]);



                //create access token 
                $success['token'] =  Auth::user()->createToken('StudentApp')->accessToken;
                $success['student_data'] =  $student;
                $success['student_category'] =  $studentCat;
                $success['student_class'] =  $studentClss;
                $success['student_degree'] =  $studentDgree;
                $success['student_trade'] =  $studentTrde;
                return  $this->onSuccess($success, "Logged in", 200);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    public function logout(Request $request)
    {

        if (Auth::check()) {
            //remove device token 
            $device_token = Studentdevicetoken::where('student_id', Auth::user()->id)->delete();
            //remove access token 
            Auth::user()->token()->revoke();

            //  Auth::user()->tokens->each(function($token, $key) {
            //    $token->delete();
            //  });

            return $this->sendResponse('Logged out', 'Logged out');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
}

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
use App\Models\StudentDeviceToken;
use App\Models\DegreeType;
use App\Models\ClassType;
use App\Models\TradeType;
use App\Models\Category;
use Laravel\Passport\Token;

class AuthController extends Controller
{
    use ApiHelpers;
    protected $defaultServices;
    protected $apiKey;
    /**
     * AuthController signup method.
     *
     */
    public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uname' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'full_name' => 'required',
            'email' => 'required|email|unique:students',
            //  'email_verified_at' => 'required',
            //  'email_verified' => 'required',
            'mobile' => 'required|unique:students',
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
        $studentData['isactive'] = 0;
        //register student data 
        $student = Student::create($studentData);
        $studentDataDevice['student_id'] = $student->id;
        $studentDataDevice['device_type'] = $input['device_type'];
        $studentDataDevice['device_token'] = $input['device_token'];
        $studentDataDevice['login_status'] = 1;
        $studentDataDevice['is_active'] = 1;
        //create device token 
        $studentdevicetoken = StudentDeviceToken::create($studentDataDevice);
        $studentCat = Category::where('id', $student->category_id)->first();
        $studentClss = ClassType::where('id', $student->class_type_id)->first();
        $studentDgree = DegreeType::where('id', $student->degree_type_id)->where('class_type_id', $student->class_type_id)->first();
        $studentTrde = TradeType::where('id', $student->trade_type_id)->where('class_type_id', $student->class_type_id)->where('degree_type_id', $student->degree_type_id)->first();
        $success['student_data'] =  $student;
        $success['student_category'] =  $studentCat;
        $success['student_class'] =  $studentClss;
        $success['student_degree'] =  $studentDgree;
        $success['student_trade'] =  $studentTrde;
        return $this->sendResponse($success, 'Student created successfully.');
    }
    /**
     * AuthController signin method.
     *
     */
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
            Auth::user()->tokens->each(function ($token, $key) {
                $token->delete();
            });
            $student = Student::findOrFail(Auth::user()->id);
            $student->update([
                'isactive'=>1,
            ]);
            $studentCat = Category::where('id', $student->category_id)->first();
            $studentClss = ClassType::where('id', $student->class_type_id)->first();
            $studentDgree = DegreeType::where('id', $student->degree_type_id)->where('class_type_id', $student->class_type_id)->first();
            $studentTrde = TradeType::where('id', $student->trade_type_id)->where('class_type_id', $student->class_type_id)->where('degree_type_id', $student->degree_type_id)->first();
            //update device token 
             $device_token = StudentDeviceToken::where('student_id', Auth::user()->id)->update([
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
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    /**
     * AuthController logout method.
     *
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            //remove device token 
            $device_token = StudentDeviceToken::where('student_id', Auth::user()->id)->delete();
            //remove access token 
            Auth::user()->tokens->each(function ($token, $key) {
                $token->delete();
            });
            return $this->sendResponse('Logged out', 'Logged out');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
}

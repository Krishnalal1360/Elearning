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
use App\Mail\StudentVerificationMail;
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
use App\Repositories\SmsRepository;
use App\Jobs\EmailVerifyRegister;
use App\Models\Notification;

class AuthController extends Controller
{
    use ApiHelpers;
    protected $from_mail;
    protected $company_name;
    protected $smsRepository;

    public function __construct(SmsRepository $smsRepository)
    {
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
        $this->smsRepository = $smsRepository;
    }

    /**
     * AuthController signup method.
     *
     */
    public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'full_name' => 'required',
            'email' => 'required|email|unique:students',
            'mobile' => 'required|digits:10|unique:students',
            'educational_board' => 'required',
            'college_name' => 'required',
            'class_type_id' => 'required',
            'degree_type_id' => 'required',
            'trade_type_id' => 'required',
            'password' => 'required|min:6',
            'flag' => 'required',
            'device_type' => 'required',
            'device_token' => 'required',
        ]);
        if ($validator->fails()) {

            return $this->sendError('Error validation', $validator->errors(), 400);
        }
        $input = $request->all();
        $studentData = [];
        $studentDataDevice = [];
        $success = [];
        $splitename = explode(" ", $input['full_name']);
        if (count($splitename) > 1) {
            $fname = $splitename[0];
            $lname = $splitename[1];
        } else {
            $fname = $input['full_name'];
            $lname = '';
        }

        $studentData['uname'] = $fname;
        $studentData['first_name'] = $fname;
        $studentData['last_name'] = $lname;
        $studentData['full_name'] = $input['full_name'];
        $studentData['email'] = $input['email'];
        // $studentData ['email_verified_at'] =$input['email_verified_at'];
        $studentData['email_verified'] = 0;
        $studentData['mobile'] = $input['mobile'];
        if($input['flag'] == 1){
            $studentData['mobile_verified'] = 1;
        }else{
            $studentData['mobile_verified'] = 0;
        }
        
        $studentData['password'] = Hash::make($input['password']);
        $studentData['status'] = 0;
        $studentData['educational_board'] = $input['educational_board'];
        $studentData['college_name'] = $input['college_name'];
      //  $studentData['category_id'] = 0;
        // $studentData['batch_id'] = $input['batch_id'];
        $studentData['class_type_id'] = $input['class_type_id'];
        $studentData['degree_type_id'] = $input['degree_type_id'];
        $studentData['trade_type_id'] = $input['trade_type_id'];
        $studentData['isactive'] = 0;
        //register student data 
        $student = Student::create($studentData);
        if ($student) {
            $studentDataDevice['student_id'] = $student->id;
            $studentDataDevice['device_type'] = $input['device_type'];
            $studentDataDevice['device_token'] = $input['device_token'];
            $studentDataDevice['login_status'] = 0;
            $studentDataDevice['is_active'] = 1;
            //create device token 
            $studentdevicetoken = StudentDeviceToken::create($studentDataDevice);
            $student_id = $student->id;
            // $notification['user_id'] = $student->id;
            // $notification['message'] = 'You have registered successfully by mobile ' . $student->first_name.$student->last_name.' Today!';
            // $notification['type'] = 1;
            // $notification['product_type_id']=$student->id;
            // $notification['product_type']=0;
            // $notification['created_at'] = date('Y-m-d H:i:s');
            // $notification['updated_at'] = date('Y-m-d H:i:s');
            
            Notification::create([
                'user_id'=>$student->id,
                'message' => 'You have registered successfully by mobile ' . $student->first_name.$student->last_name.' Today!',
                'type' => 1,
                'product_type_id'=>$student->id,
                'product_type'=>0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
           
            try {
                $from_mail =  config()->get('services.sitesettings.from_mail');
                $view_name = 'emails.successRegister';
                $to_email = $student->email;
                $to_name  = $student->full_name;
                $subject = 'Your Have Successfully Register';
                $mail_data = array(
                    'studnt_id'        => $student->id,
                    'email_verified'   => $student->email_verified,
                    'full_name'  => $student->full_name,
                    'contactemail' =>  $from_mail,
                );
                $this->smsRepository->sendEmail($to_email, $to_name, $subject, $mail_data, $view_name);
                // $job = EmailVerifyRegister::dispatch($student_id)
                //     ->onQueue('email_verify');
            } catch (\Exception $e) {
            }
            return $this->onSuccess('Student created successfully.', 'Student created successfully.', 200);
        } else {
            return $this->sendError('something went wrong.', ['error' => 'something went wrong.'], 400);
        }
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
        $checkLoginStudentStatus = Student::where('email', $request->email)->first();
        // dd($request->email);
        if ($checkLoginStudentStatus) {
            if (Hash::check($request->password, $checkLoginStudentStatus->password)) {
                // if ($checkLoginStudentStatus->status == 1) {
                //  if ($checkLoginStudentStatus->email_verified  == 1) {
                //student is authenticated or not
                if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {

                    Auth::user()->tokens->each(function ($token, $key) {
                        $token->delete();
                    });
                    $student = Student::findOrFail(Auth::user()->id);
                    $student->update([
                        'isactive' => 1,
                    ]);

                    //update device token 
                    $device_token = StudentDeviceToken::where('student_id', Auth::user()->id)->update([
                        'device_token' => $request->device_token,
                        'device_type' => $request->device_type,
                        'login_status' => 1,
                        'is_active' => 1
                    ]);
                    //create access token 
                    $success['token'] =  Auth::user()->createToken('StudentApp')->accessToken;

                    return  $this->onSuccess($success, "Logged in", 200);
                } else {
                    return $this->sendError('something went wrong.', ['error' => 'something went wrong.'], 400);
                }
            } else {
                return $this->sendError('wrong password.', ['error' => 'wrong password'], 400);
            }
            // } else {
            //     return $this->sendError('email not varified.', ['error' => 'email not varified'], 400);
            // }
            // } else {
            //     return $this->sendError('Contact admin.', ['error' => 'Contact admin'], 400);
            // }
        } else {
            return $this->sendError('You are not registered student.', ['error' => 'You are not registered student'], 400);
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
            return $this->onSuccess('Logged out', 'Logged out', 200);
        } else {
            return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
        }
    }
    /**
     * AuthController Unauthorised method.
     *
     */
    public function Unauthorised(Request $request)
    {
        return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
    }
    /**
     * AuthController VerifyUser method.
     *
     */
    public function verifyUser(Request $request)
    {

        if (Auth::check()) {
            // dd('k');
            //check device token 

            // dd($device_token);
            // //check access token 
            $token = Token::findOrFail(Auth::user()->tokens);
            // dd($token);
            if ($token) {
                return $this->onSuccess('user exist', 'user exist', 200);
            } else {
                return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    public function deleteStudent($email)
    {
        $success = [];

        $student = Student::where('email', $email)->first();
        if ($student) {
            $delete = $student->delete();
            if ($delete) {
                return $this->onSuccess('student delete successfully', 'student delete successfully', 200);
            } else {
                return $this->sendError('student not deleted successfully.', ['error' => 'student not deleted successfully'], 400);
            }
        } else {
            return $this->sendError('student not found.', ['error' => 'student not found'], 400);
        }
    }
   
}

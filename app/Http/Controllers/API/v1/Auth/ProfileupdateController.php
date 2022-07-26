<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
use App\Models\ClassType;
use App\Models\Category;
use App\Models\DegreeType;
use App\Models\TradeType;
use App\Mail\StudentVerificationMail;
use App\Repositories\SmsRepository;
use App\Jobs\EmailVerifyRegister;
use App\Models\SiteSetting;
class ProfileupdateController extends Controller
{
    use ApiHelpers;
    protected $from_mail;
    protected $company_name;
    protected $smsRepository;
    protected $apiKey;
    public function __construct(SmsRepository $smsRepository)
    {

        $this->apiKey = SiteSetting::where('slug', '2_factor_api_key')->first()->value;
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
        $this->smsRepository = $smsRepository;
    }

    /**
     * ProfileupdateController profile update method.
     *
     */
    public function getProfile()
    {
        if (Auth::check()) {
            $success = [];
            $studentData = [];
            $studentCat = '';
            $student = Student::findOrFail(Auth::user()->id);
           
            //profile update
            if ($student) {
               // dd($student);
                 $classType=ClassType::findOrFail($student->class_type_id);
                 $degreeType = DegreeType::findOrFail($student->degree_type_id);
                // dd($student->trade_type_id);
                 $tradeType = TradeType::findOrFail($student->trade_type_id);
                
                if($student->category_id){
                   $studentCat= $student->getCategoryApi()->pluck('name')->first(); 
                }
                $success['student'] =  $student?? '';
                 $success['student']['profile_picture'] =  $student->profile_picture?? '';
                 $success['student_degree'] =  $degreeType->degree_name?? '';
                 $success['student_trade'] =  $tradeType->trade_name?? '';
                 $success['stydent_class'] =  $classType->class_name?? '';
                 $success['stydent_class_id'] =  $classType->id?? '';
                $success['stydent_category'] =$studentCat?? '';
                return $this->onSuccess($success, 'Get profile Successfully', 200);
            } else {
                return $this->sendError('student data not found.', ['error' => 'student data not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    public function profileUpdate(Request $request)
    {
        if (Auth::check()) {
            $success = [];
            $studentData = [];
            $input = $request->all();
            $findStudentData = Student::findOrFail(Auth::user()->id);

            //profile update
            if ($findStudentData) {

                if (!empty($input['full_name'])) {
                    $splitename = explode(" ", $input['full_name']);
                    $studentData = array_merge($studentData, ['full_name' => $input['full_name']]);
                    $studentData = array_merge($studentData, ['uname' => $splitename[0]]);
                    $studentData = array_merge($studentData, ['first_name' => $splitename[0]]);
                    $studentData = array_merge($studentData, ['last_name' => $splitename[0]]);
                }
                if (!empty($input['email'])) {
                    $studentData = array_merge($studentData, ['email' => $input['email']]);
                    $studentData = array_merge($studentData, ['email_verified' => 0]);
                    try {
                        $job = EmailVerifyRegister::dispatch($findStudentData->id)
                            ->onQueue('email_verify');
                    } catch (\Exception $e) {
                    }
                }
                if (!empty($input['mobile'])) {
                    $studentData = array_merge($studentData, ['mobile' => $input['mobile']]);
                    $studentData = array_merge($studentData, ['mobile_verified' => 0]);
                }

                if (!empty($input['educational_board'])) {
                    $studentData = array_merge($studentData, ['educational_board' => $input['educational_board']]);
                }
                if (!empty($input['college_name'])) {
                    $studentData = array_merge($studentData, ['college_name' => $input['college_name']]);
                }

                if (!empty($input['class_type_id'])) {
                    $studentData = array_merge($studentData, ['class_type_id' => $input['class_type_id']]);
                }
                if (!empty($input['degree_type_id'])) {
                    $studentData = array_merge($studentData, ['degree_type_id' => $input['degree_type_id']]);
                }
                if (!empty($input['trade_type_id'])) {
                    $studentData = array_merge($studentData, ['trade_type_id' => $input['trade_type_id']]);
                }
                $findStudentData->update($studentData);
                return $this->onSuccess('Profile Update Successfully', 'Profile Update Successfully', 200);
            } else {
                return $this->sendError('student data not found.', ['error' => 'student data not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * ProfileupdateController change password method.
     *
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:6',
            'new_password' => 'required|min:6|different:password',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];
        if (Auth::check()) {
            $student = Student::findOrFail(Auth::user()->id);
            if (Hash::check($request->password, $student->password)) {
                $student->fill([
                    'password' => Hash::make($request->new_password)
                ])->save();
                return $this->onSuccess('password change successfully', 'password change successfully', 200);
            } else {
                return $this->sendError('please enter your current password', ['error' => 'please enter your current password'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * ProfileupdateController image upload method.
     *
     */
    public function imageUpload(Request $request)
    {

        $success = [];
        $data = [];
        $validator = Validator::make($request->all(), [
            'image' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }

        if (Auth::check()) {
            $findStudentData = Student::findOrFail(Auth::user()->id);
            if ($request->hasFile('image')) {
                $student = Student::findOrFail(Auth::user()->id);
                $file = $request->file('image');
                $image = \Image::make($file);
                $image->orientate();
                $imageName = 'student' . time() . "." . $file->getClientOriginalExtension();

                $rootFolderPath = public_path('student_pic/');
                if ($student->profile_pic) {
                    @unlink(public_path('student_pic/' . $student->profile_pic)); //unlik uploaded file
                }

                $image->save($rootFolderPath . $imageName);

                $data['profile_pic'] =  $imageName;
            }
            $update_status = $student->update($data);

            if ($update_status) {
               
                $success['profile_pic']=$student->profile_picture;
                return $this->onSuccess($success, 'profile image change successfully', 200);
            } else {
                return $this->sendError('profile image not uploaded successfully', ['error' => 'profile image not uploaded successfully'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * ProfileupdateController add category method.
     *
     */
    public function categoryAdd(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];
        if (Auth::check()) {
            $student = Student::findOrFail(Auth::user()->id);
            $student->fill([
                'category_id' => $request->category_id
            ])->save();
            return $this->onSuccess('category update successfully', 'category update successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
   
      /**
     * ProfileupdateController number verify .
     *
     */
    public function numberVerifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'number' => 'required',
            'country_code' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];  
        $api_key = $this->apiKey;
        try{
            $url = "https://2factor.in/API/V1/" . $api_key . "/SMS/+" . $request->country_code . "" . $request->number . "/AUTOGEN";
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); //raw output
            $result = curl_exec($curl);
            $success['response'] = json_decode(strtolower($result));
            return $this->onSuccess($success, 'otp send', 200);
        }catch (Exception $e){
            return $this->sendError('otp not send.', ['error' => 'otp not send'], 400);
        }
       
    }
    /**
     * ProfileupdateController number verify .
     *
     */
    public function otpVerify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
            'sms_details' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];  
        $api_key = $this->apiKey;
       
            $url = "https://2factor.in/API/V1/" . $api_key . "/SMS/VERIFY/" . $request->sms_details . "/" . $request->otp;
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); //raw output
            $result = curl_exec($curl);
            $data = json_decode(strtolower($result), TRUE);
            if ($data['details'] == "otp matched") {
                $student = Student::findOrFail(Auth::user()->id);
                $student->update([
                    'mobile_verified'=>1,
                ]);
                $success['response'] = json_decode(strtolower($result));
                return $this->onSuccess($success, 'number verified', 200);
            }else{
                return $this->sendError('number not verified.', ['error' => 'number not verified'], 400);
            }
           
       
       
    }
}

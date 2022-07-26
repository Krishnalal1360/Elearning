<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB, Hash, Mail;
use Illuminate\Support\Facades\Password;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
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
use App\Models\SiteSetting;
use App\Repositories\SmsRepository;
use App\Jobs\EmailVerifyRegister;

class ForgetPasswordController extends Controller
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
     * ForgetPasswordController reset password method.
     *
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'email' => 'required',
            ]
        );
        if ($validator->fails()) {
            return $this->sendError('Error validation', $validator->errors(), 400);
        }
        $student = Student::where('email', $request->email)->first();
        if ($student) {
            // $studentEmail = base64_encode($student->email);
            // $cUrl = url('/') . '/api/v1/reset-password/';
            // $url = $cUrl . $studentEmail;
            //$password=str::random(6);
            $pa = substr(md5(microtime()), 0, 10);
            //dd($pa);
            // $password='12345678';
            $changePass = $student->fill([
                'password' => Hash::make($pa)
            ])->save();
            if ($changePass) {
                $to_email = $student->email;
                $to_name  = $student->full_name;
                $subject = 'Please Reset Your Password';
                $from_mail = $this->from_mail;
                $company_name = $this->company_name;
                $mail_data = array(
                    //   'url'        => $url,
                    'password' => $pa,
                );
                $view_name = 'emails.forgetPassword';
                try {

                    $this->smsRepository->sendEmail($to_email, $to_name, $subject, $mail_data, $view_name);

                    return $this->onSuccess('password reset link send', 'password reset link send', 200);
                } catch (\Exception $e) {
                    return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
                }
            } else {
                return $this->sendError('password not change.', ['error' => 'password not change'], 400);
            }
        } else {
            return $this->sendError('email not registered.', ['error' => 'email not registered'], 400);
        }
    }
    /**
     * ForgetPasswordController forgot password method.
     *
     */
    public function forgetPassword(Request $request, $email)
    {
        $validator = Validator::make(
            $request->all(),
            [

                'password' => 'required|min:6',
                'email' => 'required',

            ]
        );
        if ($validator->fails()) {
            return $this->sendError('Error validation', $validator->errors(), 400);
        }
        $studentEmail = base64_decode($email);
        $student = Student::where('email', $studentEmail)->first();
        if ($student) {
            $student->fill([
                'password' => Hash::make($request->password)
            ])->save();
            return $this->onSuccess('password change', 'password change', 200);
        } else {
            return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
        }
    }
    /**
     * ForgetPasswordController verify email method.
     *
     */
    public function verifyEmail($id)
    {

        try {
            $sid = base64_decode($id);
            $success = Student::where('id', $sid)->update(['email_verified' => 1, 'status' => 1, 'email_verified_at' => date('Y-m-d')]);
            return view('emails.emailVerifySuccess');
        } catch (Exception $ex) {
            return view('emails.emailNotVerify');
        }
    }
    /**
     * ForgetPasswordController resend verify email.
     *
     */
    public function resendverifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];
        $student = Student::where('email', $request->email)->first();
        if ($student) {
            try {
                $job = EmailVerifyRegister::dispatch($student->id)
                    ->onQueue('email_verify');
                return $this->onSuccess('verify email sent successfully', 'verify email sent successfully', 200);
            } catch (\Exception $e) {
                return $this->onSuccess('verify email not sent successfully', 'verify email not sent successfully', 200);
            }
        } else {
            return $this->sendError('student not found.', ['error' => 'student not found'], 400);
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
                $success['response'] = json_decode(strtolower($result));
                $success['flag']=1;
                return $this->onSuccess($success, 'number verified', 200);
            }else{
                return $this->sendError('number not verified.', ['error' => 'number not verified'], 400);
            }
           
       
       
    }
}

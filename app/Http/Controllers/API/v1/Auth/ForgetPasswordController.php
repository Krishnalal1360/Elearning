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

class ForgetPasswordController extends Controller
{
    use ApiHelpers;
    public function __construct()
    {
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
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
            return $this->sendError('Error validation', $validator->errors());
        }
        $student = Student::where('email', $request->email)->first();
        if ($student) {
            $studentEmail = base64_encode($student->email);
            $cUrl = url('/') . '/reset-password/';
            $url = $cUrl . $studentEmail;
            $from_mail = $this->from_mail;
            $company_name = $this->company_name;
            $Student_msg = 'Please Click  Reset Password Link '  . $url;
            $to = $student->email;
            $data['url'] = $url;
            try {
                Mail::send('emails.forgetPassword', $data, function ($message) use ($to, $from_mail, $company_name) {
                    $message->from($from_mail, $company_name);
                    $message->to($to);
                    $message->subject('Reset Password Link');
                });
                return $this->sendResponse('password reset link send', 'password reset link send');
            } catch (\Exception $e) {
                return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    public function changePassword(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'email' => 'required',
                'password' => 'required|min:6',

            ]
        );
        if ($validator->fails()) {
            return $this->sendError('Error validation', $validator->errors());
        }
        $studentEmail = base64_decode($request->email);
        $student = Student::where('email', $studentEmail)->first();
        if ($student) {
            $student->fill([
                'password' => Hash::make($request->password)
            ])->save();
            return $this->sendResponse('password change', 'password change');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    public function verifyEmail(Request $request)
    {
        try {
            $id = base64_decode($request->sid);
            $success = Student::where('id', $id)->update(['email_verified' => 1, 'status' => 1, 'email_verified_at' => date('Y-m-d')]);
            return $this->sendResponse('email verify success', 'email verify success');
        } catch (Exception $ex) {
            return $this->sendError('email not verify success.', ['error' => 'email not verify success'], 400);
        }
    }
}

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

class ProfileupdateController extends Controller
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
                $classType = ClassType::findOrFail($student->class_type_id);
                $degreeType = $classType->degreeType()->select('degree_name','id')->first();
                $tradeType = TradeType::with(['classType' => function ($query) use ($student) {
                    $query->select('class_name','id');
                    $query->where('id', $student->class_type_id);
                }])->with(['degreeTypes' => function ($query) use ($student) {
                    $query->select('degree_name','id');
                    $query->where('id', $student->degree_type_id);
                }])->where('id', $student->trade_type_id)->select('trade_name','id')->first();
                if($student->category_id){
                   $studentCat= $student->getCategoryApi()->select('name','id')->first(); 
                }
                $success['student'] =  $student?? '';
                $success['student_degree'] =  $degreeType?? '';
                $success['student_trade'] =  $tradeType?? '';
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
                    $to_email = $findStudentData->email;
                    $to_name  = $findStudentData->full_name;
                    $subject = 'Please Verify Your Mail';
                    $from_mail = $this->from_mail;
                    $company_name = $this->company_name;
                    $mail_data = array(
                        'studnt_id'        => $findStudentData->id,
                        'email_verified'   => $findStudentData->email_verified,
                        'full_name'  => $findStudentData->full_name,
                        'contactemail' =>  $from_mail,
                    );
                    $view_name = 'emails.successRegister';
                    try {

                        $this->smsRepository->sendEmail($to_email, $to_name, $subject, $mail_data, $view_name);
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
            'new_password' => 'required|max:6|different:password',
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

                return $this->onSuccess('profile image change successfully', 'profile image change successfully', 200);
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
}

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

class ProfileupdateController extends Controller
{
    use ApiHelpers;
    /**
     * ProfileupdateController profile update method.
     *
     */
    public function getProfile()
    {
        if (Auth::check()) {
            $success = [];
            $studentData = [];
            $student = Student::findOrFail(Auth::user()->id);
              //profile update
            if ($student) {
                $classType = ClassType::findOrFail($student->class_type_id);
                $degreeType = $classType->degreeType()->pluck('degree_name')->first();
                $tradeType = TradeType::with(['classType' => function ($query) use ($student) {
                    $query->select('class_name');
                    $query->where('id', $student->class_type_id);
                }])->with(['degreeTypes' => function ($query) use ($student) {
                    $query->select('degree_name');
                    $query->where('id', $student->degree_type_id);
                }])->where('id', $student->trade_type_id)->pluck('trade_name')->first();
                $success['student'] =  $student;
                $success['student_degree'] =  $degreeType;
                $success['student_trade'] =  $tradeType;
                $success['stydent_class'] =  $classType->class_name;
                return $this->sendResponse($success, 'Get profile Successfully');
            } else {
                return $this->sendError('student data not found.', ['error' => 'student data not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    public function profileUpdate(Request $request)
    {
        if (Auth::check()) {
            $success = [];
            $studentData = [];
            $input = $request->all();
            $findStudentData = Student::findOrFail(Auth::user()->id);
            if ($input) {
                //profile update
                if ($findStudentData) {
                    // if (!empty($input['uname'])) {
                    //     $studentData = array_merge($studentData, ['uname' => $input['uname']]);
                    // }
                    // if (!empty($input['first_name'])) {
                    //     $studentData = array_merge($studentData, ['first_name' => $input['first_name']]);
                    // }
                    // if (!empty($input['last_name'])) {
                    //     $studentData = array_merge($studentData, ['last_name' => $input['last_name']]);
                    // }
                    if (!empty($input['full_name'])) {
                        $studentData = array_merge($studentData, ['full_name' => $input['full_name']]);
                    }
                    if (!empty($input['email'])) {
                        $studentData = array_merge($studentData, ['email' => $input['email']]);
                        $studentData = array_merge($studentData, ['email_verified' => 0]);
                        $verifilink = route('student.email.verication.link', base64_encode($findStudentData->id));
                        try { 
                            Mail::to($findStudentData->email)->send(new StudentVerificationMail([
                                'name' => $findStudentData->full_name ?? '',                        
                                'message' => '',
                                'verification_link' => $verifilink
                            ]));
                        } catch(\Exception $e) {
                            return $this->sendError('failure.', ['error' => 'failure'], 400);
                        }
                    }
                    if (!empty($input['mobile'])) {
                        $studentData = array_merge($studentData, ['mobile' => $input['mobile']]);
                        $studentData = array_merge($studentData, ['mobile_verified' => 0]);
                    }
                    // if (!empty($input['status'])) {
                    //     $studentData = array_merge($studentData, ['status' => $input['status']]);
                    // }
                    if (!empty($input['educational_board'])) {
                        $studentData = array_merge($studentData, ['educational_board' => $input['educational_board']]);
                    }
                    if (!empty($input['college_name'])) {
                        $studentData = array_merge($studentData, ['college_name' => $input['college_name']]);
                    }
                    // if (!empty($input['category_id'])) {
                    //     $studentData = array_merge($studentData, ['category_id' => $input['category_id']]);
                    // }
                    if (!empty($input['class_type_id'])) {
                        $studentData = array_merge($studentData, ['class_type_id' => $input['class_type_id']]);
                    }
                    if (!empty($input['degree_type_id'])) {
                        $studentData = array_merge($studentData, ['degree_type_id' => $input['degree_type_id']]);
                    }
                    if (!empty($input['trade_type_id'])) {
                        $studentData = array_merge($studentData, ['trade_type_id' => $input['trade_type_id']]);
                    }
                    $updateProfile = Student::where('id', '=', Auth::user()->id)->update($studentData);
                    $student = Student::where('id', '=', Auth::user()->id)->first();
                    $studentCat = Category::where('id', $student->category_id)->first();
                    $studentClss = ClassType::where('id', $student->class_type_id)->first();
                    $studentDgree = DegreeType::where('id', $student->degree_type_id)->where('class_type_id', $student->class_type_id)->first();
                    $studentTrde = TradeType::where('id', $student->trade_type_id)->where('class_type_id', $student->class_type_id)->where('degree_type_id', $student->degree_type_id)->first();
                    $success['student_profile'] = $student;
                    $success['student_category'] =  $studentCat;
                    $success['student_class'] =  $studentClss;
                    $success['student_degree'] =  $studentDgree;
                    $success['student_trade'] =  $studentTrde;
                    return $this->sendResponse($success, 'Profile Update Successfully');
                } else {
                    return $this->sendError('student data not found.', ['error' => 'student data not found'], 400);
                }
            } else {
                return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    /**
     * ProfileupdateController change password method.
     *
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required',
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
                return $this->sendResponse('password change successfully', 'password change successfully');
            } else {
                return $this->sendError('please enter your current password', ['error' => 'please enter your current password'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
}

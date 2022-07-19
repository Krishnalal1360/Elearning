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
use App\Library\ApiHelpers;
use App\Models\Classs;
use App\Models\Subject;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;

class SubjectClassController extends Controller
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
     * SubjectClassController class list method.
     *
     */
    public function list(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'subject_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine=[];
            $batch = Subject::where('id',$request->subject_id)->where('is_active',1)->first();
            $classes = $batch->getClassApi()->get();
            foreach($classes as $class => $clas){

                $combine[$class]['class']=$clas->class_name?? '';
                $combine[$class]['class_id']=$clas->id?? '';
                $combine[$class]['chapter']=$clas->getChapter()->select('chapter_name','id')->first()?? '';
                $combine[$class]['subject']=$clas->getSubjectApi()->select('subject_name','id')->first()?? '';

                
            }
          
            $success['class'] = $combine??'';
            return $this->onSuccess($success, 'Get class list Successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    public function classDetailsLinkPdfVideo(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'class_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine=[];
            $classData = Classs::where('id',$request->class_id)->where('is_active',1)->first();
            $classes = $classData->getStudyMeterialApi()->select('pdf_file','youtube_link','id')->get();
            foreach($classes as $class => $clas){
                
                $combine['studymtral_id']=$clas->id?? '';
                $combine['pdf_file']=$clas->pdf_file?? '';
                $combine['youtube_link']=$clas->youtube_link?? '';
            }
           
            $success['class_link']['class']['class_id'] = $classData->id?? '';
            $success['class_link']['class']['joinning_link'] = $classData->class_link?? '';
            $success['class_link']['class_study_metarial'] = $combine?? '';
            return $this->onSuccess($success, 'Get class link Successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

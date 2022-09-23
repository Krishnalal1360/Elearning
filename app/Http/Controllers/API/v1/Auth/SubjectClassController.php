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
use App\Models\StudyMetarial;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;
use App\Models\Chapter;
use App\Traits\Url;
class SubjectClassController extends Controller
{
    use Url;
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
            'batch_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine=[];
            $subject = Subject::where('id',$request->subject_id)->where('batch_id',$request->batch_id)->where('is_active',1)->first();
            if($subject)
            {
                $classes =Classs::where('subject_id',$subject->id)->where('batch_id',$request->batch_id)->where('is_active',1)->get();
                //dd($classes);
                foreach($classes as $class => $clas){
                	//dd($clas->id);
					$studymetarial=DB::select(DB::raw("
					   SELECT * FROM `study_materials` WHERE `class_id`= '$clas->id' and `batch_id`='$request->batch_id'and `subject_id`='$subject->id'"
					));
                	//dd($da);
                    // $studymetarial = StudyMetarial::where('category_id',Auth::user()->category_id)->where('subject_id',$subject->id)->where('class_id',$clas->id)->where('batch_id',$request->batch_id)->where('is_active',1)->first();
                    
                    
                    $chapter=Chapter::find($clas->chapter_id);
                    $combine[$class]['class_name']=$clas->class_name?? '';
                    $combine[$class]['class_id']=$clas->id;
                    $combine[$class]['class_joinning_link']=$clas->class_link?? '';
                    $combine[$class]['class_date_time'] = date('d-m-Y H:i:s', strtotime($clas->class_date_time))?? '';
                    $pdf = '';
                    $studyMaterialId = 0;
                    $embedUrl = '';
                    $uniqueDigit = '';
                    if(count($studymetarial) > 0){
                        // $pdf= \URL::to('/').'/admin/images/studymaterials_pdf/' .$studymetarial[0]->pdf_file;
                        $pdf = $studymetarial[0]->pdf_file;
                        // $pdf= asset('admin/images/studymaterials_pdf').'/'.$studymetarial[0]->pdf_file;
                        // $pdf= url('/admin/images/studymaterials_pdf').'/'.$studymetarial[0]->pdf_file;
                        $studyMaterialId = $studymetarial[0]->id;
                        $embedUrl = $this->embedUrl($studymetarial[0]->youtube_link);
                        $uniqueDigit = $this->uniqueDigit($studymetarial[0]->youtube_link);
                    }
                    $combine[$class]['studymtral_id']= $studyMaterialId;
                    $combine[$class]['pdf_file']=$pdf;
                    $combine[$class]['youtube_link']=$embedUrl;
                    $combine[$class]['youtube_uniqueDigit']=$uniqueDigit;
                    $combine[$class]['subject_name']=$subject->subject_name??'';
                    $combine[$class]['chapter_name']=$chapter->chapter_name?? '';
                }           
                $success['class_list'] = $combine??'';
                return $this->onSuccess($success, 'Get class list Successfully', 200);
            } else {
                return $this->sendError('subject not found.', ['error' => 'subject not found'], 400);
            }
            
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
     /**
     * SubjectClassController class links method.
     *
     */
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
            //dd($classes);
            foreach($classes as $class => $clas){
                $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
                $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';
               if (preg_match($longUrlRegex, $clas->youtube_link, $matches)) {
                   $youtube_id = $matches[count($matches) - 1];
               }
           
               if (preg_match($shortUrlRegex, $clas->youtube_link, $matches)) {
                   $youtube_id = $matches[count($matches) - 1];
               }
               $embedUrl ='https://www.youtube.com/embed/' . $youtube_id;
               $uniqueDigit =$youtube_id;
                //$embedUrl = $this->embedUrl($clas->youtube_link);
               // $uniqueDigit = $this->uniqueDigit($clas->youtube_link);
                // $pdf= \URL::to('/').'/admin/images/studymaterials_pdf/' .$clas->pdf_file;
                $pdf= $clas->pdf_file;
                $combine['studymtral_id']=$clas->id?? '';
                $combine['pdf_file']=$pdf?? '';
                $combine['youtube_link']=$embedUrl?? '';
                $combine['youtube_uniqueDigit']=$uniqueDigit?? '';
            }
           
            $success['class_link']['class']['class_id'] = $classData->id?? '';
            $success['class_link']['class']['joinning_link'] = $classData->class_link?? '';
            $success['class_link']['class']['class_date_time'] = date('d-m-Y H:i:s', strtotime($classData->class_date_time))?? '';
            $success['class_link']['class_study_metarial'] = $combine?? '';
            return $this->onSuccess($success, 'Get class link Successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

<?php

namespace App\Http\Controllers\API\V1\Auth;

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
use App\Models\TestSeries;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;
use App\Models\Test;
use App\Traits\Url;
use App\Models\TestSeriesSubject;
use App\Models\Question;

class SubjectTestController extends Controller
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
     * SubjectTestController test list method.
     *
     */
    public function list(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'subject_id' => 'required',
            'test_series_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine=[];
            $subject = TestSeriesSubject::where('all_subject_id',$request->subject_id)->where('test_series_id',$request->test_series_id)->first();
            if($subject)
            {
                $tests = $subject->getTest()->get();
                foreach($tests as $class => $clas){
                    $combine[$class]['test_name']=$clas->test_name?? '';
                    $combine[$class]['test_id']=$clas->id?? '';
                    $combine[$class]['test_series_id']=$clas->test_series_id?? '';
                    $combine[$class]['test_series_subject_id']=$clas->test_series_subject_id?? '';
                    $combine[$class]['test_duration']=$clas->test_duration?? '';
                    $combine[$class]['no_of_questions']=$clas->no_of_questions?? '';
                    $combine[$class]['subject_name']=$subject->all_subject_name??'';
                }           
                $success['class_list'] = $combine??'';
                return $this->onSuccess($success, 'Get test list Successfully', 200);
            } else {
                return $this->sendError('subject not found.', ['error' => 'subject not found'], 400);
            }
            
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
      /**
     * SubjectTestController fetch test  method.
     *
     */
    public function testStart(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'test_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine=[];
           
                $tests =Test::where('id',$request->test_id)->first();
                if($tests){
                    $testDetails = TestSeries::where('id', $tests->test_series_id)->where('is_active', 1)->where('validity_status', 1)->first();
                    $testAttempted=0;
                    $combine['test_series_id']=$tests->test_series_id?? 0;
                    $combine['test_id']=$tests->id?? 0;
                    $combine['test_name']=$tests->test_name?? '';
                    $combine['test_duration']=$tests->test_duration?? '';
                    $combine['no_of_questions']=$tests->no_of_questions?? '';
                    $combine['max_test_attempt']=$testDetails->max_test_attempt?? '';
                    $combine['max_test_attempted']=$testAttempted;
                    $combine['test_series_name']=$testDetails->test_series_name??'';
                    if($testAttempted == $testDetails->max_test_attempt){
                        $combine['test_start_status']=0;
                    }else{
                        $combine['test_start_status']=1;
                    }
                    $success['test_start'] = $combine??'';
                    return $this->onSuccess($success, 'Get test start details Successfully', 200);
                }else{
                    return $this->sendError('test not found.', ['error' => 'test not found'], 400);
                }
            
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
     /**
     * SubjectTestController fetch test  method.
     *
     */
    public function testQuestion(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'test_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine=[];
            $tests =Test::where('id',$request->test_id)->first();
            if($tests)
            {
                $testQuestionDetails = Question::where('test_id', $tests->id)->with(['getAnswer' => function ($query) use ($tests) {
                    $query->where('test_series_id', '=', $tests->test_series_id);
                    $query->where('test_id', '=', $tests->id);
                }])->inRandomOrder()->get();
               
                 foreach($testQuestionDetails as $key => $question){
                    $combine[$key]['serial_no']  =$key+1;
                    $combine[$key]['test_series_id']  = $question->test_series_id??0;
                    $combine[$key]['test_id']  = $question->test_id??0;
                    $combine[$key]['test_time']  = $tests->test_duration??0;
                    $combine[$key]['total_questions']  = $tests->no_of_questions??''; 
                    $combine[$key]['question_id']  =$question->id??0;
                    $combine[$key]['questions']  = $question->questions??'';                  
                    $combine[$key]['option1']  =$question->getAnswer->option1;
                    $combine[$key]['option2']  =$question->getAnswer->option2;
                    $combine[$key]['option3']  =$question->getAnswer->option3;
                    $combine[$key]['option4']  =$question->getAnswer->option4;
                    if($question->getAnswer->answer == 1){
                        $combine[$key]['correct_answer']  =$question->getAnswer->option1;
                    }
                    if($question->getAnswer->answer == 2){
                        $combine[$key]['correct_answer']  =$question->getAnswer->option2;
                    }
                    if($question->getAnswer->answer == 3){
                        $combine[$key]['correct_answer']  =$question->getAnswer->option3;
                    }
                    if($question->getAnswer->answer == 4){
                        $combine[$key]['correct_answer']  =$question->getAnswer->option4;
                    }           
                }
                $success['test_question_answer_list'] = $combine??'';
                return $this->onSuccess($success, 'Get test question answer list Successfully', 200);
            } else {
                return $this->sendError('test not found.', ['error' => 'test not found'], 400);
            }
            
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    
}

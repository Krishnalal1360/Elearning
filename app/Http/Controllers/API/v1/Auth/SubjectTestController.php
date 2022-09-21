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
use App\Models\StudentQuestionAnswer;
use App\Models\StudentExamDetails;
use App\Models\StudentTestDetails;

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
            $combine = [];
            $subject = TestSeriesSubject::where('all_subject_id', $request->subject_id)->where('test_series_id', $request->test_series_id)->first();
            if ($subject) {
                $tests = $subject->getTest()->get();
                foreach ($tests as $class => $clas) {
                    $combine[$class]['test_name'] = $clas->test_name ?? '';
                    $combine[$class]['test_id'] = $clas->id ?? '';
                    $combine[$class]['test_series_id'] = $clas->test_series_id ?? '';
                    $combine[$class]['test_series_subject_id'] = $clas->test_series_subject_id ?? '';
                    $combine[$class]['test_duration'] = $clas->test_duration ?? '';
                    $combine[$class]['no_of_questions'] = $clas->no_of_questions ?? '';
                    $combine[$class]['subject_name'] = $subject->all_subject_name ?? '';
                }
                $success['class_list'] = $combine ?? '';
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
            $combine = [];

            $tests = Test::where('id', $request->test_id)->where('is_active', 1)->first();
            if ($tests) {
                $testDetails = TestSeries::where('id', $tests->test_series_id)->where('is_active', 1)->where('validity_status', 1)->first();
                $testAttempted = 0;
                $combine['test_series_id'] = $tests->test_series_id ?? 0;
                $combine['test_id'] = $tests->id ?? 0;
                $combine['test_name'] = $tests->test_name ?? '';
                $combine['test_duration'] = $tests->test_duration ?? '';
                $combine['no_of_questions'] = $tests->no_of_questions ?? '';
                $combine['max_test_attempt'] = $testDetails->max_test_attempt ?? '';
                $combine['max_test_attempted'] = $testAttempted;
                $combine['test_series_name'] = $testDetails->test_series_name ?? '';
                if ($testAttempted == $testDetails->max_test_attempt) {
                    $combine['test_start_status'] = 0;
                } else {
                    $combine['test_start_status'] = 1;
                }
                $success['test_start'] = $combine ?? '';
                return $this->onSuccess($success, 'Get test start details Successfully', 200);
            } else {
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
            $combine = [];
            $tests = Test::where('id', $request->test_id)->where('is_active', 1)->first();
            if ($tests) {
                $testQuestionDetails = Question::where('test_id', $tests->id)->with(['getAnswer' => function ($query) use ($tests) {
                    $query->where('test_series_id', '=', $tests->test_series_id);
                    $query->where('test_id', '=', $tests->id);
                }])->inRandomOrder()->get();

                foreach ($testQuestionDetails as $key => $question) {
                    $combine[$key]['serial_no']  = $key + 1;
                    $combine[$key]['test_series_id']  = $question->test_series_id ?? 0;
                    $combine[$key]['test_id']  = $question->test_id ?? 0;
                    $combine[$key]['test_time']  = $tests->test_duration ?? 0;
                    $combine[$key]['total_questions']  = $tests->no_of_questions ?? '';
                    $combine[$key]['question_id']  = $question->id ?? 0;
                    $combine[$key]['questions']  = strip_tags($question->questions) ?? '';
                    $combine[$key]['ansoption']['option1']  = $question->getAnswer->option1;
                    $combine[$key]['ansoption']['option2']  = $question->getAnswer->option2;
                    $combine[$key]['ansoption']['option3']  = $question->getAnswer->option3;
                    $combine[$key]['ansoption']['option4']  = $question->getAnswer->option4;
                    if ($question->getAnswer->answer == 1) {
                        $combine[$key]['correct_answer']  = $question->getAnswer->option1;
                        $combine[$key]['correct_answer_id'] = 1;
                    }
                    if ($question->getAnswer->answer == 2) {
                        $combine[$key]['correct_answer']  = $question->getAnswer->option2;
                        $combine[$key]['correct_answer_id'] = 2;
                    }
                    if ($question->getAnswer->answer == 3) {
                        $combine[$key]['correct_answer']  = $question->getAnswer->option3;
                        $combine[$key]['correct_answer_id'] = 3;
                    }
                    if ($question->getAnswer->answer == 4) {
                        $combine[$key]['correct_answer']  = $question->getAnswer->option4;
                        $combine[$key]['correct_answer_id'] = 4;
                    }
                }
                $success['test_question_answer_list'] = $combine ?? '';
                return $this->onSuccess($success, 'Get test question answer list Successfully', 200);
            } else {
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
    public function testQuestionAnswerSubmit(Request $request)
    {
        if ($request->status == 1) {
            $validator = Validator::make($request->all(), [
                'serial_no' => 'required',
                'test_series_id' => 'required',
                'test_id' => 'required',
                'question_id' => 'required',
                'attempt_number' => 'required',
                'status' => 'required',
                'student_answer_id' => 'required',
            ]);
        } else if ($request->status == 2) {
            $validator = Validator::make($request->all(), [
                'serial_no' => 'required',
                'test_id' => 'required',
                'test_series_id' => 'required',
                'question_id' => 'required',
                'attempt_number' => 'required',
                'status' => 'required',
                'student_answer_id' => 'required',
                'exam_time' => 'required',
            ]);
        } else if ($request->status == 3) {
            $validator = Validator::make($request->all(), [
                'serial_no' => 'required',
                'test_id' => 'required',
                'test_series_id' => 'required',
                'question_id' => 'required',
                'attempt_number' => 'required',
                'status' => 'required',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'test_series_id' => 'required',
                'serial_no' => 'required',
                'test_id' => 'required',
                'question_id' => 'required',
                'attempt_number' => 'required',
                'status' => 'required',
            ]);
        }
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $insertData = [];
            $examDetails = [];
            $tests = Test::where('id', $request->test_id)->where('is_active', 1)->first();
            if ($tests) {
                $testQuestionDetails = Question::where('test_id', $tests->id)->where('id', $request->question_id)->with(['getAnswer' => function ($query) use ($tests, $request) {
                    $query->where('test_series_id', '=', $tests->test_series_id);
                    $query->where('test_id', '=', $tests->id);
                    $query->where('id', '=', $request->question_id);
                }])->with(['getTest' => function ($query) use ($tests, $request) {
                    $query->where('test_series_id', '=', $tests->test_series_id);
                    $query->where('id', '=', $tests->id);
                    $query->where('is_active', '=', 1);
                }])->first();
                if ($testQuestionDetails) {
                    $insertData['test_series_id'] = $request->test_series_id;
                    $insertData['qustion_serial_number'] = $request->serial_no;
                    $insertData['test_id'] =  $request->test_id;
                    $insertData['attempt_number'] = $request->attempt_number;
                    $insertData['correct_answer_id'] = $testQuestionDetails->getAnswer->answer;
                    $insertData['option1'] = $testQuestionDetails->getAnswer->option1;
                    $insertData['option2'] = $testQuestionDetails->getAnswer->option2;
                    $insertData['option3'] = $testQuestionDetails->getAnswer->option3;
                    $insertData['option4'] = $testQuestionDetails->getAnswer->option4;
                    if ($testQuestionDetails->getAnswer->answer == 1) {
                        $insertData['correct_answer'] = $testQuestionDetails->getAnswer->option1;
                    }
                    if ($testQuestionDetails->getAnswer->answer == 2) {
                        $insertData['correct_answer'] = $testQuestionDetails->getAnswer->option2;
                    }
                    if ($testQuestionDetails->getAnswer->answer == 3) {
                        $insertData['correct_answer'] = $testQuestionDetails->getAnswer->option3;
                    }
                    if ($testQuestionDetails->getAnswer->answer == 4) {
                        $insertData['correct_answer'] = $testQuestionDetails->getAnswer->option4;
                    }
                    $insertData['student_id'] = Auth::user()->id;
                    $insertData['question_id'] = $testQuestionDetails->id;
                    $insertData['question'] = $testQuestionDetails->questions;
                    //0-skip (student anser id  blank) 1-next (student anser id required) 2->complete (student anser id required) 3->timeout (student anser id optional)
                    //for skip
                    if ($request->status == 0) {
                        $insertData['check_answer_status'] = 2;
                    }
                    //for next
                    if ($request->status == 1) {
                        if ($request->student_answer_id == $testQuestionDetails->getAnswer->answer) {
                            $insertData['check_answer_status'] = 1;
                        } else {
                            $insertData['check_answer_status'] = 3;
                        }
                        $insertData['student_answer_id'] =  $request->student_answer_id;
                        if ($request->student_answer_id == 1) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option1;
                        }
                        if ($request->student_answer_id == 2) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option2;
                        }
                        if ($request->student_answer_id == 3) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option3;
                        }
                        if ($request->student_answer_id == 4) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option4;
                        }
                    }
                    //for complete
                    if ($request->status == 2) {
                        if ($request->student_answer_id == $testQuestionDetails->getAnswer->answer) {
                            $insertData['check_answer_status'] = 1;
                        } else {
                            $insertData['check_answer_status'] = 3;
                        }
                        $insertData['student_answer_id'] =  $request->student_answer_id;
                        if ($request->student_answer_id == 1) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option1;
                        }
                        if ($request->student_answer_id == 2) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option2;
                        }
                        if ($request->student_answer_id == 3) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option3;
                        }
                        if ($request->student_answer_id == 4) {
                            $insertData['student_answer'] = $testQuestionDetails->getAnswer->option4;
                        }
                        $insertData['exam_time'] = $request->exam_time;
                    }
                    // for timeput
                    if ($request->status == 3) {
                        $insertData['check_answer_status'] = 0;
                        $insertData['exam_time'] = $testQuestionDetails->getTest->test_duration;
                    }
                    if ($request->status == 0 || $request->status == 1 || $request->status == 2 || $request->status == 3) {
                        $createSquestionAnsTable = StudentQuestionAnswer::create($insertData);
                        $totalcorrectQuestionCount = StudentQuestionAnswer::where('student_id', Auth::user()->id)
                            ->where('test_series_id', $createSquestionAnsTable->test_series_id)
                            ->where('test_id', $createSquestionAnsTable->test_id)
                            ->where('attempt_number', $request->attempt_number)
                            ->where('check_answer_status', '=', 1)
                            ->count();
                        $totalSkipQuestionCount = StudentQuestionAnswer::where('student_id', Auth::user()->id)
                            ->where('test_series_id', $createSquestionAnsTable->test_series_id)
                            ->where('test_id', $createSquestionAnsTable->test_id)
                            ->where('attempt_number', $request->attempt_number)
                            ->where('check_answer_status', '=', 2)
                            ->count();
                        $totalWrongQuestionCount = StudentQuestionAnswer::where('student_id', Auth::user()->id)
                            ->where('test_series_id', $createSquestionAnsTable->test_series_id)
                            ->where('test_id', $createSquestionAnsTable->test_id)
                            ->where('attempt_number', $request->attempt_number)
                            ->where('check_answer_status', '=', 3)
                            ->count();
                        $totalNoAnsQuestionCount = StudentQuestionAnswer::where('student_id', Auth::user()->id)
                            ->where('test_series_id', $createSquestionAnsTable->test_series_id)
                            ->where('test_id', $createSquestionAnsTable->test_id)
                            ->where('attempt_number', $request->attempt_number)
                            ->where('check_answer_status', '=', 0)
                            ->count();
                        $totalwronganscount = $totalNoAnsQuestionCount + $totalWrongQuestionCount;
                        if ($createSquestionAnsTable) {
                            if ($request->status == 2 || $request->status == 3) {
                                $examDetails['student_id'] = $createSquestionAnsTable->student_id;
                                $examDetails['test_series_id'] = $createSquestionAnsTable->test_series_id;
                                $examDetails['test_id'] = $createSquestionAnsTable->test_id;
                                $examDetails['attempt_number'] = $createSquestionAnsTable->attempt_number;
                                $examDetails['total_attempt_question'] = $testQuestionDetails->getTest->no_of_questions;
                                $examDetails['total_correct_answer'] = $totalcorrectQuestionCount;
                                $examDetails['total_skip_answer'] = $totalSkipQuestionCount;
                                $examDetails['total_wrong_answer'] = $totalwronganscount;
                                $examDetails['total_exam_time'] = $createSquestionAnsTable->exam_time;
                                $examDetails['exam_percentage'] = ($totalcorrectQuestionCount * 100) / $testQuestionDetails->getTest->no_of_questions;
                                $createStudentExamDetailsTable = StudentExamDetails::create($examDetails);
                                $totalExamPercentage = StudentExamDetails::where('student_id', Auth::user()->id)->where('test_series_id', $createSquestionAnsTable->test_series_id)
                                    ->where('test_id', $createSquestionAnsTable->test_id)->sum('exam_percentage');
                                $findTestDetails = StudentTestDetails::where('student_id', Auth::user()->id)->where('test_series_id', $createSquestionAnsTable->test_series_id)
                                    ->where('test_id', $createSquestionAnsTable->test_id)->first();
                                if ($findTestDetails) {
                                    $testDetailsUpdate = $findTestDetails->update([
                                        'total_attempt_number' => $createSquestionAnsTable->attempt_number,
                                        'total_exam_percentage' => $totalExamPercentage / $request->attempt_number,
                                    ]);
                                } else {
                                    $createTestData = StudentTestDetails::create([
                                        'student_id' => $createSquestionAnsTable->student_id,
                                        'test_series_id' => $createSquestionAnsTable->test_series_id,
                                        'test_id' => $createSquestionAnsTable->test_id,
                                        'total_attempt_number' => $createSquestionAnsTable->attempt_number,
                                        'total_exam_percentage' => $totalExamPercentage / $request->attempt_number,
                                    ]);
                                }
                            }
                            return $this->onSuccess('Get test question answer submit Successfully', 'Get test question answer submit Successfully', 200);
                        } else {
                            return $this->sendError('Get test question answer data not inserted .', ['error' => 'Get test question answer data not inserted'], 400);
                        }
                    } else {
                        return $this->sendError('please send valid status.', ['error' => 'please send valid status'], 400);
                    }
                } else {
                    return $this->sendError('Get test question answer details not found .', ['error' => 'Get test question answer details not found'], 400);
                }
            } else {
                return $this->sendError('test not found.', ['error' => 'test not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    public function testQuestionAnswerResult(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_id' => 'required',
            'attempt_number' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine = [];
            $tests = Test::where('id', $request->test_id)->where('is_active', 1)->first();
            if ($tests) {
                $totalExamPercentage = StudentExamDetails::where('student_id',Auth::user()->id)
                ->where('test_series_id',$tests->test_series_id)
                ->where('test_id',$tests->id)
                ->where('attempt_number',$request->attempt_number)
                ->first();
                $getAttempFromTestseies = TestSeries::where('id', $tests->test_series_id)->where('is_active', 1)->where('validity_status', 1)->first();
                if ($totalExamPercentage) {
                    $combine['test_exam_details_id'] = $totalExamPercentage->id ?? '';
                    $combine['test_series_id'] = $totalExamPercentage->test_series_id ?? '';
                    $combine['test_id'] = $totalExamPercentage->test_id ?? '';
                    $combine['attempt_number'] = $totalExamPercentage->attempt_number ?? '';
                    $combine['max_attempt_number'] = $getAttempFromTestseies->max_test_attempt ?? '';
                    $combine['total_attempt_question'] = $totalExamPercentage->total_attempt_question ?? '';
                    $combine['total_correct_answer'] = $totalExamPercentage->total_correct_answer ?? '';
                    $combine['total_skip_answer'] = $totalExamPercentage->total_skip_answer ?? '';
                    $combine['total_wrong_answer'] = $totalExamPercentage->total_wrong_answer ?? '';
                    $combine['total_exam_time'] = $totalExamPercentage->total_wrong_answer ?? '';
                    $combine['total_exam_time'] = $totalExamPercentage->exam_percentage ?? '';
                    if ($getAttempFromTestseies->max_test_attempt == $totalExamPercentage->attempt_number) {
                        $combine['test_start_status'] = 0;
                    } else {
                        $combine['test_start_status'] = 1;
                    }
                    $success['test_result'] = $combine ?? '';
                    return $this->onSuccess($success, 'Get test result Successfully', 200);
                } else {
                    return $this->sendError('test details not found.', ['error' => 'test details not found'], 400);
                }
            } else {
                return $this->sendError('test not found.', ['error' => 'test not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    public function testQuestionAnswerResultReview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_id' => 'required',
            'attempt_number' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine = [];
            $tests = Test::where('id', $request->test_id)->where('is_active', 1)->first();
            if ($tests) {
                $testQuestionDetails = StudentQuestionAnswer::where('student_id', Auth::user()->id)
                    ->where('test_id', $tests->id)->where('test_series_id', $tests->test_series_id)->where('attempt_number', $request->attempt_number)
                    ->get();
                    if($testQuestionDetails->count()>0){
                        foreach ($testQuestionDetails as $key => $testquestion) {
                            $combine[$key]['student_question_answers_id']  = $testquestion->id;
                            $combine[$key]['test_series_id']  = $testquestion->test_series_id ?? 0;
                            $combine[$key]['test_id']  = $testquestion->test_id ?? 0;
                            $combine[$key]['qustion_serial_number']  = $testquestion->qustion_serial_number;
                            $combine[$key]['attempt_number']  = $testquestion->attempt_number;
                            $combine[$key]['question_id']  = $testquestion->question_id ?? 0;
                            $combine[$key]['questions']  = $testquestion->question ?? '';
                            $combine[$key]['option1']  = $testquestion->option1;
                            if ($testquestion->option1) {
                                $combine[$key]['option1_id']  = 1;
                            }
                            $combine[$key]['option2']  = $testquestion->option2;
                            if ($testquestion->option2) {
                                $combine[$key]['option2_id']  = 2;
                            }
                            $combine[$key]['option3']  = $testquestion->option3;
                            if ($testquestion->option3) {
                                $combine[$key]['option3_id']  = 3;
                            }
                            $combine[$key]['option4']  = $testquestion->option4;
                            if ($testquestion->option4) {
                                $combine[$key]['option4_id']  = 4;
                            }
                            $combine[$key]['correct_answer']  = $testquestion->correct_answer;
                            $combine[$key]['correct_answer_id'] = $testquestion->correct_answer_id;
                            $combine[$key]['student_answer']  = $testquestion->student_answer;
                            $combine[$key]['student_answer_id'] = $testquestion->student_answer_id;
                            $combine[$key]['check_answer_status_id'] = $testquestion->check_answer_status;
                            //1=>correct,2=>skip,3=>wrong,0=>no given answer	
                            if ($testquestion->check_answer_status == 1) {
                                $combine[$key]['check_answer_status'] = 'correct';
                            } else if ($testquestion->check_answer_status == 2) {
                                $combine[$key]['check_answer_status'] = 'skip';
                            } else if ($testquestion->check_answer_status == 3) {
                                $combine[$key]['check_answer_status'] = 'wrong';
                            } else {
                                $combine[$key]['check_answer_status'] = 'no given answer';
                            }
                        }
                        $success['test_result_review'] = $combine ?? '';
                        return $this->onSuccess($success, 'Get test result review Successfully', 200);
                    }else{
                        return $this->sendError('Get test result review not found.', ['error' => 'Get test result review not found'], 400);
                    }
            } else {
                return $this->sendError('test not found.', ['error' => 'test not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

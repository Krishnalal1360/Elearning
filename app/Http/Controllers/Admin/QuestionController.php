<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Test;
use App\Models\Question;
use App\Models\Answer;
use App\Models\TestSeries;
use App\Models\Transaction;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Traits\File as CKFile;
/**
 * Class QuestionController.
 */
class QuestionController extends Controller
{
    use CKFile;
    /**
     * @var model
     * @var testModel
     * @var testSeriesModel
     * @var answerModel
     * @var transactionModel
     */
    protected $model;
    protected $testModel;
    protected $testSeriesModel;
    protected $answerModel;
    protected $transactionModel;
    /**
     * QuestionController constructor.
     *
     * @param model $model
     * @param testModel $testModel
     * @param testSeriesModel $testSeriesModel
     * @param answerModel $answerModel
     * @param transactionModel $transactionModel
     */
    public function __construct()
    {
        $this->model = new Question;
        $this->testModel = new Test;
        $this->testSeriesModel = new TestSeries;
        $this->answerModel = new Answer;
        $this->transactionModel = new Transaction;
    }
    /**
     * QuestionController list method.
     *
     */
    public function index(Request $req, $id)
    {
    	if($req->post()){
            $whereid = base64_decode($id);
            $draw = $req->draw;
            $row = $req->start;
            $rowperpage = $req->length; // Rows display per page
            $columnIndex = $req->order[0]['column']; // Column index
            $columnName = $req->columns[$columnIndex]['data'] ? $req->columns[$columnIndex]['data'] : 'id'; // Column name
            $columnSortOrder = $req->order[0]['dir']; // asc or desc
            ## Total number of records without filtering
            $outputtotalRecord = $this->model
                                      ->where('test_id', $whereid)
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->where('test_id', $whereid);
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("questions.*"))
                            ->where('test_id', $whereid)
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('questions','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('questions', 'LIKE', '%' . $req->name_filter . '%');
            }
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    $transaction = $this->transactionModel->where('test_series_id', $output->test_series_id)->where('is_validity', 1)->count();
                    // if($transaction == 0) { 
                        $action = '<a href="'.route('admin.test_series.test.question.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.test_series.test.question.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                                '<a href="javascript:void(0)" class="question_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>';
                    // } else {
                    //     $action = '<a href="'.route('admin.test_series.test.question.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>';
                    // }
                    $data[] = array(
                        "questions"=>strip_tags($output->questions),
                        "action"=>$action.'</div>
                              </div>',

                    );
                }
            }
            $response = array(
                "draw" => intval($draw),
                "iTotalRecords" => $outputtotalRecord,
                "iTotalDisplayRecords" => $outputtotalRecordwithFilter,
                "aaData" => $data
            );
            echo json_encode($response);die;
        }
        $test = $this->testModel->where('id', base64_decode($id))->first();
        $test_series_id = base64_encode($test->test_series_id);
        if($test != null) {
            $test_name = $test->test_name;
            $test_id = $id;
            $test_question_count = $test->no_of_questions;
            $question_count = $this->model->where('test_id', base64_decode($id))->count();
            $transaction = $this->transactionModel->where('test_series_id', $test->test_series_id)->where('is_validity', 1)->count();
            return view('admin.pages.question.list', compact('test_id', 'test_name', 'test_series_id', 'test_question_count', 'question_count', 'transaction'));
        } else {
            return redirect()->route('admin.test_series.test.list', $test_series_id);
        }  
    }
    /**
     * QuestionController add method.
     *
     */
    public function add(Request $req, $id)
    {
        $test = $this->testModel->where('id', base64_decode($id))->first();
        if($test != null) {
            $test_name = $test->test_name;
            $test_id = base64_encode($test->id);
            $test_series_id = $test->test_series_id;
            return view('admin.pages.question.add', compact('test_id', 'test_name', 'test_series_id'));
        } else {
            return redirect()->back();
        }  
    }
    /**
     * QuestionController edit method.
     *
     */
    public function edit($id)
    {
        $editid = base64_decode($id);
        $question = $this->model->where('id', $editid)->first();
        if($question != null) {
            $test = $this->testModel->where('id', $question->test_id)->first();
            $test_name = $test->test_name;
            $test_id = base64_encode($test->id);
            $test_series_id = $test->test_series_id;
            return view('admin.pages.question.edit', compact('question', 'test_name', 'test_id', 'test_series_id'));
        } else {
            return redirect()->back();
        } 
    }
    /**
     * QuestionController save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            // dd($req->file('question_image'));
            $test_id = base64_decode($req->test_id);
            $test_series_id = $req->test_series_id;
            $question = $req->question;
            $option1 = $req->option_1;
            $option2 = $req->option_2;
            $option3 = $req->option_3;
            $option4 = $req->option_4;
            $correct_option = $req->correct_option;
            $edit_id = $req->edit_id;
            $ans_id = $req->ans_id;
            if($edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'test_series_id' => $test_series_id,
                        'test_id' => $test_id,
                        'questions' => $question,
                        // 'ckeditor_image' => $req->ckeditor_image
                    ];

                    // Normal Image Upload Start
                    $filename = '';
                    if($req->file('question_image')) {
                        if($req->file('question_image')->isValid()){
                            $file = $req->file('question_image');
                            if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                // $image_info = getimagesize($file);
                                // if($image_info){
                                //     if($image_info[0] >= 250 && $image_info[1] >= 250){
                                        $filename = time().'.'.$file->getClientOriginalExtension();
                                        $path = 'ckeditor_image';
                                        $destination = public_path('admin/question/ckeditor_image');
                                        $upload_location = $path.'/'.$filename;
                                        $img = Image::make($file->getRealPath());
                                        // $img->fit(250, 250, function ($constraint) {
                                        //     $constraint->aspectRatio();
                                        // })->save($destination.'/'.$filename);
                                        $img->save($destination.'/'.$filename);
                                //     }
                                // }
                            }
                        }
                    }
                    if($filename){
                        $insert_arr['ckeditor_image'] = $filename;
                    }
                    //Normal Image Upload End
                    
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $ins_arr = [
                            'test_series_id' => $test_series_id,
                            'test_id' => $test_id,
                            'question_id' => $insert->id,
                            'option1' => $option1,                         
                            'option2' => $option2,                         
                            'option3' => $option3,                         
                            'option4' => $option4,                         
                            'answer' => $correct_option,                         
                        ];
                        $insertAnswer = $this->answerModel->create($ins_arr); 
                        if($insertAnswer) {
                            $question_count = $this->model->where('test_id', $test_id)->count();
                            $test = $this->testModel->where('id', $test_id)->first();
                            $test->is_active = 1;
                            $test->save();
                            if($question_count == $test->no_of_questions) {
                                $this->testSeriesModel->where('id', $test->test_series_id)->update(['is_active'=>1]);
                            }
                        } else {
                            $response = array('status' => 201, 'message' => 'no answer created', 'result' => []);
                        }
                        
                        $response = array('status' => 200, 'message' => 'question created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no question created', 'result' => []);
                    }
                } else {
                    $test = $this->model->where('id', $edit_id)->first();
                    if($test != null) {
                        $update_arr = [
                            'test_series_id' => $test_series_id,
                            'test_id' => $test_id,
                            'questions' => $question,
                            // 'ckeditor_image' => $req->ckeditor_image_edit                   
                        ];
                        $filename = '';
                        if($req->file('question_image')) {
                            if($req->file('question_image')->isValid()){
                                $file = $req->file('question_image');
                                if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                            @unlink(public_path('admin/question/ckeditor_image/' . $test->ckeditor_image));

                                            $filename = time().'.'.$file->getClientOriginalExtension();
                                            $path = 'ckeditor_image';
                                            $destination = public_path('admin/question/ckeditor_image');
                                            $upload_location = $path.'/'.$filename;
                                            $img = Image::make($file->getRealPath());
                                            $img->save($destination.'/'.$filename);                                      
                                }
                            }
                            $update_arr['ckeditor_image'] = $filename;
                        }
                        $transaction = $this->transactionModel->where('test_series_id', $test_series_id)->where('is_validity', 1)->count();
                        // if($transaction > 0) {
                        //     $response = array('status' => 201, 'message' => 'Question Attached With Student, You Cannot Update This', 'result' => []);
                        // } else {
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $upd_arr = [
                                    'option1' => $option1,                         
                                    'option2' => $option2,                         
                                    'option3' => $option3,                         
                                    'option4' => $option4,                         
                                    'answer' => $correct_option,                         
                                ];
                                $updAnswer = $this->answerModel->where('id', $ans_id)->update($upd_arr); 
                                $response = array('status' => 200, 'message' => 'question updated successfully', 'result' => $update);
                            } else {
                                $response = array('status' => 201, 'message' => 'no question updated', 'result' => []);
                            }
                        // }
                    } else {
                        $response = array('status' => 201, 'message' => 'no question found', 'result' => []);
                    }
                }  
            } else {
                $response = array('status' => 201, 'message' => 'value not found', 'result' => []);
            }  
        } else {
            $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
        }
        return response()->json($response);
        die;
    }
    /**
     * QuestionController view method.
     *
     */
    public function view($id)
    {
        $editid = base64_decode($id);
        $question = $this->model->where('id', $editid)->first();
        if($question != null) {
            $test = $this->testModel->where('id', $question->test_id)->first();
            $test_name = $test->test_name;
            $test_id = base64_encode($test->id);
            $test_series_id = $test->test_series_id;
            $transaction = $this->transactionModel->where('test_series_id', $test_series_id)->where('is_validity', 1)->count();
            return view('admin.pages.question.view', compact('question', 'test_name', 'test_id', 'test_series_id', 'transaction'));
        } else {
            return redirect()->back();
        } 
    }
    /**
     * QuestionController delete method.
     *
     */
    public function delete(Request $req)
    {
        $editid = base64_decode($req->id);
        if($editid) {
            $question_id = $this->model->where('id', $editid)->get();
            if(count($question_id) == 0) {
                $res = array('status' => 201, 'message' => 'test not found', 'result' => []);
            } else {
                // $transaction = $this->transactionModel->where('test_series_id', $question_id[0]->test_series_id)->where('is_validity', 1)->count();
                // if($transaction > 0) {
                //     $res = array('status' => 201, 'message' => 'Question Attached With Student, You Cannot Delete This', 'result' => []);
                // } else {
                    $delete = $this->model->where('id', $editid)->delete();
                    if($delete) {
                        $this->answerModel->where('question_id', $editid)->delete();
                        $question_count = $this->model->where('test_series_id', $question_id[0]->test_series_id)->count();
                        if($question_count == 0) {
                            $upd_arr = [
                                          'is_active' => 0,
                                       ];
                            $this->testSeriesModel->where('id', $question_id[0]->test_series_id)->update($upd_arr);
                        }
                        $test_question_count = $this->testModel->where('id', $question_id[0]->test_id)->first()->no_of_questions;
                        $question_count = $this->model->where('test_id', $question_id[0]->test_id)->count();
                        $res = array('status' => 200, 'message' => 'Question Delete Successfully', 'result' => [], 'test_question_count' => $test_question_count, 'question_count' => $question_count);
                    } else {
                        $res = array('status' => 201, 'message' => 'Question Delete Not Successfully', 'result' => []);
                    }
                // }
            }
        }else{
            return redirect()->back();
        }
        return response()->json($res);
        die;
    }
    public function qestionckImageUpload(Request $request)
    {
        if($request->file('image')) 
        {
            //creating ckedtor image link & upload img public folder
            $editorImg = $this->ckeditorimglink(
                                $request->file('image'),
                                $request->slug
                            );
            return response()->json([
                'status'=>200, 
                'message'=>'image upload',
                'url' => $editorImg
            ]);
	    } else {
            return response()->json([
                'status'=>422, 
                'message'=>'image not uploaded',
                'url' => []
            ]);
	    }
    }
}

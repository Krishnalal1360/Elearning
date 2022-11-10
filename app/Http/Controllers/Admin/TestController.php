<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Test;
use App\Models\TestSeriesSubject;
use App\Models\TestSeries;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Transaction;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class TestController.
 */
class TestController extends Controller
{
    /**
     * @var model
     * @var testSeriesModel
     * @var testSeriesSubjectModel
     * @var questionModel
     * @var answerModel
     * @var transactionModel
     */
    protected $model;
    protected $testSeriesModel;
    protected $questionModel;
    protected $answerModel;
    protected $testSeriesSubjectModel;
    protected $transactionModel;
    /**
     * TestController constructor.
     *
     * @param model $model
     * @param testSeriesModel $testSeriesModel
     * @param testSeriesSubjectModel $testSeriesSubjectModel
     * @param questionModel $questionModel
     * @param answerModel $answerModel
     * @param transactionModel $transactionModel
     */
    public function __construct()
    {
        $this->model = new Test;
        $this->testSeriesModel = new TestSeries;
        $this->testSeriesSubjectModel = new TestSeriesSubject;
        $this->answerModel = new Answer;
        $this->questionModel = new Question;
        $this->transactionModel = new Transaction;
    }
    /**
     * TestController list method.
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
                                      ->leftJoin('test_series_subjects', 'test_series_subjects.id', '=', 'tests.test_series_subject_id')
                                      ->where('tests.test_series_id', $whereid)
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->leftJoin('test_series_subjects', 'test_series_subjects.id', '=', 'tests.test_series_subject_id')
                                                ->where('tests.test_series_id', $whereid);
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("tests.*, test_series_subjects.all_subject_name"))
                            ->leftJoin('test_series_subjects', 'test_series_subjects.id', '=', 'tests.test_series_subject_id')
                            ->where('tests.test_series_id', $whereid)
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('all_subject_name','LIKE', '%' . $req->name_filter . '%')->orWhere('test_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('all_subject_name', 'LIKE', '%' . $req->name_filter . '%')->orWhere('test_name','LIKE', '%' . $req->name_filter . '%');
            }
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    if($output->is_active == 1) {
                        $status = 'Active';
                        $icon = '<i class="fa fa-toggle-on" style="color: #85bc3e"></i></a>';
                    } else {
                        $status = 'Inactive';
                        $icon = '<i class="fa fa-toggle-off" style="color: #85bc3e"></i></a>';
                    }
                    $transaction = $this->transactionModel->where('test_series_id', $output->test_series_id)->where('is_validity', 1)->count();
                    // if($transaction == 0) { 
                        $action = '<a href="'.route('admin.test_series.test.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.test_series.test.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                                '<a href="javascript:void(0)" class="test_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                                '<a href="javascript:void(0)" class="test_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.test_series.test.question.list', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-list" style="color: #85bc3e"></i></a>';
                    // } else {
                    //     $action = '<a href="'.route('admin.test_series.test.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                    //             '<a href="'.route('admin.test_series.test.question.list', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-list" style="color: #85bc3e"></i></a>';
                    // }
                    $data[] = array(
                        "test_name"=>$output->test_name,
                        "all_subject_name"=>$output->all_subject_name,
                        "test_duration"=>$output->test_duration.' Mins',                      
                        "no_of_questions"=>$output->no_of_questions,                      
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
        $test_series = $this->testSeriesModel->where('id', base64_decode($id))->first();
        if($test_series != null) {
            $test_series_name = $test_series->test_series_name;
            $transaction = $this->transactionModel->where('test_series_id', base64_decode($id))->where('is_validity', 1)->count();
            return view('admin.pages.test.list', compact('id', 'test_series_name', 'transaction'));
        } else {
            return redirect()->route('admin.test_series.list');
        }
    }
    /**
     * TestController add method.
     *
     */
    public function add(Request $req, $id)
    {
        $subject = $this->testSeriesSubjectModel->where('test_series_id', base64_decode($id))->get();
        $test_series = $this->testSeriesModel->where('id', base64_decode($id))->first();
        if($test_series != null) {
            $test_series_name = $test_series->test_series_name;
            return view('admin.pages.test.add', compact('id', 'subject', 'test_series_name'));
        } else {
            return redirect()->back();
        }
        
    }
    /**
     * TestController edit method.
     *
     */
    public function edit($id)
    {
        $editid = base64_decode($id);
        $test = $this->model->where('id', $editid)->first();
        if($test != null) {
            $subject = $this->testSeriesSubjectModel->where('test_series_id', $test->test_series_id)->get();
            $test_id = base64_encode($test->test_series_id);
            return view('admin.pages.test.edit', compact('test', 'id', 'subject', 'test_id'));
        } else {
            return redirect()->back();
        } 
    }
    /**
     * TestController save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            $test_series_id = base64_decode($req->test_series_id);
            $subject = $req->subject;
            $name = $req->name;
            $test_duration = $req->test_duration;
            $test_questions_number = $req->test_questions_number;
            $edit_id = $req->edit_id;
            if($edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'test_series_id' => $test_series_id,
                        'test_series_subject_id' => $subject,               
                        'test_name' => $name,               
                        'test_duration' => $test_duration,               
                        'no_of_questions' => $test_questions_number,               
                    ];
                    
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $test_count = $this->model->where('test_series_id', $test_series_id)->count();
                        $this->testSeriesModel->where('id', $test_series_id)->update(['no_of_test'=>$test_count]);
                        $response = array('status' => 200, 'message' => 'test created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no test created', 'result' => []);
                    }
                } else {
                    $test = $this->model->where('id', $edit_id)->first();
                    if($test != null) {
                        $update_arr = [
                            'test_series_id' => $test_series_id,
                            'test_series_subject_id' => $subject,               
                            'test_name' => $name,               
                            'test_duration' => $test_duration,               
                            'no_of_questions' => $test_questions_number,                  
                        ];
                        // $transaction = $this->transactionModel->where('test_series_id', $test_series_id)->where('is_validity', 1)->count();
                        // if($transaction > 0) {
                        //     $response = array('status' => 201, 'message' => 'Test Attached With Student, You Cannot Update This', 'result' => []);
                        // } else {
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $response = array('status' => 200, 'message' => 'test updated successfully', 'result' => $update);
                            } else {
                                $response = array('status' => 201, 'message' => 'no test updated', 'result' => []);
                            }
                        // }
                    } else {
                        $response = array('status' => 201, 'message' => 'no test found', 'result' => []);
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
     * TestController view method.
     *
     */
    public function view($id)
    {
        $editid = base64_decode($id);
        $test = $this->model->where('id', $editid)->first();
        if($test != null) {
            $test_id = base64_encode($test->test_series_id);
            $transaction = $this->transactionModel->where('test_series_id', $test->test_series_id)->where('is_validity', 1)->count();
            return view('admin.pages.test.view', compact('test', 'id', 'test_id', 'transaction'));
        } else {
            return redirect()->back();
        } 
    }
    /**
     * TestController status method.
     *
     */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $test = $this->model->where('id', $id)->first();
        if($test != null) {
            $transaction = $this->transactionModel->where('test_series_id', $test->test_series_id)->where('is_validity', 1)->count();
            // if($transaction > 0) {
            //     $res = array('status' => 201, 'message' => 'Test Attached With Student, You Cannot Change The Status', 'result' => []);
            // } else {
                if($test->is_active == 0) {
                    $update_arr = [
                        'is_active' => 1,                    
                    ];
                } else {
                    $update_arr = [
                        'is_active' => 0,                    
                    ];
                }
                $update = $this->model->where('id', $id)->update($update_arr);
                if($update) {
                    $res = array('status' => 200, 'message' => 'Test Status Change Successfully', 'result' => $update);
                } else {
                    $res = array('status' => 201, 'message' => 'Test Status Not Change Successfully', 'result' => []);
                }
            // }
        } else {
            return redirect()->back();
        }
        return response()->json($res);
        die;
    }
    /**
     * TestController delete method.
     *
     */
    public function delete(Request $req)
    {
        $editid = base64_decode($req->id);
        if($editid) {
            $test_id = $this->model->where('id', $editid)->get();
            if(count($test_id) == 0) {
                $res = array('status' => 201, 'message' => 'test not found', 'result' => []);
            } else {
                $transaction = $this->transactionModel->where('test_series_id', $test_id[0]->test_series_id)->where('is_validity', 1)->count();
                // if($transaction > 0) {
                //     $res = array('status' => 201, 'message' => 'Test Attached With Student, You Cannot Delete This', 'result' => []);
                // } else {
                    $delete = $this->model->where('id', $editid)->delete();
                    if($delete) {
                        $test_series_id = $test_id[0]->test_series_id;
                        $this->questionModel->where('test_series_id', $test_series_id)->delete();
                        $this->answerModel->where('test_series_id', $test_series_id)->delete();
                        $test_count = $this->model->where('test_series_id', $test_series_id)->count();
                        if($test_count == 0) {
                            $upd = [
                                    'no_of_test' => $test_count,
                                    'is_active' => 0
                                   ];
                        } else {
                            $upd = [
                                    'no_of_test' => $test_count
                                   ];
                        }
                        $this->testSeriesModel->where('id', $test_id[0]->test_series_id)->update($upd);
                        $res = array('status' => 200, 'message' => 'Test Delete Successfully', 'result' => []);
                    } else {
                        $res = array('status' => 201, 'message' => 'Test Delete Not Successfully', 'result' => []);
                    }
                // }
            }
        }else{
            return redirect()->back();
        }
        return response()->json($res);
        die;
    }
}

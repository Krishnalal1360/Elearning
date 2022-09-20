<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\Classs;
use App\Models\Chapter;
use App\Models\Transaction;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class ClassController.
 */
class ClassController extends Controller
{
    /**
     * @var model
     * @var batchModel
     * @var subjectModel
     * @var chapterModel
     * @var transactionModel
     */
    protected $model;
    protected $batchModel;
    protected $subjectModel;
    protected $chapterModel;
    protected $transactionModel;
    /**
     * ClassController constructor.
     *
     * @param model $model
     * @param batchModel $batchModel
     * @param subjectModel $subjectModel
     * @param chapterModel $chapterModel
     * @param transactionModel $transactionModel
     */
    public function __construct()
    {
        $this->model = new Classs;
        $this->batchModel = new Batch;
        $this->subjectModel = new Subject;
        $this->chapterModel = new Chapter;
        $this->transactionModel = new Transaction;
    }
    /**
     * ClassController list method.
     *
     */
    public function index(Request $req)
    {
    	if($req->post()){
            $draw = $req->draw;
            $row = $req->start;
            $rowperpage = $req->length; // Rows display per page
            $columnIndex = $req->order[0]['column']; // Column index
            $columnName = $req->columns[$columnIndex]['data'] ? $req->columns[$columnIndex]['data'] : 'id'; // Column name
            $columnSortOrder = $req->order[0]['dir']; // asc or desc
            ## Total number of records without filtering
            $outputtotalRecord = $this->model
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model;
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("classes.*"))
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('class_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('class_name', 'LIKE', '%' . $req->name_filter . '%');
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
                    $transaction = $this->transactionModel->where('batch_id', $output->batch_id)->where('is_validity', 1)->count();
                    // if($transaction == 0) { 
                        $action = '<a href="'.route('admin.class.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                            '<a href="'.route('admin.class.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                            '<a href="javascript:void(0)" class="class_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                            '<a href="javascript:void(0)" class="class_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>';
                    // } else {
                    //     $action = '<a href="'.route('admin.class.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>';
                    // }
                    $data[] = array(
                        "class_name"=>$output->class_name,
                        "class_date_time"=>date('d-m-Y h:i a', strtotime($output->class_date_time)),
                        "class_link"=>$output->class_link,                    
                        "action"=> $action.'</div>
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
        return view('admin.pages.class.list');
    }
    /**
     * ClassController class add method.
     *
     */
    public function add(Request $req)
    {
        $batch = $this->batchModel->get();
        // foreach ($batch as $key => $value) {
        //     $batch[$key]['count'] = $this->transactionModel->where('batch_id', $value->id)->where('is_validity', 1)->count();
        // }
        return view('admin.pages.class.add', compact('batch'));
    }
    /**
     * ClassController class edit method.
     *
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $class = $this->model->where('id', $id)->first();
        $batch = $this->batchModel->get();
        $select_batch = $this->batchModel->where('id', $class->batch_id)->first();
        $subject = $this->subjectModel->where('batch_id', $class->batch_id)->where('is_active', 1)->get();
        $chapter = $this->chapterModel->where('subject_id', $class->subject_id)->get();
        if($class != null) {
            return view('admin.pages.class.edit', compact('class', 'batch', 'subject', 'chapter', 'select_batch'));
        } else {
            return redirect()->route('admin.class.list');
        } 
    }
    /**
     * ClassController get subject list method.
     *
     */
    public function getbatchsubject(Request $req)
    {
        try {
            $batch = $this->batchModel->where('id',$req->batchId)->first();
            $start_date = date('Y-m-d', strtotime($batch->start_date));
            $end_date = date('Y-m-d', strtotime($batch->end_date));
            $subject = $this->subjectModel->where('batch_id',$req->batchId)->where('is_active', 1)->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $subject, 'sd'=>$start_date, 'ed'=>$end_date];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * ClassController get subject list method.
     *
     */
    public function getsubjectchapter(Request $req)
    {
        try {
            $chapter = $this->chapterModel->where('subject_id',$req->subjectId)->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $chapter];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * ClassController class save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            $batch_id = $req->batch_name;
            $subject_id = $req->subject_name;
            $chapter_id = $req->chapter_name;
            $name = $req->name;
            $dateTime = date('Y-m-d H:i:s', strtotime($req->class_date_time));
            $joinLink = $req->class_join_link;
            $status = $req->status;
            $edit_id = $req->edit_id;
            if($edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'batch_id' => $batch_id,
                        'subject_id' => $subject_id,
                        'chapter_id' => $chapter_id,
                        'class_name' => $name,                                      
                        'class_date_time' => $dateTime,                                      
                        'class_link' => $joinLink,                                      
                        'is_active' => $status,                                      
                    ];
                    
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $batch_exist = $this->model->where('batch_id', $batch_id)->where('is_active', 1)->count();
                        if($batch_exist == 1) {
                            $this->batchModel->where('id', $batch_id)->update(['is_active'=>1]);
                        }
                        $response = array('status' => 200, 'message' => 'class created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no class created', 'result' => []);
                    }
                } else {
                    $class = $this->model->where('id', $edit_id)->first();
                    if($class != null) {
                        $update_arr = [
                            'batch_id' => $batch_id,
                            'subject_id' => $subject_id,
                            'chapter_id' => $chapter_id,
                            'class_name' => $name,                                      
                            'class_date_time' => $dateTime,                                      
                            'class_link' => $joinLink,                                      
                            'is_active' => $status,                   
                        ];
                        $transaction = $this->transactionModel->where('batch_id', $batch_id)->where('is_validity', 1)->count();
                        // if($transaction > 0) {
                        //     $response = array('status' => 201, 'message' => 'Class Attached With Student, You Cannot Update This', 'result' => []);
                        // } else {
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $response = array('status' => 200, 'message' => 'class updated successfully', 'result' => $update);
                            } else {
                                $response = array('status' => 201, 'message' => 'no class updated', 'result' => []);
                            }
                        // }
                    } else {
                        $response = array('status' => 201, 'message' => 'no class found', 'result' => []);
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
     * ClassController class view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $class = $this->model->where('id', $id)->first();
        if($class != null) {
            $transaction = $this->transactionModel->where('batch_id', $class->batch_id)->where('is_validity', 1)->count();
            return view('admin.pages.class.view', compact('class', 'transaction'));
        } else {
            return redirect()->route('admin.class.list');
        } 
    }
    /**
     * ClassController class status method.
     *
     */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $class = $this->model->where('id', $id)->first();
        if($class != null) {
            $transaction = $this->transactionModel->where('batch_id', $class->batch_id)->where('is_validity', 1)->count();
            // if($transaction > 0) {
            //     $res = array('status' => 201, 'message' => 'Class Attached With Student, You Cannot Change The Status', 'result' => []);
            // } else {
                if($class->is_active == 0) {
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
                    $batch_exist = $this->model->where('batch_id', $class->batch_id)->where('is_active', 0)->count();
                    if($batch_exist == 1) {
                        $this->batchModel->where('id', $class->batch_id)->update(['is_active'=>0]);
                    }
                    $res = array('status' => 200, 'message' => 'Class Status Change Successfully', 'result' => $update);
                } else {
                    $res = array('status' => 201, 'message' => 'Class Status Not Change Successfully', 'result' => []);
                }
            // }
        } else {
            return redirect()->route('admin.class.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * ClassController class delete method.
     *
     */
    public function delete(Request $req)
    {
        $id = base64_decode($req->id);
        if($id) {
            $class = $this->model->where('id', $id)->first();
            if($class == null) {
                $res = array('status' => 201, 'message' => 'class not found', 'result' => []);
            } else {
                $transaction = $this->transactionModel->where('batch_id', $class->batch_id)->where('is_validity', 1)->count();
                // if($transaction > 0) {
                //     $res = array('status' => 201, 'message' => 'Class Attached With Student, You Cannot Delete This', 'result' => []);
                // } else {
                    $delete = $this->model->where('id', $id)->delete();
                    if($delete) {
                        $batch_exist = $this->model->where('batch_id', $class->batch_id)->where('is_active', 1)->count();
                        if($batch_exist == 0) {
                            $this->batchModel->where('id', $batch_id)->update(['is_active'=>0]);
                        }
                        $res = array('status' => 200, 'message' => 'Class Delete Successfully', 'result' => []);
                    } else {
                        $res = array('status' => 201, 'message' => 'CLass Delete Not Successfully', 'result' => []);
                    }
                // }
            }
        }else{
            return redirect()->route('admin.class.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * ClassController get batch duration method.
     *
     */
    public function getbatchduration(Request $req)
    {
        try {
            $batch = $this->batchModel->where('id',$req->batchId)->first();
            $start_date = $batch->start_date;
            $end_date = $batch->end_date;
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $batch, 'start' => $start_date, 'end' => $end_date];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 201, 'message' => 'failure', 'result' => [], 'start' => '', 'end' => ''];
            return response()->json($myArray);
        }  
    }
}

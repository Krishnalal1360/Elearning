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
 * Class ChapterController.
 */
class ChapterController extends Controller
{
    /**
     * @var model
     * @var batchModel
     * @var classModel
     * @var subjectModel
     * @var transactionModel
     */
    protected $model;
    protected $batchModel;
    protected $classModel;
    protected $subjectModel;
    protected $transactionModel;
    /**
     * ChapterController constructor.
     *
     * @param model $model
     * @param batchModel $batchModel
     * @param classModel $classModel
     * @param subjectModel $subjectModel
     * @param transactionModel $transactionModel
     */
    public function __construct()
    {
        $this->model = new Chapter;
        $this->batchModel = new Batch;
        $this->classModel = new Classs;
        $this->subjectModel = new Subject;
        $this->transactionModel = new Transaction;
    }
    /**
     * ChapterController list method.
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
                                      ->leftJoin('subjects', 'subjects.id', '=', 'chapters.subject_id')
                                      ->where('subject_id', $whereid)
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                 ->leftJoin('subjects', 'subjects.id', '=', 'chapters.subject_id')
                                                 ->where('subject_id', $whereid);
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("chapters.*, subjects.subject_name"))
                            ->leftJoin('subjects', 'subjects.id', '=', 'chapters.subject_id')
                            ->where('subject_id', $whereid)
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('subject_name','LIKE', '%' . $req->name_filter . '%')->orWhere('chapter_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('subject_name', 'LIKE', '%' . $req->name_filter . '%')->orWhere('chapter_name','LIKE', '%' . $req->name_filter . '%');
            }
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    $subject = $this->subjectModel->where('id', $output->subject_id)->first();
                    $transaction = $this->transactionModel->where('batch_id', $subject->batch_id)->where('is_validity', 1)->count();
                    // if($transaction == 0) { 
                        $action = '<a href="'.route('admin.subject.chapter.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.subject.chapter.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                                '<a href="javascript:void(0)" class="chapter_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>';
                    // } else {
                    //     $action = '<a href="'.route('admin.subject.chapter.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>';
                    // }
                    $data[] = array(
                        "chapter_name"=>$output->chapter_name,
                        "subject_name"=>$output->getSubject->subject_name,                      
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
        $subject = $this->subjectModel->where('id', base64_decode($id))->first();
        $transaction = $this->transactionModel->where('batch_id', $subject->batch_id)->where('is_validity', 1)->count();
        return view('admin.pages.chapter.list', compact('id', 'transaction'));
    }
    /**
     * ChapterController chapter add method.
     *
     */
    public function add(Request $req, $id)
    {
        $subject = $this->subjectModel->where('id', base64_decode($id))->first();
        return view('admin.pages.chapter.add', compact('id', 'subject'));
    }
    /**
     * ChapterController chapter edit method.
     *
     */
    public function edit($id)
    {
        $editid = base64_decode($id);
        $chapter = $this->model->where('id', $editid)->first();
        if($chapter != null) {
            $subject_id = base64_encode($chapter->subject_id);
            return view('admin.pages.chapter.edit', compact('chapter', 'id', 'subject_id'));
        } else {
            return redirect()->back();
        } 
    }
    /**
     * ChapterController chapter save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            $subject_id = base64_decode($req->subject_id);
            $name = $req->name;
            $edit_id = $req->edit_id;
            if($edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'subject_id' => $subject_id,
                        'chapter_name' => $name,               
                    ];
                    
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $response = array('status' => 200, 'message' => 'chapter created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no subject created', 'result' => []);
                    }
                } else {
                    $chapter = $this->model->where('id', $edit_id)->first();
                    if($chapter != null) {
                        $update_arr = [
                            'subject_id' => $subject_id,
                            'chapter_name' => $name,                   
                        ];
                        $subject = $this->subjectModel->where('id', $subject_id)->get();
                        $transaction = $this->transactionModel->where('batch_id', $subject[0]->batch_id)->where('is_validity', 1)->count();
                        // if($transaction > 0) {
                        //     $response = array('status' => 201, 'message' => 'Subject Attached With Student, You Cannot Update This', 'result' => []);
                        // } else {
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $response = array('status' => 200, 'message' => 'chapter updated successfully', 'result' => $update);
                            } else {
                                $response = array('status' => 201, 'message' => 'no chapter updated', 'result' => []);
                            }
                        // }
                    } else {
                        $response = array('status' => 201, 'message' => 'no chapter found', 'result' => []);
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
     * ChapterController chapter view method.
     *
     */
    public function view($id)
    {
        $editid = base64_decode($id);
        $chapter = $this->model->where('id', $editid)->first();
        if($chapter != null) {
            $subject_id = base64_encode($chapter->subject_id);
            $subject = $this->subjectModel->where('id', $chapter->subject_id)->first();
            $transaction = $this->transactionModel->where('batch_id', $subject->batch_id)->where('is_validity', 1)->count();
            return view('admin.pages.chapter.view', compact('chapter', 'id', 'subject_id', 'transaction'));
        } else {
            return redirect()->back();
        } 
    }
    /**
     * ChapterController chapter delete method.
     *
     */
    public function delete(Request $req)
    {
        $editid = base64_decode($req->id);
        if($editid) {
            $chapter = $this->model->where('id', $editid)->get();
            if(count($chapter) == 0) {
                $res = array('status' => 201, 'message' => 'subject not found', 'result' => []);
            } else {
                $subject = $this->subjectModel->where('id', $chapter[0]->subject_id)->get();
                $transaction = $this->transactionModel->where('batch_id', $subject[0]->batch_id)->where('is_validity', 1)->count();
                // if($transaction > 0) {
                //     $res = array('status' => 201, 'message' => 'Subject Attached With Student, You Cannot Delete This', 'result' => []);
                // } else {
                    $delete = $this->model->where('id', $editid)->delete();
                    if($delete) {
                        $res = array('status' => 200, 'message' => 'Chapter Delete Successfully', 'result' => []);
                    } else {
                        $res = array('status' => 201, 'message' => 'Chapter Delete Not Successfully', 'result' => []);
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

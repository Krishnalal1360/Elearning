<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\AllSubject;
use App\Models\Classs;
use App\Models\Chapter;
use App\Models\Transaction;
use App\Models\TestSeriesSubject;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class SubjectController.
 */
class SubjectController extends Controller
{
    /**
     * @var model
     * @var batchModel
     * @var classModel
     * @var chapterModel
     * @var allSubjectModel
     * @var transactionModel
     * @var testSeriesSubjectModel
     */
    protected $model;
    protected $batchModel;
    protected $classModel;
    protected $chapterModel;
    protected $allSubjectModel;
    protected $transactionModel;
    protected $testSeriesSubjectModel;
    /**
     * SubjectController constructor.
     *
     * @param model $model
     * @param batchModel $batchModel
     * @param classModel $classModel
     * @param chapterModel $chapterModel
     * @param allSubjectModel $allSubjectModel
     * @param transactionModel $transactionModel
     * @param testSeriesSubjectModel $testSeriesSubjectModel
     */
    public function __construct()
    {
        $this->model = new Subject;
        $this->batchModel = new Batch;
        $this->classModel = new Classs;
        $this->chapterModel = new Chapter;
        $this->allSubjectModel = new AllSubject;
        $this->transactionModel = new Transaction;
        $this->testSeriesSubjectModel = new TestSeriesSubject;
    }
    /**
     * SubjectController list method.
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
                                      ->leftJoin('batchs', 'batchs.id', '=', 'subjects.batch_id')
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->leftJoin('batchs', 'batchs.id', '=', 'subjects.batch_id');
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("subjects.*, batchs.batch_name"))
                            ->leftJoin('batchs', 'batchs.id', '=', 'subjects.batch_id')
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('subject_name','LIKE', '%' . $req->name_filter . '%')->orWhere('batch_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('subject_name', 'LIKE', '%' . $req->name_filter . '%')->orWhere('batch_name','LIKE', '%' . $req->name_filter . '%');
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
                    if($output->subject_image != '') {
                        $img = '<img src="'.asset('admin/images/subject/thumbnail').'/'.$output->subject_image.'" height=40px weight=40px>';
                    } else {
                        $img = '<img src="'.asset('admin/images/no-image.png').'" height=40px weight=40px>';
                    }
                    $transaction = $this->transactionModel->where('batch_id', $output->batch_id)->where('is_validity', 1)->count();
                    // if($transaction == 0) { 
                        $action = '<a href="'.route('admin.subject.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                            '<a href="'.route('admin.subject.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                            '<a href="javascript:void(0)" class="subject_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                            '<a href="javascript:void(0)" class="subject_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>'.
                            '<a href="'.route('admin.subject.chapter.list', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-book" style="color: #85bc3e"></i></a>';
                    // } else {
                    //     $action = '<a href="'.route('admin.subject.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                    //         '<a href="'.route('admin.subject.chapter.list', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-book" style="color: #85bc3e"></i></a>';
                    // }
                    $data[] = array(
                        "batch_name"=>$output->batch_name,
                        "subject_name"=>$output->subject_name,
                        "subject_image"=>$img,                       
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
        return view('admin.pages.subject.list');
    }
    /**
     * SubjectController subject add method.
     *
     */
    public function add(Request $req)
    {
        $batch = $this->batchModel->get();
        // foreach ($batch as $key => $value) {
        //     $batch[$key]['count'] = $this->transactionModel->where('batch_id', $value->id)->where('is_validity', 1)->count();
        // }
        return view('admin.pages.subject.add', compact('batch'));
    }
    /**
     * SubjectController subject edit method.
     *
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $subject = $this->model->where('id', $id)->first();
        $batch = $this->batchModel->get();
        if($subject != null) {
            return view('admin.pages.subject.edit', compact('subject', 'batch'));
        } else {
            return redirect()->route('admin.subject.list');
        } 
    }
    /**
     * SubjectController subject save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            $batch_id = $req->batch_name;
            $name = $req->name;
            $status = $req->status;
            $edit_id = $req->edit_id;
            if($edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'batch_id' => $batch_id,
                        'subject_name' => $name,                                      
                        'is_active' => $status,                                      
                    ];
                    $filename = '';
                    if($req->file('subject_image')) {
                        if($req->file('subject_image')->isValid()){
                            $file = $req->file('subject_image');
                            if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                // $image_info = getimagesize($file);
                                // if($image_info){
                                //     if($image_info[0] >= 250 && $image_info[1] >= 250){
                                        $filename = time().'.'.$file->getClientOriginalExtension();
                                        $path = 'subject';
                                        $destination = public_path('admin/images/subject');
                                        $upload_location = $path.'/'.$filename;
                                        $img = Image::make($file->getRealPath());
                                        $img->fit(500, 300, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })->save($destination.'/'.$filename);
                                        $img->fit(100, 80, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })->save($destination.'/thumbnail/'.$filename);
                                //     }
                                // }
                            }
                        }
                    }
                    if($filename){
                        $insert_arr['subject_image'] = $filename;
                    }
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $all_subject = $this->allSubjectModel->where('subject_name', trim($name))->count();
                        if($all_subject == 0) {
                            $int_arr = [
                                'subject_name' => $name      
                            ];
                            $this->allSubjectModel->create($int_arr);
                        }
                        $response = array('status' => 200, 'message' => 'subject created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no subject created', 'result' => []);
                    }
                } else {
                    $subject = $this->model->where('id', $edit_id)->first();
                    if($subject != null) {
                        $update_arr = [
                            'batch_id' => $batch_id,
                            'subject_name' => $name,                                      
                            'is_active' => $status,                    
                        ];
                        $filename = '';
                        if($req->file('subject_image')) {
                            if($req->file('subject_image')->isValid()){
                                $file = $req->file('subject_image');
                                if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                    // $image_info = getimagesize($file);
                                    // if($image_info){
                                    //     if($image_info[0] >= 250 && $image_info[1] >= 250){
                                            if(File::exists(public_path('admin/images/subject/'.$subject->subject_image))) {
                                                //unlik uploaded file
                                                @unlink(public_path('admin/images/subject/'.$subject->subject_image));
                                            }
                                            if(File::exists(public_path('admin/images/subject/thumbnail/'.$subject->subject_image))) {
                                                //unlik uploaded file
                                                @unlink(public_path('admin/images/subject/thumbnail/'.$subject->subject_image));
                                            }
                                            $filename = time().'.'.$file->getClientOriginalExtension();
                                            $path = 'subject';
                                            $destination = public_path('admin/images/subject');
                                            $upload_location = $path.'/'.$filename;
                                            $img = Image::make($file->getRealPath());
                                            $img->fit(500, 300, function ($constraint) {
                                                $constraint->aspectRatio();
                                            })->save($destination.'/'.$filename);
                                            $img->fit(100, 80, function ($constraint) {
                                                $constraint->aspectRatio();
                                            })->save($destination.'/thumbnail/'.$filename);
                                    //     }
                                    // }
                                }
                            }
                        }
                        if($filename){
                            $update_arr['subject_image'] = $filename;
                        }
                        $transaction = $this->transactionModel->where('batch_id', $batch_id)->where('is_validity', 1)->count();
                        // if($transaction > 0) {
                        //     $response = array('status' => 201, 'message' => 'Subject Attached With Student, You Cannot Update This', 'result' => []);
                        // } else {
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $all_subject = $this->allSubjectModel->where('subject_name', trim($name))->count();
                                if($all_subject == 0) {
                                    $int_arr = [
                                        'subject_name' => $name       
                                    ];
                                    $this->allSubjectModel->create($int_arr);
                                } else {
                                    $upd_arr = [
                                        'subject_name' => $name     
                                    ];
                                    $this->allSubjectModel->where('subject_name', trim($name))->update($upd_arr);
                                }
                                $response = array('status' => 200, 'message' => 'subject updated successfully', 'result' => $update);
                            } else {
                                $response = array('status' => 201, 'message' => 'no subject updated', 'result' => []);
                            }
                        // }
                    } else {
                        $response = array('status' => 201, 'message' => 'no subject found', 'result' => []);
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
     * SubjectController subject view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $subject = $this->model->select(DB::raw("subjects.*, batchs.batch_name"))->leftJoin('batchs', 'batchs.id', '=', 'subjects.batch_id')->where('subjects.id', $id)->first();
        if($subject != null) {
            $transaction = $this->transactionModel->where('batch_id', $subject->batch_id)->where('is_validity', 1)->count();
            return view('admin.pages.subject.view', compact('subject', 'transaction'));
        } else {
            return redirect()->route('admin.subject.list');
        } 
    }
    /**
     * SubjectController subject status method.
     *
     */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $subject = $this->model->where('id', $id)->first();
        if($subject != null) {
            $transaction = $this->transactionModel->where('batch_id', $subject->batch_id)->where('is_validity', 1)->count();
            // if($transaction > 0) {
            //     $res = array('status' => 201, 'message' => 'Subject Attached With Student, You Cannot Change The Status', 'result' => []);
            // } else {
                if($subject->is_active == 0) {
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
                    $res = array('status' => 200, 'message' => 'Subject Status Change Successfully', 'result' => $update);
                } else {
                    $res = array('status' => 201, 'message' => 'Subject Status Not Change Successfully', 'result' => []);
                }
            // }
        } else {
            return redirect()->route('admin.subject.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * SubjectController subject delete method.
     *
     */
    public function delete(Request $req)
    {
        $id = base64_decode($req->id);
        if($id) {
            $subject = $this->model->where('id', $id)->get();
            if(count($subject) == 0) {
                $res = array('status' => 201, 'message' => 'subject not found', 'result' => []);
            } else {
                $transaction = $this->transactionModel->where('batch_id', $subject[0]->batch_id)->where('is_validity', 1)->count();
                if($transaction > 0) {
                    $res = array('status' => 201, 'message' => 'Subject Attached With Student, You Cannot Delete This', 'result' => []);
                } else {
                    $delete = $this->model->where('id', $id)->delete();
                    if($delete) {
                        $chapter = $this->chapterModel->where('subject_id', $id)->count();
                        if($chapter > 0){
                            $this->chapterModel->where('subject_id', $id)->delete();
                        }
                        $allSubject = $this->allSubjectModel->where('subject_name', $subject[0]->subject_name)->get();
                        if(count($allSubject) > 0){
                            foreach ($allSubject as $key => $value) {
                                $testSeriesSubject = $this->testSeriesSubjectModel->where('all_subject_id', $value->id)->count();
                                if($testSeriesSubject == 0) {
                                    $this->allSubjectModel->where('id', $value->id)->delete();
                                }
                            } 
                        }
                        $res = array('status' => 200, 'message' => 'Subject Delete Successfully', 'result' => []);
                    } else {
                        $res = array('status' => 201, 'message' => 'Subject Delete Not Successfully', 'result' => []);
                    }
                }
            }
        }else{
            return redirect()->route('admin.subject.list');
        }
        return response()->json($res);
        die;
    }
}

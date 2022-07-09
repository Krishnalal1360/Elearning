<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\Classs;
use App\Models\Chapter;
use App\Models\StudyMetarial;
/**
 * Class StudyMaterialController.
 */
class StudyMaterialController extends Controller
{
   /**
     * @var model
     * @var categoryModel
     * @var batchModel
     * @var subjectModel
     * @var classModel
     * @var chapterModel
    */
    protected $model;
    protected $categoryModel;
    protected $batchModel;
    protected $subjectModel;
    protected $classModel;
    protected $chapterModel;
    
    /**
     * StudyMaterialController constructor.
     *
     * @param model $model
     * @param categoryModel $categoryModel
     * @param batchModel $batchModel
     * @param subjectModel $subjectModel
     * @param classModel $classModel
     * @param chapterModel $chapterModel
    */
    public function __construct()
    {
        $this->model = new StudyMetarial; 
        $this->categoryModel = new Category;       
        $this->batchModel = new Batch;       
        $this->subjectModel = new Subject;       
        $this->classModel = new Classs;       
        $this->chapterModel = new Chapter;       
    }
    /**
     * StudyMaterialController class list method.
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
                            ->select(DB::raw("study_materials.*"))
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);            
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
                    $data[] = array(
                        "id"=>$output->id,
                        "category_name"=>$output->id,
                        "batch_name"=>$output->id,
                        "subject_name"=>$output->getSubject->subject_name,                       
                        "chapter_name"=>$output->getChapter->chapter_name,                       
                        "class_name"=>$output->getClass->class_name,                       
                        "pdf_file_links"=>$output->id,                       
                        "youtube_link"=>$output->id,                       
                        "action"=>'<a href="'.route('admin.studymaterial.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                        '<a href="'.route('admin.studymaterial.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                        '<a href="javascript:void(0)" class="class_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                        '<a href="javascript:void(0)" class="class_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>
                                </div>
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
        return view('admin.pages.studymaterial.list');
    }
    /**
     * StudyMaterialController class add method.
     *
     */
    public function add(Request $req)
    {
        $category = $this->categoryModel->get();
        return view('admin.pages.studymaterial.add', compact('category'));
    }

    /**
     * StudyMaterialController get batch list method.
     *
     */
    public function getCaterogyBatch(Request $req)
    {
        try {
            $batch = $this->batchModel->where('cat_id',$req->catId )->where('is_active', 1)->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $batch];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }

    /**
     * StudyMaterialController get subject list method.
     *
     */
    public function getBatchSubject(Request $req)
    {
        try {
            $subject = $this->subjectModel->where('batch_id',$req->batchId )->where('is_active', 1)->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $subject];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * StudyMaterialController get chapter list method.
     *
     */
    public function getSubjectchapter(Request $req)
    {
        try {            
            $chapter =$this->chapterModel->where('subject_id',$req->subjectId )->get();            
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $chapter];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * StudyMaterialController get class list method.
     *
     */
    public function getsubjectclass(Request $req)
    {
        try {
            $classes = $this->classModel->where('batch_id',$req->batchId )->where('subject_id',$req->subjectId )->get();          
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $classes];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
}

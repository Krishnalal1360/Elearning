<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Category;
use App\Models\ClassType;
use App\Models\TradeType;
use App\Models\DegreeType;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use App\Mail\StudentVerificationMail;
use App\Rules\DuplicateEmailCheck;
use App\Jobs\EmailVerifyRegister;

/**
 * Class BatchController.
 */
class StudentController extends Controller
{
    /**
     * @var model
     * @var categoryModel
     * @var batchModel
     * @var classTypeModel
     * @var tradeTypeModel
     * @var degreeTypeModel
    */
    protected $model;
    protected $categoryModel;
    protected $batchModel;
    protected $classTypeModel;
    protected $tradeTypeModel;
    protected $degreeTypeModel;
    /**
     * StudentController constructor.
     *
     * @param model $model     
    */
    public function __construct()
    {
        $this->model = new Student;
        $this->categoryModel = new Category;
        $this->batchModel = new Batch;       
        $this->classTypeModel = new ClassType;       
        $this->tradeTypeModel = new TradeType;       
        $this->degreeTypeModel = new DegreeType;       
    }
    /**
     * StudentController list method.
     *
     */
    public function index(Request $req)
    {
        if($req->post()) {
            $draw = $req->draw;
            $row = $req->start;
            $rowperpage = $req->length; // Rows display per page
            $columnIndex = $req->order[0]['column']; // Column index
            $columnName = $req->columns[$columnIndex]['data'] ? $req->columns[$columnIndex]['data'] : 'id'; // Column name
            $columnSortOrder = $req->order[0]['dir']; // asc or desc
            ## Total number of records without filtering
            $outputtotalRecord = $this->model
                                      ->leftJoin('categorys', 'categorys.id', '=', 'students.category_id')
                                      ->leftJoin('batchs', 'batchs.id', '=', 'students.batch_id')
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->leftJoin('categorys', 'categorys.id', '=', 'students.category_id')
                                                ->leftJoin('batchs', 'batchs.id', '=', 'students.batch_id');
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("students.*"))
                            ->leftJoin('categorys', 'categorys.id', '=', 'students.category_id')
                            ->leftJoin('batchs', 'batchs.id', '=', 'students.batch_id')
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('full_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('full_name', 'LIKE', '%' . $req->name_filter . '%');
            }
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();            
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    if($output->isactive == 1) {
                        $status = 'Active';
                    } else {
                        $status = 'Inactive';
                    }                    
                    $data[] = array(
                        "full_name"=>$output->full_name,
                        "email"=>$output->email,
                        "batch_name" => isset($output->getBatch['batch_name'] ) ? $output->getBatch['batch_name'] : ' ',
                        "class_type" => isset($output->getStandard['class_name'] ) ? $output->getStandard['class_name'] : ' ' ,
                        "degree_type" => isset($output->getDegree['degree_name']) ? $output->getDegree['degree_name'] : ' ',
                        "college_name"=> $output->college_name,
                        "is_active"=> $status,                       
                        "action"=>'<a href="'.route('admin.student.edit', base64_encode($output->id)).'" style="padding: 5px;" title="Edit" ><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.'<a href="'.route('admin.student.veiw', base64_encode($output->id)).'" style="padding: 5px;" title="View" ><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.'<a class="change_status" data-sid="'.base64_encode($output->id).'" data-status="'.base64_encode($output->isactive).'" data-action="'.$output->isactive.'" href="javascript:void(0)" style="padding: 5px;" title="Change Status" ><i class="fa fa-check"  style="color: #85bc3e"></i></a>'.
                                 '<a href="javascript:void(0)" class="student_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;" title="Delete" ><i class="fa fa-trash" style="color: #85bc3e"></i></a>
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
        return view('admin.pages.student.list');
    }
    /**
     * StudentController student add method.
     *
     */
    public function add(Request $req)
    {
        $category = $this->categoryModel->where('is_active', 1)->get();
        $batch = $this->batchModel->where('is_active', 1)->get();
        $classType = $this->classTypeModel::get();
        $degreeType = $this->degreeTypeModel::get();
        $tradeType = $this->tradeTypeModel::get();
        return view('admin.pages.student.add', compact(['category', 'batch', 'classType', 'degreeType', 'tradeType']));
    }
    /**
     * StudentController getbatch method.
     *
     */
    public function getBatchCategory(Request $req)
    {
        try {
            $batch = $this->batchModel->where('cat_id',$req->cateGoryId)->where('is_active', 1)->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $batch];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
        
    }
    /**
     * StudentController getDegreeType method.
     *
     */
    public function getDegreeType(Request $req)
    {        
        try {
            $degreeType = $this->degreeTypeModel->where('class_type_id',$req->classTypeID)->get(); 
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $degreeType];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }
    }
    /**
     * StudentController getDegreeType method.
     *
     */
    public function getTradeType(Request $req)
    {        
        try {
            $tradeType = $this->tradeTypeModel->where('class_type_id',$req->classTypeID)->where('degree_type_id',$req->degreeTypeID)->get();            
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $tradeType];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }
    }
    /**
     * StudentController student save method.
     *
     */
    public function save(Request $req)
    {     
        try {  
            if ($req->post()) {                 
                $student_add_rules = [
                    'firstName'    => 'required|alpha',
                    'lastName' => 'required|alpha',         
                    'emailAddress' => ['required','regex:/(.+)@(.+)\.(.+)/i', new DuplicateEmailCheck($req->edit_id)],                    
                    'phoneNumber' => 'required|digits:10',            
                    'educationalBoard' => 'required|regex:/^[\pL\s\-]+$/u',            
                    'collegeName' => 'required|regex:/^[\pL\s\-]+$/u',            
                    'category_type_id' => 'required',            
                    //'batch_id' => 'required',        
                    'standard' => 'required'       
                ];
                $messsages = array(
                    'category_type_id.required'=>'The Category field is Required'  
                );
                $validator = Validator::make($req->all(), $student_add_rules, $messsages);                
                if ($validator->fails()) {
                    $response = ['status' => 201, 'message' => $validator->errors(), 'result' => $req->all() ];
                    return response()->json($response);
                }              
                $student_arr = [
                        'uname' => $req->emailAddress,
                        'first_name' => $req->firstName,
                        'last_name' => $req->lastName,
                        'full_name' => $req->firstName.' '.$req->lastName,
                        'email' => $req->emailAddress,
                        'email_verified_at' => date('Y-m-d'),
                        'email_verified' => 0,
                        'mobile' => $req->phoneNumber,
                        'mobile_verified' => 0,
                        'password' => null,
                        'status' => 0,
                        'educational_board' => $req->educationalBoard,
                        'college_name' => $req->collegeName,
                        'category_id' => $req->category_type_id,
                        'batch_id' => ($req->batch_id !='') ? $req->batch_id : 0,
                        'class_type_id' => $req->standard,
                        'degree_type_id' => ($req->degreeType !='') ? $req->degreeType : 0,
                        'trade_type_id' => ($req->trade !='') ? $req->trade : 0                            
                    ];                             
                if($req->edit_id == 0) {   
                    $student_arr['isactive'] = 1;     
                    $insert = $this->model->create($student_arr);
                    $studentId = DB::getPdo()->lastInsertId();                
                    $verifilink = route('student.email.verication.link', base64_encode($studentId));
                    if($insert) {
                        /*try { 
                            Mail::to($req->emailAddress)->send(new StudentVerificationMail([
                                'name' => $req->firstName.' '.$req->lastName ?? '',                        
                                'message' => '',
                                'verification_link' => $verifilink
                            ]));
                        } catch(\Exception $e) {
                           $response = ['status' => 201, 'message' => 'failure', 'result' => []];
                           return response()->json($response);
                        }*/
                        try {
                            $job = EmailVerifyRegister::dispatch($studentId)->onQueue('email_verify');
                        } catch (\Exception $e) {
                        }
                    }
                    $response = array('status' => 200, 'message' => 'Student save successfully', 'result' => $insert);
                } else {                                                   
                    $update = $this->model->where('id', $req->edit_id)->update($student_arr);
                    $response = array('status' => 200, 'message' => 'Student updated successfully', 'result' => $update);
                }
                return response()->json($response);
            } else {
                $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
                return response()->json($response);
            }            
        } catch(\Exception $e) {            
            $response = ['status' => 201, 'message' => 'failure', 'result' => []];
            return response()->json($response);
        }
    }
    /**
     * StudentController student view method.
     *
     */
    public function view(Request $req){
        $id = base64_decode($req->id);        
        $studentsData = $this->model->where('id',$id )->first();        
        return view('admin.pages.student.view', compact(['studentsData']));
    }
    /**
     * StudentController edit method.
     *
     */
    public function edit(Request $req){
        $id = base64_decode($req->id);
        $categories = $this->categoryModel->where('is_active', 1)->get();
        $batch = $this->batchModel->where('is_active', 1)->get();
        $classType = $this->classTypeModel::get();
        $degreeType = $this->degreeTypeModel::get();
        $tradeType = $this->tradeTypeModel::get();
        $studentsData = $this->model->where('id',$id )->first(); 
        return view('admin.pages.student.edit', compact(['categories','batch','classType','studentsData', 'degreeType', 'tradeType']));
    }

    /** Student Status change method.
     *
     * @param $req
     *
     * @return json
    */
    public function status(Request $req)
    {        
        try {              
            $status = base64_decode($req->status);
            $id = base64_decode($req->sid);
            if($status == 1) {
              $status = 0;
            } else {
              $status = 1;
            }            
            $success = $this->model->where('id', $id)->update(['isactive' => $status]);
            return response()->json(['success' => true, 'result' => $success], 200);
        } catch(Exception $ex) {
            return response()->json(['success' => false, 'result' => [] ], 201);
        }
    }
    /** Student delete change method.
     *
     * @param $req
     *
     * @return json
    */
    public function delete(Request $req)
    {
        try { 
            $response = [];
            if ($req->post()) {
                $id = base64_decode($req->id);
                $this->model->where('id', $id)->delete();
                $response = array('status' => 200, 'message' => 'success', 'result' => []);
                return response()->json(['success' => true, 'result' => $response], 200);
            }
        } catch(Exception $ex) {
            return response()->json(['success' => false, 'result' => [] ], 201);
        }
    }
}

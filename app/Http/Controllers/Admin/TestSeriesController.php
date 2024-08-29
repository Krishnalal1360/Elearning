<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\AllSubject;
use App\Models\Category;
use App\Models\TestSeries;
use App\Models\TestSeriesSubject;
use App\Models\Test;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Transaction;
use App\Jobs\TestSeriesValidityCheck;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class TestSeriesController.
 */
class TestSeriesController extends Controller
{
    /**
     * @var model
     * @var categoryModel
     * @var allSubjectModel
     * @var testSeriesSubjectModel
     * @var questionModel
     * @var answerModel
     * @var testModel
     * @var transactionModel
     */
    protected $model;
    protected $categoryModel;
    protected $allSubjectModel;
    protected $testSeriesSubjectModel;
    protected $questionModel;
    protected $answerModel;
    protected $testModel;
    protected $transactionModel;
    /**
     * TestSeriesController constructor.
     *
     * @param model $model
     * @param categoryModel $categoryModel
     * @param allSubjectModel $allSubjectModel
     * @param testSeriesSubjectModel $testSeriesSubjectModel
     * @param questionModel $questionModel
     * @param answerModel $answerModel
     * @param testModel $testModel
     * @param transactionModel $transactionModel
     */
    public function __construct()
    {
        $this->model = new TestSeries;
        $this->categoryModel = new Category;
        $this->allSubjectModel = new AllSubject;
        $this->testSeriesSubjectModel = new TestSeriesSubject;
        $this->questionModel = new Question;
        $this->answerModel = new Answer;
        $this->testModel = new Test;
        $this->transactionModel = new Transaction;
    }
    /**
     * TestSeriesController list method.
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
                                      ->leftJoin('categorys','test_series.category_id','=','categorys.id')
                                      ->leftJoin('test_series_subjects','test_series.id','=','test_series_subjects.test_series_id')
                                      ->groupBy('test_series.id')
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->leftJoin('categorys','test_series.category_id','=','categorys.id')
                                                ->leftJoin('test_series_subjects','test_series.id','=','test_series_subjects.test_series_id')
                                                ->groupBy('test_series.id');
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("test_series.*, categorys.name, GROUP_CONCAT(DISTINCT(test_series_subjects.all_subject_name) SEPARATOR ' , ') as subjects"))
                            ->leftJoin('categorys','test_series.category_id','=','categorys.id')
                            ->leftJoin('test_series_subjects','test_series.id','=','test_series_subjects.test_series_id')
                            ->groupBy('test_series.id')
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('test_series_name','LIKE', '%' . $req->name_filter . '%')->orWhere('name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('test_series_name', 'LIKE', '%' . $req->name_filter . '%')->orWhere('name','LIKE', '%' . $req->name_filter . '%');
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
                    if($output->paid_type == 0) {
                        $payment = 'Free';
                    } else {
                        if($output->test_series_discount_price > 0) {
                            $payment = $output->test_series_discount_price;
                        } else {
                            $payment = $output->test_series_price;
                        }
                    }
                    $more_subjects = explode(' , ', $output->subjects);
                    if(count($more_subjects) > 1){
                        $result_subject = '';
                        foreach ($more_subjects as $key => $value) {
                            if($key > 0){
                                $result_subject .= '<p>'.$value.'</p>';
                            }
                        }
                        $output->subjects = '<a href="javascript:void(0)" class="more_subject" data-title="'.$result_subject.'">'.$more_subjects[0].'<span class="badge badge-primary badge-pill fs-10 ml-5">+'.(count($more_subjects)-1).'</span><div id="tooltip"></div></a>';
                    } else {
                        $output->subjects = $output->subjects;
                    }
                    if($output->test_series_image != '') {
                        $img = '<img src="'.asset('admin/images/test_series/thumbnail').'/'.$output->test_series_image.'" height=40px weight=40px>';
                    } else {
                        $img = '<img src="'.asset('admin/images/no-image.png').'" height=40px weight=40px>';
                    }
                    $transaction = $this->transactionModel->where('test_series_id', $output->id)->where('is_validity', 1)->count();
                    // if($transaction == 0) { 
                        $action = '<a href="'.route('admin.test_series.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.test_series.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                                '<a href="javascript:void(0)" class="test_series_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                                '<a href="javascript:void(0)" class="test_series_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.test_series.test.list', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-book" style="color: #85bc3e"></i></a>';
                    // } else {
                    //     $action = '<a href="'.route('admin.test_series.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                    //         '<a href="'.route('admin.test_series.test.list', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-book" style="color: #85bc3e"></i></a>';
                    // }
                    $data[] = array(
                        "test_series_name"=>$output->test_series_name,
                        "name"=>$output->name,
                        "test_series_image"=>$img,
                        "test_series_description"=>substr(ucwords($output->test_series_description), 0, 30),
                        "subjects"=>$output->subjects,
                        "no_of_test"=>$output->no_of_test,
                        "start_date"=>date('d-m-Y', strtotime($output->start_date)),
                        "validity"=>date('d-m-Y', strtotime($output->validity)),
                        "price"=>$payment,                     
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
        return view('admin.pages.test_series.list');
    }
    /**
     * TestSeriesController add method.
     *
     */
    public function add(Request $req)
    {
        $allSubjects = $this->allSubjectModel->get();
        $categorys = $this->categoryModel->where('is_active', 1)->where('show_status', 1)->get();
        return view('admin.pages.test_series.add', compact('allSubjects', 'categorys'));
    }
    /**
     * TestSeriesController edit method.
     *
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $test_series = $this->model->where('id', $id)->first();
        $categorys = $this->categoryModel->where('is_active', 1)->where('show_status', 1)->get();
        $allSubjects = $this->allSubjectModel->get();
        $test_package_subjects = $this->testSeriesSubjectModel->where('test_series_id', $id)->get();
        $get_subjects = [];
        if($test_package_subjects){
            foreach ($test_package_subjects as $key => $xm) {
                array_push($get_subjects, $xm->all_subject_id);
            }
        }
        if($test_series != null) {
            return view('admin.pages.test_series.edit', compact('test_series', 'categorys', 'allSubjects', 'get_subjects'));
        } else {
            return redirect()->route('admin.test_series.list');
        } 
    }
    /**
     * TestSeriesController save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            $category_name = $req->category_name;
            $subject_name = $req->subject_name;
            $name = $req->name;
            $test_series_description = $req->test_series_description;
            $validity = date('Y-m-d H:i:s', strtotime($req->validity));
            $start_date = date('Y-m-d', strtotime($req->start_date));
            $maximum_test_attempt = $req->maximum_test_attempt;
            $paid_type = $req->paid_type;
            $price = $req->price;
            $discount_price = $req->discount_price;
            $edit_id = $req->edit_id;

            if($edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'category_id' => $category_name,
                        'test_series_name' => $name,
                        'test_series_description' => $test_series_description,
                        'start_date' => $start_date,                                      
                        'validity' => $validity,                                      
                        'is_active' => 1,                                      
                        'paid_type' => $paid_type,                                      
                        'max_test_attempt' => $maximum_test_attempt,
                        'validity_status' => 1
                    ];
                    if($paid_type == 1) {
                        $insert_arr['test_series_price'] = $price;
                        $insert_arr['test_series_discount_price'] = $discount_price;
                    }
                    $filename = '';
                    if($req->file('test_series_image')) {
                        if($req->file('test_series_image')->isValid()){
                            $file = $req->file('test_series_image');
                            if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                // $image_info = getimagesize($file);
                                // if($image_info){
                                //     if($image_info[0] >= 250 && $image_info[1] >= 250){
                                        $filename = time().'.'.$file->getClientOriginalExtension();
                                        $path = 'test_series';
                                        $destination = public_path('admin/images/test_series');
                                        $upload_location = $path.'/'.$filename;
                                        $img = Image::make($file->getRealPath());
                                        $img->fit(500, 300, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })->save($destination.'/'.$filename);
                                        // $img->fit(100, 80, function ($constraint) {
                                        //     $constraint->aspectRatio();
                                        // })->save($destination.'/thumbnail/'.$filename);
                                        $img->save($destination.'/thumbnail/'.$filename);
                                //     }
                                // }
                            }
                        }
                    }
                    if($filename){
                        $insert_arr['test_series_image'] = $filename;
                    }
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $insert_arr_subject = [];
                        if($subject_name){
                            foreach($subject_name as $xmType){
                                $subject = $this->allSubjectModel->where('id', $xmType)->first();
                                $insert_arr_subject = array(
                                    'test_series_id' => $insert->id,
                                    'all_subject_id' => $xmType,
                                    'all_subject_name' => $subject->subject_name,
                                );
                                $insert_subject = $this->testSeriesSubjectModel->create($insert_arr_subject);
                            }  
                        }
                        $requestArr = ['test_series_id'=>$insert->id];
                        TestSeriesValidityCheck::dispatch($requestArr)
                        ->delay(now()->addMinutes(2))
                        ->onQueue('test_series_insert');
                        $response = array('status' => 200, 'message' => 'test series created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no test series created', 'result' => []);
                    }
                } else {
                    $test_package_subjects = $this->testSeriesSubjectModel->where('test_series_id', $edit_id)->get();
                    $get_subjects = [];
                    if($test_package_subjects){
                        foreach ($test_package_subjects as $key => $xm) {
                            array_push($get_subjects, $xm->all_subject_id);
                        }
                    }
                    $test_series = $this->model->where('id', $edit_id)->first();
                    if($test_series != null) {
                        $update_arr = [
                            'category_id' => $category_name,
                            'test_series_name' => $name,
                            'test_series_description' => $test_series_description,
                            'start_date' => $start_date,                                      
                            'validity' => $validity,                                      
                            'paid_type' => $paid_type,                                      
                            'max_test_attempt' => $maximum_test_attempt, 
                            'validity_status' => 1                 
                        ];
                        if($paid_type == 1) {
                            $update_arr['test_series_price'] = $price;
                            $update_arr['test_series_discount_price'] = $discount_price;
                        }
                        $transaction = $this->transactionModel->where('test_series_id', $edit_id)->where('is_validity', 1)->count();
                        // if($transaction > 0) {
                        //     $response = array('status' => 201, 'message' => 'Test Series Attached With Student, You Cannot Update This', 'result' => []);
                        // } else {
                            $filename = '';
                            if($req->file('test_series_image')) {
                                if($req->file('test_series_image')->isValid()){
                                    $file = $req->file('test_series_image');
                                    if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                                $filename = time().'.'.$file->getClientOriginalExtension();
                                                $path = 'test_series';
                                                $destination = public_path('admin/images/test_series');
                                                $upload_location = $path.'/'.$filename;
                                                $img = Image::make($file->getRealPath());
                                                @unlink(public_path('admin/images/test_series/' . $test_series->test_series_image));
                                                @unlink(public_path('admin/images/test_series/thumbnail/' . $test_series->test_series_image));
                                                $img->fit(500, 300, function ($constraint) {
                                                    $constraint->aspectRatio();
                                                })->save($destination.'/'.$filename);
                                               
                                                $img->save($destination.'/thumbnail/'.$filename);
                                       
                                    }
                                }
                                $update_arr['test_series_image'] = $filename;
                            }  
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $insert_arr_type = [];
                                $subject_new = array_diff($subject_name, $get_subjects);
                                $subject_exist_but_not_selected = array_diff($get_subjects, $subject_name);
                                if($subject_new) {
                                    foreach($subject_new as $subject) {
                                        $subject_name = $this->allSubjectModel->where('id', $subject)->first()->subject_name;
                                        $insert_arr_type[] = [
                                            'test_series_id' => $edit_id,
                                            'all_subject_id' => $subject,
                                            'all_subject_name' => $subject_name,
                                        ];
                                    }
                                    $insert_type = $this->testSeriesSubjectModel->insert($insert_arr_type);
                                }
                                if($subject_exist_but_not_selected){
                                    foreach($subject_exist_but_not_selected as $subject_old) {
                                        $test_package_subject_id = $this->testSeriesSubjectModel->where(['test_series_id'=> $edit_id, 'all_subject_id' => $subject_old])->first()->id;
                                        $exist_subject = $this->testModel->where(['test_series_subject_id'=> $test_package_subject_id, 'test_series_id' => $edit_id])->count();
                                        if($exist_subject == 0) {
                                            $this->testSeriesSubjectModel->where(['all_subject_id'=> $subject_old, 'test_series_id' => $edit_id])->delete();
                                        }
                                    }
                                }
                                $response = array('status' => 200, 'message' => 'test series updated successfully', 'result' => $update);
                            } else {
                                $response = array('status' => 201, 'message' => 'no test series updated', 'result' => []);
                            }
                        // }
                    } else {
                        $response = array('status' => 201, 'message' => 'no test series found', 'result' => []);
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
     * TestSeriesController view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $test_series = $this->model->select(DB::raw("test_series.*, categorys.name, GROUP_CONCAT(DISTINCT(test_series_subjects.all_subject_name) SEPARATOR ', ') as subjects"))
                                   ->leftJoin('categorys','test_series.category_id','=','categorys.id')
                                   ->leftJoin('test_series_subjects','test_series.id','=','test_series_subjects.test_series_id')
                                   ->groupBy('test_series.id')
                                   ->where('test_series.id', $id)
                                   ->first();
        if($test_series != null) {
            $transaction = $this->transactionModel->where('test_series_id', $id)->where('is_validity', 1)->count();
            return view('admin.pages.test_series.view', compact('test_series', 'transaction'));
        } else {
            return redirect()->route('admin.test_series.list');
        } 
    }
    /**
     * TestSeriesController status method.
     *
     */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $test_series = $this->model->where('id', $id)->first();
        if($test_series != null) {
            $transaction = $this->transactionModel->where('test_series_id', $id)->where('is_validity', 1)->count();
            // if($transaction > 0) {
            //     $res = array('status' => 201, 'message' => 'Test Series Attached With Student, You Cannot Change The Status', 'result' => []);
            // } else {
                if($test_series->is_active == 0) {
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
                    $res = array('status' => 200, 'message' => 'Test Series Status Change Successfully', 'result' => $update);
                } else {
                    $res = array('status' => 201, 'message' => 'Test Series Status Not Change Successfully', 'result' => []);
                }
            // }
        } else {
            return redirect()->route('admin.test_series.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * TestSeriesController delete method.
     *
     */
    public function delete(Request $req)
    {
        $id = base64_decode($req->id);
        if($id) {
            $test_series = $this->model->where('id', $id)->first();
            if($test_series == null) {
                $res = array('status' => 201, 'message' => 'test series not found', 'result' => []);
            } else {
                $transaction = $this->transactionModel->where('test_series_id', $id)->where('is_validity', 1)->count();
                // if($transaction > 0) {
                //     $res = array('status' => 201, 'message' => 'Test Series Attached With Student, You Cannot Delete This', 'result' => []);
                // } else {
                    $delete = $this->model->where('id', $id)->delete();
                    if($delete) {
                        $this->testModel->where('test_series_id', $id)->delete();
                        $this->questionModel->where('test_series_id', $id)->delete();
                        $this->answerModel->where('test_series_id', $id)->delete();
                        $res = array('status' => 200, 'message' => 'Test Series Delete Successfully', 'result' => []);
                    } else {
                        $res = array('status' => 201, 'message' => 'Test Series Delete Not Successfully', 'result' => []);
                    }
                // }
            }
        }else{
            return redirect()->route('admin.test_series.list');
        }
        return response()->json($res);
        die;
    }
}

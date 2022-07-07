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
     */
    protected $model;
    protected $categoryModel;
    protected $allSubjectModel;
    protected $testSeriesSubjectModel;
    /**
     * TestSeriesController constructor.
     *
     * @param model $model
     * @param categoryModel $categoryModel
     * @param allSubjectModel $allSubjectModel
     * @param testSeriesSubjectModel $testSeriesSubjectModel
     */
    public function __construct()
    {
        $this->model = new TestSeries;
        $this->categoryModel = new Category;
        $this->allSubjectModel = new AllSubject;
        $this->testSeriesSubjectModel = new TestSeriesSubject;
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
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->leftJoin('categorys','test_series.category_id','=','categorys.id')
                                                ->leftJoin('test_series_subjects','test_series.id','=','test_series_subjects.test_series_id');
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
                            if($key>0){
                                $more_subjects .= '<p>'.$value.'</p>';
                            }
                        }
                        $output->subjects = '<a href="javascript:void(0)" class="more_subject" data-title="'.$more_subjects.'">'.$more_subjects[0].'<span class="badge badge-primary badge-pill fs-10 ml-5">+'.(count($more_subjects)-1).'</span><div id="tooltip"></div></a>';
                    } else {
                        $output->subjects = $output->subjects;
                    }
                    $data[] = array(
                        "test_series_name"=>$output->test_series_name,
                        "name"=>$output->name,
                        "test_series_image"=>'<img src="'.asset('admin/images/test_series/thumbnail').'/'.$output->test_series_image.'" height=40px weight=40px>',
                        "test_series_description"=>substr(ucwords($output->test_series_description), 0, 30),
                        "no_of_test"=>$output->no_of_test,
                        "subjects"=>$output->subjects,
                        "validity"=>date('d-m-Y', strtotime($output->validity)),
                        "price"=>$payment,                     
                        "action"=>'<a href="'.route('admin.test_series.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                        '<a href="'.route('admin.test_series.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                        '<a href="javascript:void(0)" class="test_series_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                        '<a href="javascript:void(0)" class="test_series_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>'.
                        '<a href="'.route('admin.test_series.test.list', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-book" style="color: #85bc3e"></i></a>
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
        return view('admin.pages.test_series.list');
    }
    /**
     * TestSeriesController add method.
     *
     */
    public function add(Request $req)
    {
        $allSubjects = $this->allSubjectModel->get();
        $categorys = $this->categoryModel->get();
        return view('admin.pages.test_series.add', compact('allSubjects', 'categorys'));
    }
    /**
     * TestSeriesController edit method.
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
            return view('admin.pages.test_series.edit', compact('class', 'batch', 'subject', 'chapter', 'select_batch'));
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
                        'validity' => $validity,                                      
                        'is_active' => 0,                                      
                        'paid_type' => $paid_type,                                      
                        'max_test_attempt' => $maximum_test_attempt,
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
                                        $img->fit(100, 80, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })->save($destination.'/thumbnail/'.$filename);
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
                                $insert_arr_subject[] = [
                                    'test_series_id' => $insert->id,
                                    'all_subject_id' => $xmType,
                                    'all_subject_name' => $subject->subject_name,
                                ];
                            }
                            $insert_subject = $this->testSeriesSubjectModel->create($insert_arr_subject);
                        }
                        $response = array('status' => 200, 'message' => 'test series created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no test series created', 'result' => []);
                    }
                } else {
                    // $class = $this->model->where('id', $edit_id)->first();
                    // if($class != null) {
                    //     $update_arr = [
                    //         'batch_id' => $batch_id,
                    //         'subject_id' => $subject_id,
                    //         'chapter_id' => $chapter_id,
                    //         'class_name' => $name,                                      
                    //         'class_date_time' => $dateTime,                                      
                    //         'class_link' => $joinLink,                                      
                    //         'is_active' => $status,                   
                    //     ];
                    //     $student = $this->studentModel->where('batch_id', $batch_id)->count();
                    //     if($student > 0) {
                    //         $response = array('status' => 201, 'message' => 'Class Attached With Student, You Cannot Update This', 'result' => []);
                    //     } else {
                    //         $update = $this->model->where('id', $edit_id)->update($update_arr);
                    //         if($update) {
                    //             $response = array('status' => 200, 'message' => 'class updated successfully', 'result' => $update);
                    //         } else {
                    //             $response = array('status' => 201, 'message' => 'no class updated', 'result' => []);
                    //         }
                    //     }
                    // } else {
                    //     $response = array('status' => 201, 'message' => 'no class found', 'result' => []);
                    // }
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
        $test_series = $this->model->where('id', $id)->first();
        if($test_series != null) {
            return view('admin.pages.test_series.view', compact('test_series'));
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
        $class = $this->model->where('id', $id)->first();
        if($class != null) {
            $student = $this->studentModel->where('batch_id', $class->batch_id)->count();
            if($student > 0) {
                $res = array('status' => 201, 'message' => 'Class Attached With Student, You Cannot Change The Status', 'result' => []);
            } else {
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
                        $this->batchModel->where('id', $batch_id)->update(['is_active'=>0]);
                    }
                    $res = array('status' => 200, 'message' => 'Class Status Change Successfully', 'result' => $update);
                } else {
                    $res = array('status' => 201, 'message' => 'Class Status Not Change Successfully', 'result' => []);
                }
            }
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
            $class = $this->model->where('id', $id)->first();
            if($class == null) {
                $res = array('status' => 201, 'message' => 'class not found', 'result' => []);
            } else {
                $student = $this->studentModel->where('batch_id', $class->batch_id)->count();
                if($student > 0) {
                    $res = array('status' => 201, 'message' => 'Class Attached With Student, You Cannot Delete This', 'result' => []);
                } else {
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
                }
            }
        }else{
            return redirect()->route('admin.test_series.list');
        }
        return response()->json($res);
        die;
    }
}

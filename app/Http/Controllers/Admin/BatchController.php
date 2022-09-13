<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmployeeManagerCreate;
use Carbon\Carbon;
use App\Models\Batch;
use App\Models\Category;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Classs;
use App\Models\Transaction;
use App\Models\SitePaymentType;
use App\Models\BatchPaymentType;
use App\Jobs\BatchValidityCheck;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class BatchController.
 */
class BatchController extends Controller
{
    /**
     * @var model
     * @var categoryModel
     * @var studentModel
     * @var classModel
     * @var chapterModel
     * @var sitePaymentTypeModel
     * @var batchPaymentTypeModel
     * @var transactionModel
     */
    protected $model;
    protected $categoryModel;
    protected $studentModel;
    protected $subjectModel;
    protected $classModel;
    protected $chapterModel;
    protected $sitePaymentTypeModel;
    protected $batchPaymentTypeModel;
    protected $transactionModel;
    /**
     * BatchController constructor.
     *
     * @param model $model
     * @param categoryModel $categoryModel
     * @param studentModel $studentModel
     * @param classModel $classModel
     * @param subjectModel $subjectModel
     * @param chapterModel $chapterModel
     * @param sitePaymentTypeModel $sitePaymentTypeModel
     * @param batchPaymentTypeModel $batchPaymentTypeModel
     * @param transactionModel $transactionModel
     */
    public function __construct()
    {
        $this->model = new Batch;
        $this->studentModel = new Student;
        $this->categoryModel = new Category;
        $this->classModel = new Classs;
        $this->subjectModel = new Subject;
        $this->chapterModel = new Chapter;
        $this->sitePaymentTypeModel = new SitePaymentType;
        $this->batchPaymentTypeModel = new BatchPaymentType;
        $this->transactionModel = new Transaction;
    }
    /**
     * BatchController list method.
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
                                      ->leftJoin('categorys', 'categorys.id', '=', 'batchs.cat_id')
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->leftJoin('categorys', 'categorys.id', '=', 'batchs.cat_id');
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("batchs.*"))
                            ->leftJoin('categorys', 'categorys.id', '=', 'batchs.cat_id')
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('batch_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('batch_name', 'LIKE', '%' . $req->name_filter . '%');
            }
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    $delete_class = 'batch_delete';
                    $publish_class = 'batch_publish';
                    $status_class = 'batch_status';
                    $scolor_code = '#85bc3e';
                    $pcolor_code = '#85bc3e';
                    if($output->is_active == 1) {
                        $status = 'Active';
                        $status_icon = 'fa fa-toggle-on';
                    } else {
                        $status = 'Inactive';
                        $status_icon = 'fa fa-toggle-off';
                        $publish_class = '';
                        $pcolor_code = '#313631';
                    }
                    if($output->is_publish == 1) {
                        $publish = 'Publish';
                        $publish_icon = 'fa fa-toggle-on';
                        $status_class = '';
                        $delete_class = '';
                        $scolor_code = '#313631';
                    } else {
                        $publish = 'Not Publish';
                        $publish_icon = 'fa fa-toggle-off';
                    }
                    $transaction = $this->transactionModel->where('batch_id', $output->id)->where('is_validity', 1)->count();
                    if($transaction == 0) { 
                        $action = '<a href="'.route('admin.batch.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.batch.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                                '<a href="javascript:void(0)" class="'.$status_class.'" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="'.$status_icon.'" style="color: '.$scolor_code.'"></i></a>'.
                                // '<a href="javascript:void(0)" class="'.$publish_class.'" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="'.$publish_icon.'" style="color: '.$pcolor_code.'"></i></a>'.
                                '<a href="javascript:void(0)" class="'.$delete_class.'" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>';
                    } else {
                        $action = '<a href="'.route('admin.batch.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>';
                    }
                    $data[] = array(
                        "batch_name"=>$output->batch_name,
                        "is_active"=>$status,                       
                        // "is_publish"=>$publish,                       
                        "action"=>'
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
        return view('admin.pages.batch.list');
    }
    /**
     * BatchController batch add method.
     *
     */
    public function add(Request $req)
    {
        $category = $this->categoryModel->where('is_active', 1)->where('show_status', 1)->get();
        return view('admin.pages.batch.add', compact('category'));
    }
    /**
     * BatchController batch edit method.
     *
     */
    public function edit(string $id)
    {
        $id = base64_decode($id);
        $batch = $this->model->where('id', $id)->first();
        $category = $this->categoryModel->where('is_active', 1)->where('show_status', 1)->get();
        $live = $this->sitePaymentTypeModel->where('slug', 'live')->first();
        $video = $this->sitePaymentTypeModel->where('slug', 'video')->first();
        $live_video = $this->sitePaymentTypeModel->where('slug', 'live_video')->first();
        $batch_payment_live = $this->batchPaymentTypeModel->where('batch_id', $id)->where('site_payment_type_id', $live->id)->first();
        $batch_payment_video = $this->batchPaymentTypeModel->where('batch_id', $id)->where('site_payment_type_id', $video->id)->first();
        $batch_payment_live_video = $this->batchPaymentTypeModel->where('batch_id', $id)->where('site_payment_type_id', $live_video->id)->first();
        if($batch != null) {
            return view('admin.pages.batch.edit', compact('category', 'batch', 'batch_payment_live', 'batch_payment_video', 'batch_payment_live_video'));
        } else {
            return redirect()->route('admin.batch.list');
        } 
    }
    /**
     * BatchController batch save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            $category = $req->category;
            $batch_name = $req->batch_name;
            $batch_description = $req->batch_description;
            $start_date = $req->start_date;
            $end_date = $req->end_date;
            $paid_type = $req->paid_type;
            $price = $req->price;
            $discount_price = $req->discount_price;
            $edit_id = $req->edit_id;
            $live = $this->sitePaymentTypeModel->where('slug', 'live')->first();
            $video = $this->sitePaymentTypeModel->where('slug', 'video')->first();
            $live_video = $this->sitePaymentTypeModel->where('slug', 'live_video')->first();
            if($edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'cat_id' => $category,
                        'batch_name' => $batch_name,                    
                        'batch_desc' => $batch_description,                    
                        'start_date' => date('Y-m-d', strtotime($start_date)),                    
                        'end_date' => date('Y-m-d', strtotime($end_date)),  
                        'paid_type' => $paid_type,                    
                        'is_active' => 0,                    
                    ];
                    if($paid_type == 1) {
                        $insert_arr['batch_price'] = $price;
                        $insert_arr['batch_discount_price'] = $discount_price;
                    }
                    $filename = '';
                    if($req->file('batch_image')) {
                        if($req->file('batch_image')->isValid()){
                            $file = $req->file('batch_image');
                            if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                // $image_info = getimagesize($file);
                                // if($image_info){
                                //     if($image_info[0] >= 250 && $image_info[1] >= 250){
                                        $filename = time().'.'.$file->getClientOriginalExtension();
                                        $path = 'batch';
                                        $destination = public_path('admin/images/batch');
                                        $upload_location = $path.'/'.$filename;
                                        $img = Image::make($file->getRealPath());
                                        $img->fit(250, 250, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })->save($destination.'/'.$filename);
                                //     }
                                // }
                            }
                        }
                    }
                    if($filename){
                        $insert_arr['batch_image'] = $filename;
                    }
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $insert_live_arr = [];
                        $insert_video_arr = [];
                        $insert_live_video_arr = [];
                        if($paid_type == 1) {
                            if($live != null) {
                                $insert_live_arr['batch_id'] = $insert->id;
                                $insert_live_arr['site_payment_type_id'] = $live->id;
                                $insert_live_arr['monthly'] = $req->live_class_monthly;
                                $insert_live_arr['monthly_promotional_text'] = $req->live_class_monthly_promotion;
                                $insert_live_arr['half_yearly'] = $req->live_class_half_yearly;
                                $insert_live_arr['half_yearly_promotional_text'] = $req->live_class_half_yearly_promotion;
                                $insert_live_arr['yearly'] = $req->live_class_yearly;
                                $insert_live_arr['yearly_promotional_text'] = $req->live_class_yearly_promotion;
                                $this->batchPaymentTypeModel->create($insert_live_arr);
                            }
                            if($video != null) {
                                $insert_video_arr['batch_id'] = $insert->id;
                                $insert_video_arr['site_payment_type_id'] = $video->id;
                                $insert_video_arr['monthly'] = $req->video_monthly;
                                $insert_video_arr['monthly_promotional_text'] = $req->video_monthly_promotion;
                                $insert_video_arr['half_yearly'] = $req->video_half_yearly;
                                $insert_video_arr['half_yearly_promotional_text'] = $req->video_half_yearly_promotion;
                                $insert_video_arr['yearly'] = $req->video_yearly;
                                $insert_video_arr['yearly_promotional_text'] = $req->video_yearly_promotion;
                                $this->batchPaymentTypeModel->create($insert_video_arr);
                            }
                            if($live_video != null) {
                                $insert_live_video_arr['batch_id'] = $insert->id;
                                $insert_live_video_arr['site_payment_type_id'] = $live_video->id;
                                $insert_live_video_arr['monthly'] = $req->live_class_video_monthly;
                                $insert_live_video_arr['monthly_promotional_text'] = $req->live_class_video_monthly_promotion;
                                $insert_live_video_arr['half_yearly'] = $req->live_class_video_half_yearly;
                                $insert_live_video_arr['half_yearly_promotional_text'] = $req->live_class_video_half_yearly_promotion;
                                $insert_live_video_arr['yearly'] = $req->live_class_video_yearly_hidden;
                                $insert_live_video_arr['yearly_promotional_text'] = $req->live_class_video_yearly_promotion;
                                $this->batchPaymentTypeModel->create($insert_live_video_arr);
                            } 
                        } 
                        $requestArr = ['batch_id'=>$insert->id];
                        BatchValidityCheck::dispatch($requestArr)
                        ->delay(now()->addMinutes(2))
                        ->onQueue('batch_insert');
                        $response = [
                                        'status' => 200, 
                                        'message' => 'batch created successfully', 
                                        'result' => $insert
                                    ];
                    } else {
                        $response = array('status' => 201, 'message' => 'no batch created', 'result' => []);
                    }
                } else {
                    $batch = $this->model->where('id', $edit_id)->first();
                    if($batch != null) {
                        $update_arr = [
                            'cat_id' => $category,
                            'batch_name' => $batch_name,                    
                            'batch_desc' => $batch_description,                    
                            'start_date' => date('Y-m-d', strtotime($start_date)),
                            'end_date' => date('Y-m-d', strtotime($end_date)),  
                            'paid_type' => $paid_type,                    
                        ];
                        if($paid_type == 1) {
                            $update_arr['batch_price'] = $price;
                            $update_arr['batch_discount_price'] = $discount_price;
                        } else {
                            $update_arr['batch_price'] = 0;
                            $update_arr['batch_discount_price'] = 0;
                        }
                        $filename = '';
                        if($req->file('batch_image')) {
                            if($req->file('batch_image')->isValid()){
                                $file = $req->file('batch_image');
                                if($file->getClientOriginalExtension() == 'jpeg' || $file->getClientOriginalExtension() == 'jpg' || $file->getClientOriginalExtension() == 'png'){
                                    // $image_info = getimagesize($file);
                                    // if($image_info){
                                    //     if($image_info[0] >= 250 && $image_info[1] >= 250){
                                            if(File::exists(public_path('admin/images/batch/'.$batch->batch_image))) {
                                                //unlik uploaded file
                                                @unlink(public_path('admin/images/batch/'.$batch->batch_image));
                                            }
                                            $filename = time().'.'.$file->getClientOriginalExtension();
                                            $path = 'batch';
                                            $destination = public_path('admin/images/batch');
                                            $upload_location = $path.'/'.$filename;
                                            $img = Image::make($file->getRealPath());
                                            $img->fit(250, 250, function ($constraint) {
                                                $constraint->aspectRatio();
                                            })->save($destination.'/'.$filename);
                                    //     }
                                    // }
                                }
                            }
                        }
                        if($filename){
                            $update_arr['batch_image'] = $filename;
                        }
                        $transaction = $this->transactionModel->where('batch_id', $edit_id)->where('is_validity', 1)->count();
                        if($transaction > 0) {
                            $response = [
                                            'status' => 201, 
                                            'message' => 'Batch Attached With Student, You Cannot Update This', 
                                            'result' => []
                                        ];
                        } else {
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $update_live_arr = [];
                                $update_video_arr = [];
                                $update_live_video_arr = [];
                                if($paid_type == 1) {
                                    if($live != null) {
                                        $update_live_arr['batch_id'] = $edit_id;
                                        $update_live_arr['site_payment_type_id'] = $live->id;
                                        $update_live_arr['monthly'] = $req->live_class_monthly;
                                        $update_live_arr['monthly_promotional_text'] = $req->live_class_monthly_promotion;
                                        $update_live_arr['half_yearly'] = $req->live_class_half_yearly;
                                        $update_live_arr['half_yearly_promotional_text'] = $req->live_class_half_yearly_promotion;
                                        $update_live_arr['yearly'] = $req->live_class_yearly;
                                        $update_live_arr['yearly_promotional_text'] = $req->live_class_yearly_promotion;
                                        $live_check =  $this->batchPaymentTypeModel->where('batch_id', $edit_id)->where('site_payment_type_id', $live->id)->count();
                                        if($live_check > 0) {
                                            $this->batchPaymentTypeModel->where('batch_id', $edit_id)->where('site_payment_type_id', $live->id)->update($update_live_arr);
                                        } else {
                                            $this->batchPaymentTypeModel->create($update_live_arr);
                                        } 
                                    }
                                    if($video != null) {
                                        $update_video_arr['batch_id'] = $edit_id;
                                        $update_video_arr['site_payment_type_id'] = $video->id;
                                        $update_video_arr['monthly'] = $req->video_monthly;
                                        $update_video_arr['monthly_promotional_text'] = $req->video_monthly_promotion;
                                        $update_video_arr['half_yearly'] = $req->video_half_yearly;
                                        $update_video_arr['half_yearly_promotional_text'] = $req->video_half_yearly_promotion;
                                        $update_video_arr['yearly'] = $req->video_yearly;
                                        $update_video_arr['yearly_promotional_text'] = $req->video_yearly_promotion;
                                        $video_check =  $this->batchPaymentTypeModel->where('batch_id', $edit_id)->where('site_payment_type_id', $video->id)->count();
                                        if($video_check > 0) {
                                            $this->batchPaymentTypeModel->where('batch_id', $edit_id)->where('site_payment_type_id', $video->id)->update($update_video_arr);
                                        } else {
                                            $this->batchPaymentTypeModel->create($update_video_arr);
                                        }
                                        
                                    }
                                    if($live_video != null) {
                                        $update_live_video_arr['batch_id'] = $edit_id;
                                        $update_live_video_arr['site_payment_type_id'] = $live_video->id;
                                        $update_live_video_arr['monthly'] = $req->live_class_video_monthly;
                                        $update_live_video_arr['monthly_promotional_text'] = $req->live_class_video_monthly_promotion;
                                        $update_live_video_arr['half_yearly'] = $req->live_class_video_half_yearly;
                                        $update_live_video_arr['half_yearly_promotional_text'] = $req->live_class_video_half_yearly_promotion;
                                        $update_live_video_arr['yearly'] = $req->live_class_video_yearly_hidden;
                                        $update_live_video_arr['yearly_promotional_text'] = $req->live_class_video_yearly_promotion;
                                        $live_video_check =  $this->batchPaymentTypeModel->where('batch_id', $edit_id)->where('site_payment_type_id', $live_video->id)->count();
                                        if($live_video_check > 0) {
                                            $this->batchPaymentTypeModel->where('batch_id', $edit_id)->where('site_payment_type_id', $live_video->id)->update($update_live_video_arr);
                                        } else {
                                            $this->batchPaymentTypeModel->create($update_live_video_arr);
                                        }
                                    }
                                }
                                $response = [
                                                'status' => 200, 
                                                'message' => 'batch updated successfully', 
                                                'result' => $update
                                            ];
                            } else {
                                $response = [
                                                'status' => 201, 
                                                'message' => 'no batch updated', 
                                                'result' => []
                                            ];
                            }
                        }
                    } else {
                        $response = [
                                        'status' => 201, 
                                        'message' => 'no batch found', 
                                        'result' => []
                                    ];
                    }
                }  
            } else {
                $response = [
                                'status' => 201, 
                                'message' => 'value not found', 
                                'result' => []
                            ];
            }  
        } else {
            $response = ['
                            status' => 201, 
                            'message' => 'something is wrong', 
                            'result' => []
                        ];
        }
        return response()->json($response);
        die;
    }
    /**
     * BatchController batch view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $batch = $this->model->select(DB::raw("batchs.*, categorys.name"))->leftJoin('categorys', 'categorys.id', '=', 'batchs.cat_id')->where('batchs.id', $id)->first();
        $live = $this->sitePaymentTypeModel->where('slug', 'live')->first();
        $video = $this->sitePaymentTypeModel->where('slug', 'video')->first();
        $live_video = $this->sitePaymentTypeModel->where('slug', 'live_video')->first();
        $batch_payment_live = $this->batchPaymentTypeModel->where('batch_id', $id)->where('site_payment_type_id', $live->id)->first();
        $batch_payment_video = $this->batchPaymentTypeModel->where('batch_id', $id)->where('site_payment_type_id', $video->id)->first();
        $batch_payment_live_video = $this->batchPaymentTypeModel->where('batch_id', $id)->where('site_payment_type_id', $live_video->id)->first();
        if($batch != null) {
            $transaction = $this->transactionModel->where('batch_id', $id)->where('is_validity', 1)->count();
            return view('admin.pages.batch.view', compact('batch', 'batch_payment_live', 'batch_payment_video', 'batch_payment_live_video', 'transaction'));
        } else {
            return redirect()->route('admin.batch.list');
        } 
    }
    /**
     * BatchController batch status method.
     *
     */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $batch = $this->model->where('id', $id)->first();
        if($batch != null) {
            $transaction = $this->transactionModel->where('batch_id', $id)->where('is_validity', 1)->count();
            if($transaction > 0) {
                $res = array('status' => 201, 'message' => 'Batch Attached With Student, You Cannot Update This', 'result' => []);
                return response()->json($res);
                die;
            }
            if($batch->is_active == 0) {
                $class = $this->classModel->where('batch_id', $id)->count();
                if($class == 0) {
                    $res = array('status' => 201, 'message' => 'Please Add Atleast One Subject And Class To Change The Batch Status', 'result' => []);
                    return response()->json($res);
                    die;
                }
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
                $res = [
                           'status' => 200, 
                           'message' => 'Batch Status Change Successfully', 
                           'result' => $update
                       ];
            } else {
                $res = [
                           'status' => 201, 
                           'message' => 'Batch Status Not Change Successfully', 
                           'result' => []
                       ];
            }
        } else {
            return redirect()->route('admin.batch.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * BatchController batch publish method.
     *
     */
    public function publish(Request $req)
    {
        $id = base64_decode($req->id);
        $batch = $this->model->where('id', $id)->first();
        if($batch != null) {
            $transaction = $this->transactionModel->where('batch_id', $id)->where('is_validity', 1)->count();
            if($transaction > 0) {
                $res = array('status' => 201, 'message' => 'Batch Attached With Student, You Cannot Update This', 'result' => []);
                return response()->json($res);
                die;
            }
            if($batch->is_publish == 0) {
                $class = $this->classModel->where('batch_id', $id)->count();
                if($class == 0) {
                    $res = array('status' => 201, 'message' => 'Please Add Atleast One Subject And Class To Change The Batch Status', 'result' => []);
                    return response()->json($res);
                    die;
                }
                $update_arr = [
                                  'is_publish' => 1,                    
                              ];
            } else {
                $update_arr = [
                                  'is_publish' => 0,                    
                              ];
            }
            if($batch->is_active == 1) {
                $update = $this->model->where('id', $id)->update($update_arr);
                if($update) {
                    $res = [
                               'status' => 200, 
                               'message' => 'Batch Status Change Successfully', 
                               'result' => $update
                           ];
                } else {
                    $res = [
                               'status' => 201, 
                               'message' => 'Batch Status Not Change Successfully', 
                               'result' => []
                           ];
                }
            } else {
                $res = [
                           'status' => 201, 
                           'message' => 'You Active This Batch First For Publish', 
                           'result' => []
                       ];
            }
        } else {
            return redirect()->route('admin.batch.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * BatchController batch delete method.
     *
     */
    public function delete(Request $req)
    {
        $bid = base64_decode($req->id);
        if($bid) {
            $batch = $this->model->where('id', $bid)->count();
            if($batch == 0) {
                $res = array('status' => 201, 'message' => 'batch not found', 'result' => []);
            } else {
                $transaction = $this->transactionModel->where('batch_id', $bid)->where('is_validity', 1)->count();
                if($transaction > 0) {
                    $res = array('status' => 201, 'message' => 'Batch Attached With Student, You Cannot Delete This', 'result' => []);
                } else {
                    $delete = $this->model->where('id', $bid)->delete();
                    if($delete) {
                        $subject = $this->subjectModel->where('batch_id', $bid)->get();
                        if(count($subject) > 0) {
                            $this->subjectModel->where('batch_id', $bid)->delete();
                        }
                        foreach ($subject as $key => $value) {
                            $chapter = $this->chapterModel->where('subject_id', $value->id)->count();
                            if($chapter > 0) {
                                $this->chapterModel->where('subject_id', $value->id)->delete();
                            }
                        }
                        $class = $this->classModel->where('batch_id', $bid)->count();
                        if($class > 0) {
                            $this->classModel->where('batch_id', $bid)->delete();
                        }
                        $res = array('status' => 200, 'message' => 'Batch Delete Successfully', 'result' => []);
                    } else {
                        $res = array('status' => 201, 'message' => 'Batch Delete Not Successfully', 'result' => []);
                    }
                }
            }
        }else{
            return redirect()->route('admin.batch.list');
        }
        return response()->json($res);
        die;
    }
}

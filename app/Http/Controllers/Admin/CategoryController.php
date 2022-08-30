<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Batch;
use App\Models\Category;
use App\Models\Student;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class CategoryController.
 */
class CategoryController extends Controller
{
    /**
     * @var model
     * @var batchModel
     * @var studentModel
     */
    protected $model;
    protected $batchModel;
    protected $studentModel;
    /**
     * CategoryController constructor.
     *
     * @param model $model
     * @param batchModel $batchModel
     * @param studentModel $studentModel
     */
    public function __construct()
    {
        $this->model = new Category; 
        $this->batchModel = new Batch;       
        $this->studentModel = new Student;       
    }
    /**
     * CategoryController list method.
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
                                      ->where('show_status', 1)
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->where('show_status', 1);
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("categorys.*"))
                            ->where('show_status', 1)
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('name', 'LIKE', '%' . $req->name_filter . '%');
            }
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            // dd($outputs);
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
                        "name"=>$output->name,
                        "is_active"=>$status,                       
                        "action"=>'<a href="'.route('admin.category.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                            '<a href="'.route('admin.category.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                            '<a href="javascript:void(0)" class="category_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                            '<a href="javascript:void(0)" class="category_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>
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
            // dd($response);
            echo json_encode($response);die;
        }
        return view('admin.pages.category.list');
    }
    /**
     * CategoryController category  add method.
     *
     */
    public function add(Request $req)
    {
        return view('admin.pages.category.add');
    }
    /**
     * CategoryController category  edit method.
     *
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $category = $this->model->where('id', $id)->where('show_status', 1)->first();
        if($category != null) {
            return view('admin.pages.category.edit', compact('category'));
        } else {
            return redirect()->route('admin.category.list');
        }

    }
    /**
     * CategoryController category save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {
        if ($req->post()) {
            $name = $req->name;
            $status = $req->status;
            $edit_id = $req->edit_id;

            if($name != '' && $status != '' && $edit_id != '') {
                if($edit_id == 0) {
                    $insert_arr = [
                        'name' => $name,
                        'is_active' => $status,                    
                        'show_status' => 1,                    
                    ];
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {
                        $response = array('status' => 200, 'message' => 'category created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no category created', 'result' => []);
                    }
                } else {
                    $category = $this->model->where('id', $edit_id)->count();
                    if($category > 0) {
                        $update_arr = [
                            'name' => $name,
                            'is_active' => $status,                    
                            'show_status' => 1,                    
                        ];
                        $student = $this->studentModel->where('category_id', $edit_id)->count();
                        if($student > 0) {
                            $response = array('status' => 201, 'message' => 'Category Attached With Student, You Cannot Update This', 'result' => []);
                        } else {
                            $update = $this->model->where('id', $edit_id)->update($update_arr);
                            if($update) {
                                $response = array('status' => 200, 'message' => 'category updated successfully', 'result' => $update);
                            } else {
                                $response = array('status' => 201, 'message' => 'no category updated', 'result' => []);
                            }
                        }
                    } else {
                        $response = array('status' => 201, 'message' => 'no category found', 'result' => []);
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
     * CategoryController batch view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $category = $this->model->where('categorys.id', $id)->where('show_status', 1)->first();
        if($category != null) {
            return view('admin.pages.category.view', compact('category'));
        } else {
            return redirect()->route('admin.category.list');
        } 
    }
    /**
     * CategoryController category status method.
     *
     */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $category = $this->model->where('id', $id)->first();
        if($category != null) {
            $student = $this->studentModel->where('category_id', $id)->count();
            if($student > 0) {
                $res = array('status' => 201, 'message' => 'Category Attached With Student, You Cannot Change The Status', 'result' => []);
            } else {
                if($category->is_active == 0) {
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
                    $res = array('status' => 200, 'message' => 'Category Status Change Successfully', 'result' => $update);
                } else {
                    $res = array('status' => 201, 'message' => 'Category Status Not Change Successfully', 'result' => []);
                }
            }
        } else {
            return redirect()->route('admin.category.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * CategoryController category delete method.
     *
     */
    public function delete(Request $req)
    {
        $cid = base64_decode($req->id);
        if($cid) {
            $category = $this->model->where('id', $cid)->where('show_status', 1)->count();
            if($category == 0) {
                $res = array('status' => 201, 'message' => 'category not found', 'result' => []);
            } else {
                $student = $this->studentModel->where('category_id', $cid)->count();
                if($student > 0) {
                    $res = array('status' => 201, 'message' => 'Category Attached With Student, You Cannot Delete This', 'result' => []);
                } else {
                    $delete = $this->model->where('id', $cid)->where('show_status', 1)->delete();
                    $batchdelete = $this->batchModel->where('cat_id', $cid)->delete();
                    if($delete) {
                        $res = array('status' => 200, 'message' => 'Category Delete Successfully', 'result' => []);
                    } else {
                        $res = array('status' => 201, 'message' => 'Category Delete Not Successfully', 'result' => []);
                    }
                }
            }
        }else{
            return redirect()->route('admin.category.list');
        }
        return response()->json($res);
        die;
    }
}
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
        if($req->post()){
            $draw = $req->draw;
            $row = $req->start;
            $rowperpage = $req->length; // Rows display per page

            $columnIndex = $req->order[0]['column']; // Column index
            $columnName = $req->columns[$columnIndex]['data'] ? $req->columns[$columnIndex]['data'] : 'id'; // Column name
            // dd($columnName);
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

            if($req->name_filter){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('full_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('full_name', 'LIKE', '%' . $req->name_filter . '%');
            }

            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            // dd($outputs);
            $data = array();
            if($outputs){
                foreach($outputs as $output){
                    if($output->isactive = 1) {
                        $status = 'Active';
                    } else {
                        $status = 'Inactive';
                    }
                    $data[] = array(
                        "full_name"=>$output->full_name,
                        "email"=>$output->email,
                        "batch_name"=>$output->educational_board,
                        "college_name"=>$output->college_name,
                        "is_active"=>$status,                       
                        "action"=>'<a href="'.route('admin.batch.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.'<a href="'.route('admin.batch.veiw', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.'<a href="'.route('admin.batch.status', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                                 '<a href="javascript:void(0)" class="batch_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>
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
        return view('admin.pages.student.list');
    }

    /**
     * BatchController blog add method.
     *
     */

    public function add(Request $req)
    {
        $category = $this->categoryModel->where('is_active', 1)->get();
        $batch = $this->batchModel->where('is_active', 1)->get();
        $classType = $this->classTypeModel::get();

        return view('admin.pages.student.add', compact(['category','batch','classType']));
    }
}

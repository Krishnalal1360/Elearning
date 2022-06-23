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

     */
    protected $model;
    protected $categoryModel;
    
    /**
     * BatchController constructor.
     *
     * @param model $model
     
     */
    public function __construct()
    {
        $this->model = new Batch;
        $this->categoryModel = new Category;
       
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
            // dd($columnName);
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

            if($req->name_filter){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('batch_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('batch_name', 'LIKE', '%' . $req->name_filter . '%');
            }

            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            // dd($outputs);
            $data = array();
            if($outputs){
                foreach($outputs as $output){
                    if($output->is_active = 1) {
                        $status = 'Active';
                    } else {
                        $status = 'Inactive';
                    }
                    $data[] = array(
                        "batch_name"=>$output->title,
                        "is_active"=>$status,                       
                        "action"=>'<a href="'.route('admin.batch.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.'<a href="'.route('admin.batch.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.'<a href="'.route('admin.batch.status', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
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
        return view('admin.pages.batch.list');
    }

    /**
     * BatchController blog add method.
     *
     */

    public function add(Request $req)
    {
        $category = $this->categoryModel->where('is_active', 1)->get();
        return view('admin.pages.batch.add', compact('category'));
    }

    public function blogSave(Request $req)
    {
       // dd($req);
        if ($req->post()) {
            $title = $req->title;
            $description = $req->description;
            $link = $req->link;
            $userfilename = '';
                    if($req->file('blogimg')){
                        if($req->file('blogimg')->isValid()){
                            $userfile = $req->file('blogimg');
                            if($userfile->getClientOriginalExtension() == 'jpeg' || $userfile->getClientOriginalExtension() == 'jpg' || $userfile->getClientOriginalExtension() == 'png'){
                                $image_info = getimagesize($userfile);
                                if($image_info){
                                    // if($image_info[0] >= 250 && $image_info[1] >= 250){
                                        $userfilename = 'blog'.time().'.'.$userfile->getClientOriginalExtension();
                                        $path = 'blog';
                                        $destination = public_path('admin/images/blog');
                                        $upload_location = $path.'/'.$userfilename;
                                        $img = Image::make($userfile->getRealPath());
                                        $img->fit(250, 250, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })->save($destination.'/'.$userfilename);
                                    // }
                                }
                            }
                        }
                    }
        
                    
                   // dd($insert_arr);
                    $insert_arr = [
                        'title' => $title,
                        'admin_id' => Auth::guard('admin')->user()->id,
                        'description' => $description,
                        'link' => $link,
                        'blog_file' =>'admin/images/blog/'.$userfilename,
                        
                    ];

                     $insert = $this->model->create($insert_arr);
                     $response = array('status' => 200, 'message' => 'blog created successfully', 'result' => $insert);
            
        }else{
            $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
        }

        return response()->json($response);
        die;
    }

    
    public function viewblog($id)
    {
        if($id){
            $bid = base64_decode($id);
            $blog = $this->model->where('id', $bid)->first();
            if($blog){
              
                return view('admin.pages.blog.editblog')
                        ->withBlog($blog);
                       
            }else{
                return redirect()->route('admin.broker.list');
            }
        }else{
            return redirect()->route('admin.broker.list');
        }        

    }

    public function updateblog(Request $req)
    {
       // dd($req);
        if ($req->post()) {
            $title = $req->title;
            $description = $req->description;
            $link = $req->link;
            $userfilename = '';
                    if($req->file('blogimg')){
                        if($req->file('blogimg')->isValid()){
                            $userfile = $req->file('blogimg');
                            if($userfile->getClientOriginalExtension() == 'jpeg' || $userfile->getClientOriginalExtension() == 'jpg' || $userfile->getClientOriginalExtension() == 'png'){
                                $image_info = getimagesize($userfile);
                                if($image_info){
                                    // if($image_info[0] >= 250 && $image_info[1] >= 250){
                                        $userfilename = 'blog'.time().'.'.$userfile->getClientOriginalExtension();
                                        $path = 'blog';
                                        $destination = public_path('admin/images/blog');
                                        $upload_location = $path.'/'.$userfilename;
                                        $img = Image::make($userfile->getRealPath());
                                        $img->fit(250, 250, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })->save($destination.'/'.$userfilename);
                                    // }
                                }
                            }
                        }
                    }
        
                    
                   // dd($insert_arr);
                    $insert_arr = [
                        'title' => $title,
                        //'admin_id' => Auth::guard('admin')->user()->id,
                        'description' => $description,
                        'link' => $link,
                        'blog_file' =>'admin/images/blog/'.$userfilename,
                        
                    ];

                     $update = $this->model->where('id',$req->edit_id)->update($insert_arr);
                     $response = array('status' => 200, 'message' => 'blog update successfully', 'result' => $update);
            
        }else{
            $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
        }

        return response()->json($response);
        die;
    }


    public function delete(Request $req)
    {
    //	dd($req);
        $bid = base64_decode($req->id);
        if($bid){
            $blog = $this->model->where('id', $bid)->count();
            if($blog == 0){
                $res = array('status' => 201, 'message' => 'blog not found', 'result' => []);
            }else{
                $delete = $this->model->where('id', $bid)->delete();
                if($delete){
                    $res = array('status' => 200, 'message' => 'blog delete successfully', 'result' => []);
                }else{
                    $res = array('status' => 201, 'message' => 'blog delete not successfully', 'result' => []);
                }
            }
        }else{
            return redirect()->route('admin.blog.bloglist');
        }
      
        return response()->json($res);
        die;
    }


  
}

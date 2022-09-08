<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Banner;
use Image;
use File;
use DB;
use Illuminate\Support\Facades\Auth;
use Storage;

/**
 * Class BannerController.
 */
class BannerController extends Controller
{
    /**
     * @var model     
     */
    protected $model;
    /**
     * BannerController constructor.
     * @param model $model    
     */
    public function __construct()
    {
        $this->model = new Banner;         
    }
    /**
    * BannerController list method.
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
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model;
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("banners.*"))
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
                    $url = url('storage/banner_image/'.$output->banner_image);
                    $data[] = array(                        
                        "id"=>$output->id,
                        "banner_image"=>$url,
                        //"banner_image"=>$output->banner_image,
                        "banner_sequence"=>$output->banner_sequence,
                        "is_active"=>$status,                       
                        "action"=>'<a href="'.route('admin.banners.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.                            
                            '<a href="javascript:void(0)" class="banner_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                            '<a href="javascript:void(0)" class="banner_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>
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
        return view('admin.pages.banners.list');
    }
    /**
    * BannerController banner add method.
    *
    */
    public function add(Request $req)
    {
        return view('admin.pages.banners.add');
    }
    /**
     * BannerController banner edit method.
     *
     */
    public function edit($id)
    {        
        $id = base64_decode($id);
        $banners = $this->model->where('id', $id)->first();
        if($banners != null) {
            return view('admin.pages.banners.edit', compact('banners'));
        } else {
            return redirect()->route('admin.banners.list');
        }
    }
    /**
     * BannerController banner save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {     
        if ($req->post()) {
            $banner_image = $req->banner_image;
            $sequence_number = $req->sequence_number;
            $status = $req->image_status;
            $edit_id = $req->edit_id;
            if($edit_id == 0) {
            $banner_image_add_rules = [
                'banner_image'    => 'required|dimensions:min_width=250,min_height=500'                
                ]; 
            }
            $banner_image_add_rules = [                
                'sequence_number' => 'required',
                'image_status' => 'required',
                ];
            $validator = Validator::make($req->all(), $banner_image_add_rules);                
            if ($validator->fails()) {
                $response = ['status' => 201, 'message' => $validator->errors(), 'result' => $req->all() ];
                return response()->json($response);
            }          
            if($edit_id != '') {
                if($edit_id == 0) {
                    $banner_sequence_count = $this->model->where('banner_sequence', $sequence_number)->count();
                   $banner_sequence_no = $this->model->orderBy('banner_sequence', 'desc')->first();
                    if($banner_sequence_count > 0) {
                        $response = ['status' => 201, 'message' => 'Banner sequence number already exist, last sequence number is '.$banner_sequence_no->banner_sequence, 'result' => [] ];
                        return response()->json($response);
                    } 
                    $filename = '';                                                   
                    if($req->hasFile('banner_image')) {
                        $files = $req->file('banner_image');
                        if($files->isValid()){                                
                            $uniqueFileName = time().'.'.$files->getClientOriginalExtension();
                            $path = 'public/banner_image/' . $uniqueFileName;
                            if($files->getClientOriginalExtension() == 'jpeg' || $files->getClientOriginalExtension() == 'jpg' || $files->getClientOriginalExtension() == 'png'){                              
                               $filename =  $uniqueFileName;                                   
                               if (!file_exists($path)) {                                
                                   Storage::put($path, File::get($files));
                                }
                            }
                        }
                    }                   
                    $insert_arr = [
                        'banner_image' =>$uniqueFileName,
                        'banner_sequence' => $sequence_number,                                                              
                        'is_active' => $status,                                      
                    ];                    
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {                        
                        $response = array('status' => 200, 'message' => 'Banner Image uploaded successfully', 'result' => $insert);
                        return response()->json($response);
                    } else {
                        $response = array('status' => 201, 'message' => 'no Banner image created', 'result' => []);
                        return response()->json($response);
                    }
                } else {
                    $banner = $this->model->where('id', $edit_id)->first();
                    if($banner != null) {
                        if (file_exists(public_path('storage/banner_image/' . $banner->banner_image))) {
                            @unlink(public_path('storage/banner_image/' . $banner->banner_image));
                        }                        
                        $filename = '';                                                   
                        if($req->hasFile('banner_image')) {
                            $files = $req->file('banner_image');
                            if($files->isValid()){                                
                                $uniqueFileName = time().'.'.$files->getClientOriginalExtension();
                                $path = 'public/banner_image/' . $uniqueFileName;
                                if($files->getClientOriginalExtension() == 'jpeg' || $files->getClientOriginalExtension() == 'jpg' || $files->getClientOriginalExtension() == 'png'){                              
                                   $filename =  $uniqueFileName;                                   
                                   if (!file_exists($path)) {                                
                                       Storage::put($path, File::get($files));
                                    }
                                }
                            }
                            $update_arr = [
                            'banner_image' => $uniqueFileName,
                            'banner_sequence' => $sequence_number,                                                                 
                            'is_active' => $status,                   
                        ];                        
                        $update = $this->model->where('id', $edit_id)->update($update_arr);
                        
                        }
                        if($req->sequence_number != $banner->banner_sequence){
                            $update_arr = [                            
                                'banner_sequence' => $banner->banner_sequence              
                            ];
                            $this->model->where('banner_sequence', trim($req->sequence_number))->update($update_arr);
                        }
                        $update_arr = [
                          //  'banner_image' => $uniqueFileName,
                            'banner_sequence' => $sequence_number,                                                                 
                            'is_active' => $status,                   
                        ];                        
                        $update = $this->model->where('id', $edit_id)->update($update_arr);
                        if($update) {
                            $response = array('status' => 200, 'message' => 'Banner Image uploaded successfully', 'result' => $update);
                            return response()->json($response);
                        } else {
                            $response = array('status' => 201, 'message' => 'no Banner image updated', 'result' => []);
                            return response()->json($response);
                        }                        
                    } else {
                        $response = array('status' => 201, 'message' => 'no Banner image found', 'result' => []);
                        return response()->json($response);
                    }
                }
            } else {
                $response = array('status' => 201, 'message' => 'value not found', 'result' => []);
                return response()->json($response);
            }
        } else {
            $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
            return response()->json($response);
        }
        return response()->json($response);
        die;
    } 
    /**
    * BannerController banner status method.
    *
    */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $banners = $this->model->where('id', $id)->first();
        if($banners != null) { 
            if($banners->is_active == 0) {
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
                $res = array('status' => 200, 'message' => 'Banner Image Status Change Successfully', 'result' => $update);
            } else {
                $res = array('status' => 201, 'message' => 'Banner Image Status Not Change Successfully', 'result' => []);
            }
        } else {
            return redirect()->route('admin.banners.list');
        }
        return response()->json($res);
        die;
    }
    /**
    * BannerController banner delete method.
    *
    */
    public function delete(Request $req)
    {
        $cid = base64_decode($req->id);
        $banner = $this->model->where('id', $cid)->first();
        //delete image from directory
        if (file_exists(public_path('storage/banner_image/' . $banner->banner_image))) {
            @unlink(public_path('storage/banner_image/' . $banner->banner_image));
        }        
        $delete = $banner->delete();
        if($delete) {
            $res = array('status' => 200, 'message' => 'Banner Image Delete Successfully', 'result' => []);
        } else {
            $res = array('status' => 201, 'message' => 'Banner Image Not Successfully', 'result' => []);
        }
        return response()->json($res);
        die;
    } 
    
}

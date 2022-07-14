<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Image;
use File;
use DB;
use Illuminate\Support\Facades\Auth;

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
                    $data[] = array(
                        "banner_image"=>$output->banner_image,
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
        //delete image from directory(remaining)
        $delete = $this->model->where('id', $cid)->delete();
        if($delete) {
            $res = array('status' => 200, 'message' => 'Banner Image Delete Successfully', 'result' => []);
        } else {
            $res = array('status' => 201, 'message' => 'Banner Image Not Successfully', 'result' => []);
        }
        return response()->json($res);
        die;
    } 
    
}

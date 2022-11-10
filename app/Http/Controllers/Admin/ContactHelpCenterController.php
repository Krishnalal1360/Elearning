<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\HelpCenter;
use Illuminate\Support\Str;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class ContactHelpCenterController.
 */
class ContactHelpCenterController extends Controller
{
    /**
     * @var model
     */
    protected $model;
    /**
     * ContactHelpCenterController constructor.
     *
     * @param model $model
     */
    public function __construct()
    {
        $this->model = new HelpCenter;       
    }
    /**
     * ContactHelpCenterController list method.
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
                            ->select(DB::raw("help_centers.*"))
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            // dd($outputs);
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    $data[] = array(
                        "created_at"=>date('Y-m-d', strtotime($output->created_at)),
                        "name"=>$output->name,
                        "email"=>$output->email,
                        "mobile"=>$output->mobile,
                        "subject"=>Str::limit($output->subject, 30),
                        "message"=>Str::limit($output->message, 80),
                        "action"=>'<a href="'.route('admin.help.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a></div>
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
        return view('admin.pages.help.list');
    }
    /**
     * ContactHelpCenterController contact view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $help = $this->model->where('help_centers.id', $id)->first();
        if($help != null) {
            return view('admin.pages.help.view', compact('help'));
        } else {
            return redirect()->route('admin.help.list');
        } 
    }
}
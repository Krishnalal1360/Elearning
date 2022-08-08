<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Contact;
use Illuminate\Support\Str;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class ContactController.
 */
class ContactController extends Controller
{
    /**
     * @var model
     */
    protected $model;
    /**
     * ContactController constructor.
     *
     * @param model $model
     */
    public function __construct()
    {
        $this->model = new Contact;       
    }
    /**
     * ContactController list method.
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
                            ->select(DB::raw("contacts.*"))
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
                        "name"=>$output->name,
                        "value"=> Str::limit($output->value, 80 ),                       
                        "action"=>'<a href="'.route('admin.contact.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.'<a href="'.route('admin.contact.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>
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
        return view('admin.pages.contact.list');
    }
    /**
     * ContactController contact view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $contact = $this->model->where('contacts.id', $id)->first();
        if($contact != null) {
            return view('admin.pages.contact.view', compact('contact'));
        } else {
            return redirect()->route('admin.contact.list');
        } 
    }
    /**
     * ContactController contact edit method.
     *
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $contact = $this->model->where('contacts.id', $id)->first();
        if($contact != null) {
            return view('admin.pages.contact.edit', compact('contact'));
        } else {
            return redirect()->route('admin.contact.list');
        } 
    }
    /**
     * ChapterController contact update method.
     *
     */
    public function update(Request $req)
    {
        if ($req->post()) {
            $description = $req->description;
            $edit_id = $req->edit_id;
            if($edit_id != '') {
                    $contact = $this->model->where('id', $edit_id)->first();
                    if($contact != null) {
                        $update_arr = [
                            'value' => $description                   
                        ];
                        $update = $this->model->where('id', $edit_id)->update($update_arr);
                        if($update) {
                            $response = array('status' => 200, 'message' => 'contact updated successfully', 'result' => $update);
                        } else {
                            $response = array('status' => 201, 'message' => 'no chapter updated', 'result' => []);
                        }
                        
                    } else {
                        $response = array('status' => 201, 'message' => 'no chapter found', 'result' => []);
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
}
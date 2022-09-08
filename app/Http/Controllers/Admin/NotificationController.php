<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Notification;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class NotificationController.
 */
class NotificationController extends Controller
{
    /**
     * @var model
     */
    protected $model;
    /**
     * NotificationController constructor.
     *
     * @param model $model
     */
    public function __construct()
    {
        $this->model = new Notification;      
    }
    /**
     * NotificationController list method.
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
                                      ->leftJoin('students', 'students.id', '=', 'notifications.user_id')
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->leftJoin('students', 'students.id', '=', 'notifications.user_id');

            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("notifications.*, students.full_name"))
                            ->leftJoin('students', 'students.id', '=', 'notifications.user_id')
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);

            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('message','LIKE', '%' . $req->name_filter . '%')->orWhere('full_name','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('message', 'LIKE', '%' . $req->name_filter . '%')->orWhere('full_name','LIKE', '%' . $req->name_filter . '%');
            }

            if($req->type_filter != '') {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('type', $req->type_filter);
                $outputs = $outputs->where('type', $req->type_filter);
            }
 
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            // dd($outputs);
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    if($output->read_status == 0) {
                        // $read_status = 'Unread';
                        $read_time = 'N/A';
                        // $read_on = 'N/A';
                    } else {
                        // $read_status = 'Read';
                        $read_time = date('d-m-Y H:i:s', strtotime($output->read_time));
                        // if($output->read_on == 1){
                        //     $read_on = 'App';
                        // } else {
                        //     $read_on = 'Web';
                        // }
                    }
                    if($output->type == 1) {
                        $type = 'Customer Registraion';
                    } elseif($output->type == 2) {
                        $type = 'Subscription Successfully';
                    } else {
                        $type = 'Renewal Reminder';
                    }
                    $data[] = array(
                        "full_name"=>((isset($output->getStudent->full_name)) ? $output->getStudent->full_name : 'N/A'),
                        "message"=>$output->message,
                        "type"=>$type,
                        // "read_status"=>$read_status,
                        "read_time"=>$read_time,
                        // "read_on"=>$read_on,
                        "created_at"=>date('d-m-Y H:i:s', strtotime($output->created_at)),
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
            // dd($response);
            echo json_encode($response);die;
        }
        return view('admin.pages.notification.list');
    }
}
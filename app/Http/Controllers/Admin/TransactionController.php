<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Transaction;
use Image;
use File;
use Hash;
use DB;
use Illuminate\Support\Facades\Auth;
/**
 * Class TransactionController.
 */
class TransactionController extends Controller
{
    /**
     * @var model
     */
    protected $model;
    /**
     * TransactionController constructor.
     *
     * @param model $model
     */
    public function __construct()
    {
        $this->model = new Transaction;      
    }
    /**
     * TransactionController list method.
     *
     */
    public function index(Request $req)
    {
        $lastSixtyDays = \Carbon\Carbon::today()->subDays(60);
        $lastOneYear = \Carbon\Carbon::today()->subDays(365);
    	if($req->post()) {
            $draw = $req->draw;
            $row = $req->start;
            $rowperpage = $req->length; // Rows display per page
            $columnIndex = $req->order[0]['column']; // Column index
            $columnName = $req->columns[$columnIndex]['data'] ? $req->columns[$columnIndex]['data'] : 'id'; // Column name
            $columnSortOrder = $req->order[0]['dir']; // asc or desc
            ## Total number of records without filtering
            $outputtotalRecord = $this->model
                                      ->select(DB::raw("transactions.*, test_series.created_at as start_date, test_series.validity as end_date, batchs.start_date, batchs.end_date, students.full_name, students.email, students.mobile"))
                                      ->leftJoin('test_series', 'test_series.id', '=', 'transactions.test_series_id')
                                      ->leftJoin('batchs', 'batchs.id', '=', 'transactions.batch_id')
                                      ->leftJoin('students', 'students.id', '=', 'transactions.student_id')
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                                                ->select(DB::raw("transactions.*, test_series.created_at as start_date, test_series.validity as end_date, batchs.start_date, batchs.end_date, students.full_name, students.email, students.mobile"))
                                                ->leftJoin('test_series', 'test_series.id', '=', 'transactions.test_series_id')
                                                ->leftJoin('batchs', 'batchs.id', '=', 'transactions.batch_id')
                                                ->leftJoin('students', 'students.id', '=', 'transactions.student_id');
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("transactions.*, test_series.created_at as start_date, test_series.validity as end_date, batchs.start_date as sd, batchs.end_date as ed, students.full_name, students.email, students.mobile"))
                            ->leftJoin('test_series', 'test_series.id', '=', 'transactions.test_series_id')
                            ->leftJoin('batchs', 'batchs.id', '=', 'transactions.batch_id')
                            ->leftJoin('students', 'students.id', '=', 'transactions.student_id')
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);
            if($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('transaction_id','LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('transaction_id', 'LIKE', '%' . $req->name_filter . '%');
            }

            $selector = $req->date_type;
            $from_date = date('Y-m-d',strtotime($req->from_date));
            $to_date = date('Y-m-d',strtotime($req->to_date));
            
            if($req->from_date != "" && $req->to_date != ""){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->whereDate('start_date', '>=', $from_date)->whereDate('start_date', '<=', $to_date);
                $outputs = $outputs->whereDate('start_date', '>=', $from_date)->whereDate('start_date', '<=', $to_date);
            } elseif($req->from_date != ""){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->whereDate('start_date', '>=', $from_date);
                $outputs = $outputs->whereDate('start_date', '>=', $from_date);
            } elseif($req->to_date != ""){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->whereDate('start_date', '<=', $to_date);
                $outputs = $outputs->whereDate('start_date', '<=', $to_date);
            } elseif($selector == 1){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->whereDate('start_date', '>', $lastSixtyDays);
                $outputs = $outputs->whereDate('start_date', '>', $lastSixtyDays);
            } elseif($selector == 2){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->whereDate('start_date', '>', $lastOneYear);
                $outputs = $outputs->whereDate('start_date', '>', $lastOneYear);
            } 
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            // dd($outputs);
            $data = array();
            if($outputs) {
                foreach($outputs as $output) {
                    if($output->product_type == 1) {
                        $batch_name = $output->getBatch->batch_name;
                        $start_date = date('d-m-Y', strtotime($output->sd));
                        $end_date = date('d-m-Y', strtotime($output->ed));
                        $test_series_name = 'N/A';
                    } else {
                        $batch_name = 'N/A';
                        $test_series_name = $output->getTestSeries->test_series_name;
                        $start_date = date('d-m-Y', strtotime($output->getTestSeries->start_date));
                        $end_date = (($output->getTestSeries->end_date != '') ? date('d-m-Y', strtotime($output->getTestSeries->end_date)):'N/A');
                    }
                    $data[] = array(
                        "transaction_id"=>$output->transaction_id,
                        "full_name"=>$output->full_name,
                        "email"=>$output->email,
                        "mobile"=>$output->mobile,
                        "batch_name"=>$batch_name,
                        "test_series_name"=>$test_series_name,
                        "start_date"=>$start_date,
                        "end_date"=>$end_date,
                        // "paid_date"=>(($output->paid_type != 0) ? date('d-m-Y', strtotime($output->paid_date)) : 'N/A'),
                        "paid_date"=> date('d-m-Y', strtotime($output->paid_date)),
                        // "expiry_date"=>(($output->paid_type != 0) ? date('d-m-Y', strtotime($output->expiry_date)) : 'N/A'),
                        "expiry_date"=> date('d-m-Y', strtotime($output->expiry_date)),
                        "paid_amount"=>(($output->paid_type != 0) ? $output->paid_amount : 'Free'),
                        "action"=>'<a href="'.route('admin.transaction.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>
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
        return view('admin.pages.transaction.list');
    }
    /**
     * TransactionController batch view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $transaction = $this->model->where('id', $id)->first();
        if($transaction != null) {
            return view('admin.pages.transaction.view', compact('transaction'));
        } else {
            return redirect()->route('admin.transaction.list');
        } 
    }
}
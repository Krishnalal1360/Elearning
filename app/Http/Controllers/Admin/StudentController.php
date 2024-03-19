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
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use App\Mail\StudentVerificationMail;
use App\Rules\DuplicateEmailCheck;
use App\Rules\DuplicatePhoneCheck;
use App\Jobs\EmailVerifyRegister;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\TestSeries;
use App\Repositories\SmsRepository;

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
     * @var transaction
     * @var testseriesModel
     */
    protected $model;
    protected $categoryModel;
    protected $batchModel;
    protected $classTypeModel;
    protected $tradeTypeModel;
    protected $degreeTypeModel;
    protected $transaction;
    protected $testseriesModel;
    protected $smsRepository;
    /**
     * StudentController constructor.
     *
     * @param model $model     
     */
    public function __construct(SmsRepository $smsRepository)
    {
        $this->model = new Student;
        $this->categoryModel = new Category;
        $this->batchModel = new Batch;
        $this->testseriesModel = new TestSeries;
        $this->classTypeModel = new ClassType;
        $this->tradeTypeModel = new TradeType;
        $this->degreeTypeModel = new DegreeType;
        $this->transaction = new Transaction;
        $this->smsRepository = $smsRepository;
    }
    /**
     * StudentController list method.
     *
     */
    public function index(Request $req)
    {
        if ($req->post()) {
            $draw = $req->draw;
            $row = $req->start;
            $rowperpage = $req->length; // Rows display per page
            $columnIndex = $req->order[0]['column']; // Column index
            $columnName = $req->columns[$columnIndex]['data'] ? $req->columns[$columnIndex]['data'] : 'id'; // Column name
            $columnSortOrder = $req->order[0]['dir']; // asc or desc
            ## Total number of records without filtering
            $outputtotalRecord = $this->model
                ->leftJoin('categorys', 'categorys.id', '=', 'students.category_id')
                ->get()
                ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model
                ->leftJoin('categorys', 'categorys.id', '=', 'students.category_id');
            ## Fetch records
            $outputs = $this->model
                ->select(DB::raw("students.*"))
                ->leftJoin('categorys', 'categorys.id', '=', 'students.category_id')
                ->orderBy($columnName, $columnSortOrder)
                ->skip($row)
                ->take($rowperpage);
            if ($req->name_filter) {
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('full_name', 'LIKE', '%' . $req->name_filter . '%')->orWhere('mobile', 'LIKE', '%' . $req->name_filter . '%');
                $outputs = $outputs->where('full_name', 'LIKE', '%' . $req->name_filter . '%')->orWhere('mobile', 'LIKE', '%' . $req->name_filter . '%');
            }
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            $data = array();
            if ($outputs) {
                foreach ($outputs as $output) {
                    if ($output->isactive == 1) {
                        $status = 'Active';
                    } else {
                        $status = 'Inactive';
                    }
                    $data[] = array(
                        "full_name" => $output->full_name,
                        "mobile" => $output->mobile,
                        "email" => $output->email,
                        "name" => isset($output->getCategory['name']) ? $output->getCategory['name'] : 'N/A',
                        "class_type_id" => isset($output->getStandard['class_name']) ? $output->getStandard['class_name'] : ' ',
                        "degree_type_id" => isset($output->getDegree['degree_name']) ? $output->getDegree['degree_name'] : 'N/A',
                        "college_name" => $output->college_name,
                        "created_at" => date('d-m-Y', strtotime($output->created_at)),
                        "is_active" => $status,
                        "action" => '<a href="' . route('admin.student.edit', base64_encode($output->id)) . '" style="padding: 5px;" title="Edit" ><i class="fa fa-pencil" style="color: #85bc3e"></i></a>' . '<a href="' . route('admin.student.veiw', base64_encode($output->id)) . '" style="padding: 5px;" title="View" ><i class="fa fa-eye" style="color: #85bc3e"></i></a>' . '<a class="change_status" data-sid="' . base64_encode($output->id) . '" data-status="' . base64_encode($output->isactive) . '" data-action="' . $output->isactive . '" href="javascript:void(0)" style="padding: 5px;" title="Change Status" ><i class="fa fa-check"  style="color: #85bc3e"></i></a>' .
                            '<a href="javascript:void(0)" class="student_delete" data-id="' . base64_encode($output->id) . '" style="padding: 5px;" title="Delete" ><i class="fa fa-trash" style="color: #85bc3e"></i></a>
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
            echo json_encode($response);
            die;
        }
        return view('admin.pages.student.list');
    }
    /**
     * StudentController student add method.
     *
     */
    public function add(Request $req)
    {
        $category = $this->categoryModel->where('is_active', 1)->get();
        $classType = $this->classTypeModel::get();
        $degreeType = $this->degreeTypeModel::get();
        $tradeType = $this->tradeTypeModel::get();
        $testseries = $this->testseriesModel::get();

        return view('admin.pages.student.add', compact(['category', 'classType', 'degreeType', 'tradeType', 'testseries']));
    }
    /**
     * StudentController getBatchCategory method.
     *
     */
    public function getBatchCategory(Request $req)
    {
        try {
            $date = new DateTime();
            $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
            $now_date = $date->format('Y-m-d');
            if($req->catId == 1) {
                $batch = $this->batchModel->where('is_active', 1)->where('end_date', '>', $now_date)->get();
            } else {
                $batch = $this->batchModel->where('cat_id', $req->catId)->where('is_active', 1)->where('end_date', '>', $now_date)->get();
            }
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $batch];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * StudentController getDegreeType method.
     *
     */
    public function getDegreeType(Request $req)
    {
        try {
            $degreeType = $this->degreeTypeModel->where('class_type_id', $req->classTypeID)->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $degreeType];
            return response()->json($myArray);
        } catch (\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }
    }
    /**
     * StudentController getDegreeType method.
     *
     */
    public function getTradeType(Request $req)
    {
        try {
            $tradeType = $this->tradeTypeModel->where('class_type_id', $req->classTypeID)->where('degree_type_id', $req->degreeTypeID)->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $tradeType];
            return response()->json($myArray);
        } catch (\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }
    }
    /**
     * StudentController student save method.
     *
     */
    public function save(Request $req)
    {
        try {
            if ($req->post()) {
                $student_add_rules = [
                    'firstName'    => 'required|alpha',
                    'lastName' => 'required|alpha',
                    'emailAddress' => ['required', 'regex:/(.+)@(.+)\.(.+)/i', new DuplicateEmailCheck($req->edit_id)],
                    'phoneNumber' => ['required', 'digits:10', new DuplicatePhoneCheck($req->edit_id)],
                    //'phoneNumber' => 'required|digits:10',            
                    'educationalBoard' => 'required|regex:/^[a-zA-Z., ]*$/',
                    'collegeName' => 'required|regex:/^[a-zA-Z., ]*$/',
                    // 'category_type_id' => 'required',
                    'standard' => 'required'
                ];
                $messsages = array(
                    'firstName.required' => 'The First Name field is Required',
                    'lastName.required' => 'The Last name field is Required',
                    'emailAddress.required' => 'The Email field is Required',
                    'phoneNumber.required' => 'The Phone Number field is Required',
                    'educationalBoard.required' => 'The Educational Board field is Required',
                    'collegeName.required' => 'The College Name field is Required',
                    'standard.required' => 'The Standard field is Required',
                    // 'category_type_id.required' => 'The Category field is Required'
                );
                $validator = Validator::make($req->all(), $student_add_rules, $messsages);

                if ($validator->fails()) {
                    $response = ['status' => 201, 'message' => $validator->errors(), 'result' => $req->all()];
                    return response()->json($response);
                }
                
                // if($req->filled('batch_ids')){
                //     // Count the occurrences of each value in the array
                //     $valueCounts = array_count_values($req->batch_ids);
    
                //     // Filter out values with count greater than 1 (duplicates)
                //     $duplicates = array_filter($valueCounts, function ($count) {
                //         return $count > 1;
                //     });
                    
                //     if ($duplicates) {
                //         $message = 'Duplicate Batch can not be allowed';
                //         $response = ['status' => 201, 'message' => $message, 'result' => $req->all()];
                //         return response()->json($response);
                //     }

                // }


                if ($req->edit_id == 0) {
                    $pass=substr(md5(microtime()), 0, 10);
                    $student_arr = [
                        'uname' => $req->firstName,
                        'first_name' => $req->firstName,
                        'last_name' => $req->lastName,
                        'full_name' => $req->firstName . ' ' . $req->lastName,
                        'email' => $req->emailAddress,
                        'email_verified_at' => date('Y-m-d'),
                        'email_verified' => 0,
                        'mobile' => $req->phoneNumber,
                        'mobile_verified' => 0,
                        'password' => Hash::make($pass),
                        'status' => 0,
                        'educational_board' => $req->educationalBoard,
                        'college_name' => $req->collegeName,
                        'category_id' => $req->category_type_id,
                        'class_type_id' => $req->standard,
                        'degree_type_id' => ($req->degree_type != '') ? $req->degree_type : 0,
                        'trade_type_id' => ($req->trade != '') ? $req->trade : 0
                    ];
                    $student_arr['isactive'] = 1;
                    $insert = $this->model->create($student_arr);
                    $studentId = DB::getPdo()->lastInsertId();
                    $verifilink = route('student.email.verication.link', base64_encode($studentId));
                    $getStudentData = $this->model->where('id', $studentId)->first();
                    $notification['user_id'] = $studentId;
                    $notification['message'] = 'You have registered successfully by mobile' . '' . $getStudentData->first_name . $getStudentData->last_name . ' Today!';
                    $notification['type'] = 1;
                    $notification['product_type_id'] = $studentId;
                    $notification['product_type'] = 0;
                    $notification['created_at'] = date('Y-m-d H:i:s');
                    $notification['updated_at'] = date('Y-m-d H:i:s');
                    Notification::create($notification);
                    
                    //For Multiple Batch
                    if($req->category_type_ids != '' && $req->batch_ids != '') {
                        $category_ids = $req->category_type_ids;
                        $batch_ids = $req->batch_ids;
                        $start_dates = $req->start_dates;
                        $end_dates = $req->end_dates;

                        foreach ($category_ids as $key => $category) {
                            $date = new DateTime();
                            $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                            $now_date = $date->format('Y-m-d');
                            $batchDetails = Batch::where('id', $batch_ids[$key])->first();
                            if($batchDetails->batch_discount_price > 0) {
                                $paid_amount = $batchDetails->batch_discount_price;
                            } else {
                                $paid_amount = $batchDetails->batch_price;
                            }
                            $combine['student_id'] = $studentId;
                            $combine['category_id'] = $batchDetails->cat_id;
                            $combine['paid_type'] = $batchDetails->paid_type;
                            $combine['paid_amount'] = $paid_amount;
                            $combine['transaction_id'] = 'activate_from_admin';
                            $combine['paid_date'] =  date('Y-m-d', strtotime($start_dates[$key]));
                            if($batchDetails->paid_type == 0) {
                                $combine['expiry_date'] = date('Y-m-d', strtotime($end_dates[$key]));
                            } else {
                                $combine['expiry_date'] = date('Y-m-d', strtotime($end_dates[$key]));
                            }
                            $combine['product_type'] = 1;
                            $combine['batch_id'] = $batchDetails->id;
                            // $combine['test_series_id'] = 0;
                            if($now_date > $batchDetails->end_date) {
                                $is_validity = 0;
                            } else {
                                $is_validity = 1;
                            }
                            $combine['is_validity'] = $is_validity;
                            $combine['subscription_type'] = 3;
                            $combine['subscription_mode'] = 2;
                            Transaction::create($combine);
                        }
                    }

                    if($req->batch_id != '') {
                        $date = new DateTime();
                        $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                        $now_date = $date->format('Y-m-d');
                        $batchDetails = Batch::where('id', $req->batch_id)->first();
                        if($batchDetails->batch_discount_price > 0) {
                            $paid_amount = $batchDetails->batch_discount_price;
                        } else {
                            $paid_amount = $batchDetails->batch_price;
                        }
                        $combine['student_id'] = $studentId;
                        $combine['category_id'] = $batchDetails->cat_id;
                        $combine['paid_type'] = $batchDetails->paid_type;
                        $combine['paid_amount'] = $paid_amount;
                        $combine['transaction_id'] = 'activate_from_admin';
                        $combine['paid_date'] =  date('Y-m-d', strtotime($req->start_date));
                        if($batchDetails->paid_type == 0) {
                            $combine['expiry_date'] = date('Y-m-d', strtotime($req->ed));
                        } else {
                            $combine['expiry_date'] = date('Y-m-d', strtotime($req->end_date));
                        }
                        $combine['product_type'] = 1;
                        $combine['batch_id'] = $batchDetails->id;
                        // $combine['test_series_id'] = 0;
                        if($now_date > $batchDetails->end_date) {
                            $is_validity = 0;
                        } else {
                            $is_validity = 1;
                        }
                        $combine['is_validity'] = $is_validity;
                        $combine['subscription_type'] = 3;
                        $combine['subscription_mode'] = 2;
                        Transaction::create($combine);
                    }

                    // For Test Series
                    if($req->test_series_id != '') {
                        $date = new DateTime();
                        $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                        $now_date = $date->format('Y-m-d');
                        $each_test_series = $req->test_series_id;

                        $testDetails = TestSeries::where('id',$each_test_series)->where('is_active', 1)->where('validity_status', 1)->first();
                        if($testDetails->test_series_discount_price > 0) {
                            $paid_amount = $testDetails->test_series_discount_price;
                        } else {
                            $paid_amount = $testDetails->test_series_price;
                        }
                        $combine['student_id'] = $studentId;
                        $combine['category_id'] = $testDetails->category_id;
                        $combine['paid_type'] = 1;
                        $combine['paid_amount'] = $paid_amount;
                        $combine['transaction_id'] = 'activate_from_admin';
                        $combine['paid_date'] =  date('Y-m-d');
                        $combine['expiry_date'] = $testDetails->validity;
                        $combine['product_type'] = 2;
                        $combine['batch_id'] = 0;
                        $combine['test_series_id'] = $testDetails->id;
                        if($now_date > $testDetails->validity) {
                            $is_validity = 0;
                        } else {
                            $is_validity = 1;
                        }
                        $combine['is_validity'] = $is_validity;
                        $combine['subscription_type'] = 0;
                        $combine['subscription_mode'] = 0;

                        Transaction::create($combine);
                    }
                    //For Multiple Test Series
                    if($req->test_series_ids != '') {
                        $test_series_ids = $req->test_series_ids;
                        $start_dates = $req->test_series_start_dates;
                        $end_dates = $req->test_series_end_dates;

                        foreach ($test_series_ids as $key => $each_test_series) {
                            $testDetails = TestSeries::where('id',$each_test_series)->where('is_active', 1)->where('validity_status', 1)->first();
                            if($testDetails->test_series_discount_price > 0) {
                                $paid_amount = $testDetails->test_series_discount_price;
                            } else {
                                $paid_amount = $testDetails->test_series_price;
                            }
                            $combine['student_id'] = $studentId;
                            $combine['category_id'] = $testDetails->category_id;
                            $combine['paid_type'] = 1;
                            $combine['paid_amount'] = $paid_amount;
                            $combine['transaction_id'] = 'activate_from_admin';
                            $combine['paid_date'] =  date('Y-m-d');
                            $combine['expiry_date'] = $testDetails->validity;
                            $combine['product_type'] = 2;
                            $combine['batch_id'] = 0;
                            $combine['test_series_id'] = $testDetails->id;
                            if($now_date > $testDetails->validity) {
                                $is_validity = 0;
                            } else {
                                $is_validity = 1;
                            }
                            $combine['is_validity'] = $is_validity;
                            $combine['subscription_type'] = 0;
                            $combine['subscription_mode'] = 0;

                            Transaction::create($combine);
                        }
                    }

                    if ($insert) {
                        try {
                            $student = $this->model->where('id', $studentId)->first();
                            $from_mail =  config()->get('services.sitesettings.from_mail');
                            $view_name = 'emails.successRegister';
                            $to_email = $student->email;
                            $to_name  = $student->full_name;
                            $subject = 'Your Have Successfully Register';
                            $mail_data = array(
                                'studnt_id'        => $student->id,
                                'email_verified'   => $student->email_verified,
                                'full_name'  => $student->full_name,
                                'contactemail' =>  $from_mail,
                                'email' =>  $student->email,
                                'password' => $pass,
                            );
                            $this->smsRepository->sendEmail($to_email, $to_name, $subject, $mail_data, $view_name);
                            // $job = EmailVerifyRegister::dispatch($studentId)->onQueue('email_verify');
                        } catch (\Exception $e) {
                        }
                    }
                    $response = array('status' => 200, 'message' => 'Student save successfully', 'result' => $insert);
                } else {
                    // dd($req->all());
                    $studentId = $req->edit_id;
                    $date = new DateTime();
                    $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                    $now_date = $date->format('Y-m-d');

                    //For Multiple Batch
                    if($req->category_type_id != '' && $req->batch_ids != '') {
                        $category_ids = $req->category_type_id;
                        $batch_ids = $req->batch_ids;
                        $start_dates = $req->start_dates;
                        $end_dates = $req->end_dates;

                        $batchsArr = [];

                        foreach ($category_ids as $key => $category) {
                            $batchDetails = Batch::where('id', $batch_ids[$key])->first();
                            if($batchDetails->batch_discount_price > 0) {
                                $paid_amount = $batchDetails->batch_discount_price;
                            } else {
                                $paid_amount = $batchDetails->batch_price;
                            }
                            $combine['student_id'] = $req->edit_id;
                            $combine['category_id'] = $batchDetails->cat_id;
                            $combine['paid_type'] = $batchDetails->paid_type;
                            $combine['paid_amount'] = $paid_amount;
                            $combine['transaction_id'] = 'activate_from_admin';
                            $combine['paid_date'] =  date('Y-m-d', strtotime($start_dates[$key]));
                            if($batchDetails->paid_type == 0) {
                                $combine['expiry_date'] = date('Y-m-d', strtotime($end_dates[$key]));
                            } else {
                                $combine['expiry_date'] = date('Y-m-d', strtotime($end_dates[$key]));
                            }
                            $combine['product_type'] = 1;
                            $combine['batch_id'] = $batchDetails->id;

                            if($now_date > $batchDetails->end_date) {
                                $is_validity = 0;
                            } else {
                                $is_validity = 1;
                            }
                            $combine['is_validity'] = $is_validity;
                            $combine['subscription_type'] = 3;
                            $combine['subscription_mode'] = 2;

                            array_push($batchsArr,$combine);
                        }

                        $existTransaction = Transaction::where('student_id', $req->edit_id)
                                ->where('transaction_id', 'activate_from_admin')
                                ->where('is_validity', 1)
                                ->get();

                        if($existTransaction->count() == 0) {
                            // Transaction::create($combine);
                        } else { 
                            foreach($existTransaction as $val) {
                                Transaction::where('id', $val->id)
                                    ->where('product_type',1)
                                    ->delete();  
                            }
                        }

                        foreach ($batchsArr as $key => $eachBatchs) {
                            $transaction = Transaction::where('student_id', $req->edit_id)
                            ->where('category_id', $category)
                            ->where('batch_id', $batch_ids[$key])
                            ->where('paid_date',  date('Y-m-d', strtotime($req->start_dates[$key])))
                            ->where('expiry_date',  date('Y-m-d', strtotime($req->end_dates[$key])))
                            ->first();
                            if(!$transaction){
                                Transaction::create($eachBatchs);
                            }else{
                                $response = ['status' => 201, 'message' => 'Duplicate batch found!', 'result' => $req->all()];
                                return response()->json($response);
                            }
                        }
                    } else {
                        $transaction = Transaction::where('student_id', $req->edit_id)->where('product_type',1)->where('transaction_id', 'activate_from_admin')->delete();
                    }

                    //For Multiple Test Series
                    if($req->test_series_ids != '') {
                        $test_series_ids = $req->test_series_ids;
                        $start_dates = $req->test_series_start_dates;
                        $end_dates = $req->test_series_end_dates;

                        $testSeriesArr = [];

                        foreach ($test_series_ids as $key => $each_test_series) {
                            $testDetails = TestSeries::where('id',$each_test_series)->where('is_active', 1)->where('validity_status', 1)->first();
                            if($testDetails->test_series_discount_price > 0) {
                                $paid_amount = $testDetails->test_series_discount_price;
                            } else {
                                $paid_amount = $testDetails->test_series_price;
                            }
                            $combine['student_id'] = $studentId;
                            $combine['category_id'] = $testDetails->category_id;
                            $combine['paid_type'] = 1;
                            $combine['paid_amount'] = $paid_amount;
                            $combine['transaction_id'] = 'activate_from_admin';
                            $combine['paid_date'] =  date('Y-m-d', strtotime($start_dates[$key]));
                            $combine['expiry_date'] = date('Y-m-d', strtotime($end_dates[$key]));
                            $combine['product_type'] = 2;
                            $combine['batch_id'] = 0;
                            $combine['test_series_id'] = $testDetails->id;
                            // if($now_date > $testDetails->validity) {
                            //     $is_validity = 0;
                            // } else {
                            //     $is_validity = 1;
                            // }
                            $combine['is_validity'] = 1;
                            $combine['subscription_type'] = 0;
                            $combine['subscription_mode'] = 0;

                            array_push($testSeriesArr,$combine);
                        }

                        $existTransaction = Transaction::where('student_id', $req->edit_id)
                        ->where('transaction_id', 'activate_from_admin')
                        ->where('product_type',2)
                        ->where('is_validity', 1)
                        ->get();

                        if($existTransaction->count() == 0) {

                        } else {
                            foreach($existTransaction as $val) {
                                Transaction::where('id', $val->id)
                                    ->where('product_type',2)
                                    ->delete();  
                            }
                        }

                        foreach ($testSeriesArr as $key => $eachTest) {
                            $transaction = Transaction::where('student_id', $req->edit_id)
                                ->where('test_series_id', $test_series_ids[$key])
                                ->where('paid_date',  date('Y-m-d', strtotime($req->test_series_start_dates[$key])))
                                ->where('expiry_date',  date('Y-m-d', strtotime($req->test_series_end_dates[$key])))
                                ->first();
                            if(!$transaction){
                                Transaction::create($eachTest);
                            }else{
                                $response = ['status' => 201, 'message' => 'Duplicate test series found!', 'result' => $req->all()];
                                return response()->json($response);
                            }
                        }

                        // $newData = [];
                        // foreach ($testSeriesArr as $key => $eachTestSeries) {
                        //     $newData = [
                        //         'student_id'=> $eachTestSeries['student_id'],
                        //         'category_id'=> $eachTestSeries['category_id'],
                        //         'paid_type'=> $eachTestSeries['paid_type'],
                        //         'paid_amount'=> $eachTestSeries['paid_amount'],
                        //         'transaction_id'=> $eachTestSeries['transaction_id'],
                        //         'paid_date'=>  $eachTestSeries['paid_date'],
                        //         'expiry_date'=> $eachTestSeries['expiry_date'],
                        //         'product_type'=> $eachTestSeries['product_type'],
                        //         'batch_id'=> $eachTestSeries['batch_id'],
                        //         'test_series_id'=> $eachTestSeries['test_series_id'],
                        //         'is_validity'=> $eachTestSeries['is_validity'],
                        //         'subscription_type'=> $eachTestSeries['subscription_type'],
                        //         'subscription_mode'=> $eachTestSeries['subscription_mode'],
                        //     ];
                        //     $transactionIsExists = Transaction::where('student_id',$studentId)->where('product_type',2)->where('test_series_id',$eachTestSeries['test_series_id'])->first();
                        //     if(!$transactionIsExists){
                        //         Transaction::create($newData);
                        //     }
                        //     dd($transactionIsExists);
                        // }
                    } else {
                        $transaction = Transaction::where('student_id', $req->edit_id)->where('product_type',2)->where('transaction_id', 'activate_from_admin')->delete();
                    }

                    $student_ar= [
                        'uname' => $req->firstName,
                        'first_name' => $req->firstName,
                        'last_name' => $req->lastName,
                        'full_name' => $req->firstName . ' ' . $req->lastName,
                        'email' => $req->emailAddress,
                        'email_verified_at' => date('Y-m-d'),
                        'email_verified' => 0,
                        'mobile' => $req->phoneNumber,
                        'mobile_verified' => 0,
                        'status' => 0,
                        'educational_board' => $req->educationalBoard,
                        'college_name' => $req->collegeName,
                        'category_id' => $req->category_type_id,
                        'class_type_id' => $req->standard,
                        'degree_type_id' => ($req->degree_type != '') ? $req->degree_type : 0,
                        'trade_type_id' => ($req->trade != '') ? $req->trade : 0
                    ];
                    $update = $this->model->where('id', $req->edit_id)->update($student_ar);
                    $response = array('status' => 200, 'message' => 'Student updated successfully', 'result' => $update);
                }
                return response()->json($response);
            } else {
                $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
                return response()->json($response);
            }
        } catch (\Exception $e) {
            $response = ['status' => 201, 'message' => $e->getMessage(), 'result' => []];
            return response()->json($response);
        }
    }
    /**
     * StudentController student view method.
     *
     */
    public function view(Request $req)
    {
        $id = base64_decode($req->id);
        $studentsData = $this->model->where('id', $id)->first();
        // $batchtransdata = $this->transaction->where('student_id', $studentsData->id)->where('product_type',1)->where('is_validity', 1)->with(['getBatchApi' => function ($query) {
        //     $query->select('batchs.*');
        // }])->get();
        $batchtransdata = $this->transaction
                               ->select(DB::raw("transactions.*, batchs.batch_name, batchs.start_date, batchs.end_date"))
                               ->leftJoin('batchs', 'batchs.id', '=', 'transactions.batch_id')
                               ->where('student_id', $studentsData->id)
                               ->where('product_type',1)
                               ->where('is_validity', 1)
                               ->get();
        // $testseriestransdata = $this->transaction->where('student_id', $studentsData->id)->where('product_type',2)->where('is_validity', 1)->with(['getTestSeriesApi' => function ($query) {
        //     $query->select('test_series.*');
        // }])->get();
        $testseriestransdata = $this->transaction
                               ->select(DB::raw("transactions.*, test_series.test_series_name"))
                               ->leftJoin('test_series', 'test_series.id', '=', 'transactions.test_series_id')
                               ->where('student_id', $studentsData->id)
                               ->where('product_type',2)
                               ->where('is_validity', 1)
                               ->get();
        return view('admin.pages.student.view', compact(['studentsData', 'batchtransdata','testseriestransdata']));
    }
    /**
     * StudentController edit method.
     *
     */
    public function edit(Request $req)
    {
        $id = base64_decode($req->id);
        $batch = [];
        $testSeries = [];
        $transactionBatchData = [];
        $batchId = 0;
        $testSeriesId = 0;
        $batchStartDate = '';
        $batchEndDate = '';
        $testseriesStartDate = '';
        $testseriesEndDate = '';
        $date = new DateTime();
        $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
        $now_date = $date->format('Y-m-d');
        $categories = $this->categoryModel->where('is_active', 1)->get();
        $classType = $this->classTypeModel::get();
        $degreeType = $this->degreeTypeModel::get();
        $tradeType = $this->tradeTypeModel::get();
        $studentsData = $this->model->where('id', $id)->first();
        $testseries = $this->testseriesModel::get();
        $allBatchs = $this->batchModel::get();
        $transactionData = Transaction::where('student_id', $id)->where('batch_id', '!=', 0)->get();
        $testSeriesTransactionData = Transaction::where('student_id', $id)->where('test_series_id', '!=', 0)->get();
        
        
        if($transactionData->count() > 0) {
            foreach ($transactionData as $key => $value) {
                if($value->transaction_id == 'activate_from_admin') {
                    $batchId = $value->batch_id;
                    $batchStartDate = $value->paid_date;
                    $batchEndDate = $value->expiry_date;
                    $transactionBatchData['id'] = $value->id;
                    $transactionBatchData['category_id'] = $value->category_id;
                    $transactionBatchData['batch_id'] = $value->batch_id;
                    $transactionBatchData['expiry_date'] = $value->expiry_date;
                    $transactionBatchData['paid_amount'] = $value->paid_amount;
                } else {
                    array_push($batch, $value->batch_id); 
                }
            }
        }

        // For Multiple Test Series
        if($testSeriesTransactionData->count() > 0) {
            // if($testSeriesTransactionData){
            //     foreach ($testSeriesTransactionData as $key => $testSeries) {
            //         array_push($testSeriesId, $testSeries->test_series_id);
            //     }
            // }
            foreach ($testSeriesTransactionData as $key => $value) {
                if($value->transaction_id == 'activate_from_admin') {
                    $testSeriesId = $value->test_series_id;
                    $testseriesStartDate = $value->paid_date;
                    $testseriesEndDate = $value->expiry_date;
                    $transactionBatchData['test_series_id'] = $value->test_series_id;
                    $transactionBatchData['expiry_date'] = $value->expiry_date;
                    $transactionBatchData['paid_amount'] = $value->paid_amount;
                } else {
                    array_push($testSeries, $value->test_series_id); 
                }
            }
        }

        if($studentsData->category_id == 1) {
            $batchData = $this->batchModel->whereNotIn('id', $batch)->where('is_active', 1)->where('end_date', '>', $now_date)->get();
        } else {
            $batchData = $this->batchModel->whereNotIn('id', $batch)->where('cat_id', $studentsData->category_id)->where('is_active', 1)->where('end_date', '>', $now_date)->get();
        }

        return view('admin.pages.student.edit', compact(['categories', 'classType', 'studentsData', 'degreeType', 'tradeType', 'batchData', 'batchId', 'batchStartDate', 'batchEndDate','testseries','testSeriesId','transactionData','transactionBatchData','allBatchs','testSeriesTransactionData']));
    }

    /** Student Status change method.
     *
     * @param $req
     *
     * @return json
     */
    public function status(Request $req)
    {
        try {
            $status = base64_decode($req->status);
            $id = base64_decode($req->sid);
            if ($status == 1) {
                $status = 0;
            } else {
                $status = 1;
            }
            $success = $this->model->where('id', $id)->update(['isactive' => $status]);
            return response()->json(['success' => true, 'result' => $success], 200);
        } catch (Exception $ex) {
            return response()->json(['success' => false, 'result' => []], 201);
        }
    }
    /** Student delete change method.
     *
     * @param $req
     *
     * @return json
     */
    public function delete(Request $req)
    {
        try {
            $response = [];
            if ($req->post()) {
                $id = base64_decode($req->id);
                $this->model->where('id', $id)->delete();
                $response = array('status' => 200, 'message' => 'success', 'result' => []);
                return response()->json(['success' => true, 'result' => $response], 200);
            }
        } catch (Exception $ex) {
            return response()->json(['success' => false, 'result' => []], 201);
        }
    }
    /** Student get batch days method.
     *
     * @param $req
     *
     * @return json
     */
    public function getBatchDays(Request $req)
    {
        try {
            $response = [];
            if ($req->post()) {
                $id = $req->batch_id;
                $eid = $req->edit_id;
                $date = new DateTime();
                $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                $now_date = $date->format('Y-m-d');
                $batch = $this->batchModel->where('is_active', 1)->where('id', $id)->first();
                $startDate = $batch->start_date;
                $endDate = $batch->end_date;
                $sto = Carbon::createFromFormat('Y-m-d', $now_date);
                $sfrom = Carbon::createFromFormat('Y-m-d', $batch->start_date);
                $start = $sto->diffInDays($sfrom);
                if($now_date > $batch->start_date) {
                    $start = '-'.$start;
                }
                $startMin = $start;
                $endMin = $start;
                $eto = Carbon::createFromFormat('Y-m-d', $now_date);
                $efrom = Carbon::createFromFormat('Y-m-d', $batch->end_date);
                $end = $eto->diffInDays($efrom);
                if($now_date > $batch->end_date) {
                    $end = '-'.$end;
                }
                $startMax = $end;
                $endMax = $end;
                $paid_type = $batch->paid_type;
                $transactionData = Transaction::where('student_id', $eid)->where('batch_id', $id)->where('transaction_id', 'activate_from_admin')->get();
                $start_date = '';
                $end_date = '';
                if($transactionData->count() > 0) {
                    $start_date = date('d-m-Y', strtotime($transactionData[0]->paid_date));
                    $end_date = date('d-m-Y', strtotime($transactionData[0]->expiry_date));
                    // $smto = Carbon::createFromFormat('Y-m-d', $transactionData[0]->paid_date);
                    // $smfrom = Carbon::createFromFormat('Y-m-d', $batch->end_date);
                    // $smdate = $smto->diffInDays($smfrom);
                    $startMax = $end_date;
                    // $emto = Carbon::createFromFormat('Y-m-d', $transactionData[0]->paid_date);
                    // $emfrom = Carbon::createFromFormat('Y-m-d', $transactionData[0]->expiry_date);
                    // $emdate = $emto->diffInDays($emfrom);
                    $endMin = $start_date;
                } else {
                    if($paid_type == 0) {
                        $end_date = date('d-m-Y', strtotime($batch->end_date));
                    }
                }
                $response = array('status' => 200, 'message' => 'success', 'result' => [], 'startMin'=>$startMin, 'endMin'=>$endMin, 'startMax'=>$startMax, 'endMax'=>$endMax, 'start_date'=>$start_date, 'end_date'=>$end_date, 'paid_type' => $paid_type);
                return response()->json(['success' => true, 'result' => $response], 200);
            }
        } catch (Exception $ex) {
            return response()->json(['success' => false, 'result' => []], 201);
        }
    }

    /** Student get test series days method.
     *
     * @param $req
     *
     * @return json
     */
    public function getTestdays(Request $req)
    {
        try {
            $response = [];
            if ($req->post()) {
                $id = $req->test_series_id;
                $eid = $req->edit_id;
                $date = new DateTime();
                $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                $now_date = $date->format('Y-m-d');
                $testseries = $this->testseriesModel->where('is_active', 1)->where('id', $id)->first();
                $startDate = $testseries->start_date;
                $endDate = $testseries->validity;
                $sto = \Carbon\Carbon::createFromFormat('Y-m-d', $now_date);
                $sfrom = \Carbon\Carbon::createFromFormat('Y-m-d', $testseries->start_date);
                $start = $sto->diffInDays($sfrom);
                if($now_date > $testseries->start_date) {
                    $start = '-'.$start;
                }
                $startMin = $start;
                $endMin = $start;
                $eto = \Carbon\Carbon::createFromFormat('Y-m-d', $now_date);
                $efrom = \Carbon\Carbon::createFromFormat('Y-m-d', $testseries->validity);
                $end = $eto->diffInDays($efrom);
                if($now_date > $testseries->validity) {
                    $end = '-'.$end;
                }
                $startMax = $end;
                $endMax = $end;
                $paid_type = $testseries->paid_type;
                $transactionData = Transaction::where('student_id', $eid)->where('test_series_id', $id)->where('transaction_id', 'activate_from_admin')->get();
                $start_date = '';
                $end_date = '';
                if($transactionData->count() > 0) {
                    $start_date = date('d-m-Y', strtotime($transactionData[0]->paid_date));
                    $end_date = date('d-m-Y', strtotime($transactionData[0]->expiry_date));
                    $startMax = $end_date;
                    $endMin = $start_date;
                } else {
                    if($paid_type == 0) {
                        $end_date = date('d-m-Y', strtotime($testseries->validity));
                    }
                }
                $response = array('status' => 200, 'message' => 'success', 'result' => [], 'startMin'=>$startMin, 'endMin'=>$endMin, 'startMax'=>$startMax, 'endMax'=>$endMax, 'start_date'=>$start_date, 'end_date'=>$end_date, 'paid_type' => $paid_type);
                return response()->json(['success' => true, 'result' => $response], 200);
            }
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['success' => false, 'result' => []], 201);
        }
    }
}

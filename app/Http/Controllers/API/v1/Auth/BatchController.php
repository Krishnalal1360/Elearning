<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB, Hash, Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Tymon\JWTAuth\Exceptions\JWTException;
use Image;
use Exception;
use App\Library\ApiHelpers;
use App\Models\Category;
use App\Models\Batch;
use App\Models\Transaction;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;
use App\Models\SitePaymentType;
use App\Models\BatchPaymentType;

class BatchController extends Controller
{
    use ApiHelpers;
    protected $from_mail;
    protected $company_name;
    protected $smsRepository;

    public function __construct(SmsRepository $smsRepository)
    {
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
        $this->smsRepository = $smsRepository;
    }
    /**
     * BatchController batch list method.
     *
     */
    public function list()
    {
        if (Auth::check()) {
            $success = [];
            $batch = [];
            if (Auth::user()->category_id == 1) {
                $getcatName = Category::where('id', Auth::user()->category_id)->where('is_active', 1)->first();
                //1=>paid, 0=>free batch paid
                //$batch = Batch::where('is_active', 1)->where('validity_status', 1)->get();
                $batch = Batch::where('is_active', 1)->where('validity_status', 1)->orderBy('created_at', 'desc')->get();
                foreach ($batch as $batchs => $bat) {
                    $batch[$batchs]['batch_id'] = $bat->id ?? '';
                    $batch[$batchs]['batch_name'] = $bat->batch_name ?? '';
                    $batch[$batchs]['batch_image_url'] = $bat->batch_picture ?? '';
                    $batch[$batchs]['batch_price'] = $bat->batch_price ?? '';
                    $batch[$batchs]['batch_discount_price'] = $bat->batch_discount_price ?? '';

                    switch ($bat->paid_type) {
                        case 1:
                            $batch[$batchs]['paid_type'] = $bat->paid_type ?? '';
                            $batch[$batchs]['paid_type_name'] = 'paid' ?? '';
                            break;
                        case 0:
                            $batch[$batchs]['paid_type'] = $bat->paid_type ?? '';
                            $batch[$batchs]['paid_type_name'] = 'free' ?? '';
                            break;
                    }
                }
                $success['batches'] = $batch;
                $success['cat_name'] = $getcatName->name ?? '';
                return $this->onSuccess($success, 'Get batch list Successfully', 200);
            } else {
                $getcatName = Category::where('id', Auth::user()->category_id)->where('is_active', 1)->first();
                //1=>paid, 0=>free batch paid
                $batch = Batch::where('cat_id', Auth::user()->category_id)->where('is_active', 1)->where('validity_status', 1)->get();
                // $batch = Transaction::with('getStudentApi' , 'getBatchApi')
                //             ->where('student_id', Auth::user()->id)
                //             ->where('product_type',1)
                //             ->where('is_validity', 1)
                //             ->get();

                
                foreach ($batch as $batchs => $bat) {
                    $batch[$batchs]['batch_id'] = $bat->id ?? '';
                    $batch[$batchs]['batch_name'] = $bat->batch_name ?? '';
                    $batch[$batchs]['batch_image_url'] = $bat->batch_picture ?? '';
                    $batch[$batchs]['batch_price'] = $bat->batch_price ?? '';
                    $batch[$batchs]['batch_discount_price'] = $bat->batch_discount_price ?? '';

                    switch ($bat->paid_type) {
                        case 1:
                            $batch[$batchs]['paid_type'] = $bat->paid_type ?? '';
                            $batch[$batchs]['paid_type_name'] = 'paid' ?? '';
                            break;
                        case 0:
                            $batch[$batchs]['paid_type'] = $bat->paid_type ?? '';
                            $batch[$batchs]['paid_type_name'] = 'free' ?? '';
                            break;
                    }
                }
                $success['batches'] = $batch;
                $success['cat_name'] = $getcatName->name ?? '';
                return $this->onSuccess($success, 'Get batch list Successfully', 200);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * BatchController batch details method.
     *
     */
    public function details(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'batch_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $studentSuject = [];
            $studentTrans = [];
            // $batchDetails = Batch::where('id', $request->batch_id)->where('cat_id', Auth::user()->category_id)->where('is_active', 1)->where('validity_status', 1)->first();
            $batchDetails = Batch::where('id', $request->batch_id)->where('is_active', 1)->where('validity_status', 1)->first();
            $getcatName = $batchDetails->getCategoryApi()->select('name', 'id')->first();
            $subjects = $batchDetails->getSubjectApi()->select('subject_name', 'id')->get();
            // $checkSubcription = Transaction::where('student_id', Auth::user()->id)->where('batch_id', $request->batch_id)->where('category_id', $batchDetails->cat_id)->orderby('id', 'DESC')->first();
            $checkSubcription = Transaction::where('student_id', Auth::user()->id)->where('batch_id', $request->batch_id)->orderby('id', 'DESC')->first();
            //dd($checkSubcription );
            // $freesubScription = Transaction::where('student_id', Auth::user()->id)->where('batch_id', $request->batch_id)->where('category_id', $batchDetails->cat_id)->where('paid_type', 0)->orderby('id', 'DESC')->first();
            // $paidSubScription = Transaction::where('student_id', Auth::user()->id)->where('batch_id', $request->batch_id)->where('category_id', $batchDetails->cat_id)->where('paid_type', 1)->orderby('id', 'DESC')->first();
            foreach ($subjects as $subject => $val) {
                $studentSuject[$subject]['subject_id'] = $val->id ?? '';
                $studentSuject[$subject]['subject_name'] = $val->subject_name ?? '';
                $studentSuject[$subject]['subject_class_count'] = $val->getClassApi()->count() ?? '';
            }
            //   transaction_batch_buy_status = 0->batch not subscribe 
            //1->subcribe //batch type paid = 1
            //2->subcribe //batch type paid = 0
            if ($batchDetails) {
                if ($checkSubcription) {
                    $typename = SitePaymentType::where('id', $checkSubcription->subscription_mode)->first();
                    if ($checkSubcription->paid_type == 1) {
                        $studentTrans['transaction_batch_buy_status'] = 1;
                        $studentTrans['trans_batch_type'] = 'paid';
                        $studentTrans['expiry_date'] = date('d-M-y', strtotime($checkSubcription->expiry_date)) ?? '';
                        if ($checkSubcription->subscription_type == 1) {
                            $studentTrans['subscription_type_id'] = 1;
                            $studentTrans['subscription_type'] = 'monthly';
                        }
                        if ($checkSubcription->subscription_type == 2) {
                            $studentTrans['subscription_type_id'] = 2;
                            $studentTrans['subscription_type'] = 'half_yearly';
                        }
                        if ($checkSubcription->subscription_type == 3) {
                            $studentTrans['subscription_type_id'] = 3;
                            $studentTrans['subscription_type'] = 'yearly';
                        }
                        $studentTrans['subscription_mode'] = $typename->name??'';
                        $studentTrans['subscription_mode_id'] = $typename->id??'';
                        if ($checkSubcription->is_validity == 1) {
                            $studentTrans['batch_expiry_status'] = 'active';
                        } else {
                            $studentTrans['batch_expiry_status'] = 'inactive';
                        }
                    } else {
                        //dd('h');
                        $studentTrans['transaction_batch_buy_status'] = 2;
                        $studentTrans['trans_batch_type'] = 'free';
                        $studentTrans['expiry_date'] = '';
                        $studentTrans['batch_expiry_status'] = '';
                        $studentTrans['subscription_type_id'] = null;
                        $studentTrans['subscription_type'] = '';
                        $studentTrans['subscription_mode'] = '';
                        $studentTrans['subscription_mode_id'] = null;
                    }
                } else {
                    //dd('hfsdf');
                    if ($batchDetails->paid_type == 1) {
                        $studentTrans['trans_batch_type'] = 'paid';
                    } else {
                        $studentTrans['trans_batch_type'] = 'free';
                    }
                    $studentTrans['transaction_batch_buy_status'] = 0;
                    $studentTrans['expiry_date'] = '';
                    $studentTrans['batch_expiry_status'] = '';
                    $studentTrans['subscription_type_id'] = null;
                    $studentTrans['subscription_type'] = '';
                    $studentTrans['subscription_mode'] = '';
                    $studentTrans['subscription_mode_id'] = null;
                }
                $success['batch'] = $batchDetails ?? '';
                $success['batch']['batch_image_url'] = $batchDetails->batch_picture ?? '';
                $success['subject'] = $studentSuject ?? '';
                $success['cat_name'] = $getcatName ?? '';
                $success['subcription_details'] = $studentTrans ?? '';
                return $this->onSuccess($success, 'Get batch details Successfully', 200);
            } else {
                return $this->sendError('batch details not found.', ['error' => 'batch details not found'], 400);
            }


            // if ($batchDetails) {
            //     if ($batchDetails->paid_type == 1) {
            //         $studentTrans['paid_type_status'] = 'paid';
            //         if ($paidSubScription) {
            //             $studentTrans['subscribe_status'] = true;
            //             $studentTrans['expiry_date'] = date('d-M-y', strtotime($paidSubScription->expiry_date)) ?? '';
            //         } else {
            //             $studentTrans['subscribe_status'] = false;
            //         }
            //     } else {
            //         $studentTrans['paid_type_status'] = 'free';
            //         if ($freesubScription) {
            //             $studentTrans['subscribe_status'] = true;
            //         } else {
            //             $studentTrans['subscribe_status'] = false;
            //             $studentTrans['expiry_date'] = '';
            //         }
            //     }
            // }



            // if($Details){   
            //     if($Details->paid_type==1){
            //         $studentTrans['paid']['trans_id']= $Details->id;
            //         $studentTrans['paid']['student_id ']= $Details->id;
            //         $studentTrans['paid']['category_id ']= $Details->category_id ;
            //         $studentTrans['paid']['paid_type']= $Details->paid_type;
            //         $studentTrans['paid']['paid_type_status']= true;
            //         $studentTrans['paid']['paid_amount']= $Details->paid_amount;
            //         $studentTrans['paid']['transaction_id']= $Details->transaction_id;
            //         $studentTrans['paid']['paid_date']= date('d-M-y', strtotime($Details->paid_date));
            //         $studentTrans['paid']['expiry_date']= date('d-M-y', strtotime($Details->expiry_date));
            //         $studentTrans['paid']['product_type']= $Details->product_type;
            //         if($Details->product_type == 1){
            //         $studentTrans['paid']['product_type_name']= 'batch';
            //         }else{
            //         $studentTrans['paid']['product_type_name']= 'test series'; 
            //         }
            //         $studentTrans['paid']['batch_id']= $Details->batch_id;
            //         $studentTrans['paid']['is_validity']= $Details->is_validity;
            //         $studentTrans['paid']['subscription_type']= $Details->subscription_type;
            //         $studentTrans['paid']['subscription_mode']= $Details->subscription_mode;
            //     }else{
            //         $studentTrans['free']['trans_id']= $Details->id;
            //         $studentTrans['free']['student_id ']= $Details->id;
            //         $studentTrans['free']['category_id ']= $Details->category_id ;
            //         $studentTrans['free']['paid_type']= $Details->paid_type;
            //         $studentTrans['free']['paid_type_status']= false;
            //         $studentTrans['free']['paid_amount']= $Details->paid_amount;
            //         $studentTrans['free']['transaction_id']= '';
            //         $studentTrans['free']['paid_date']= date('d-M-y', strtotime($Details->paid_date));;
            //         $studentTrans['free']['expiry_date']= '';
            //         $studentTrans['free']['product_type']= $Details->product_type;
            //         if($Details->product_type == 1){
            //         $studentTrans['free']['product_type_name']= 'batch';
            //         }else{
            //         $studentTrans['free']['product_type_name']= 'test series'; 
            //         }
            //         $studentTrans['free']['batch_id']= $Details->batch_id;
            //         $studentTrans['free']['is_validity']= $Details->is_validity;
            //         $studentTrans['free']['subscription_type']= '';
            //         $studentTrans['free']['subscription_mode']= '';
            //     }
            // }


        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }

    /**
     * BatchController subcribe batch list method.
     *
     */
    public function subcribeBatch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'batch_type' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $batchsList = [];
            $batch = [];
            if (Auth::user()->category_id || Auth::user()->category_id == 0) {

                // $getcatName = Category::where('id', Auth::user()->category_id)->where('is_active', 1)->first();
                
                if(Auth::user()->category_id == 0 ){
                    $getcatName = Category::where('id', Auth::user()->category_id)->where('is_active', 1)->first();
                }else{
                    $getcatName = Transaction::where('student_id', Auth::user()->id)
                        ->where('product_type', 1)
                        ->where('is_validity', 1)
                        ->orderBy('id', 'DESC')
                        ->first();
                }  

                //1=>paid, 0=>free batch paid 2  all type batch
                switch ($request->batch_type) {
                    case 1:
                        $batch = Transaction::where('student_id', Auth::user()->id)->where('paid_type', 1)->where('product_type', 1)->where('is_validity', 1)->orderBy('id', 'DESC')->groupBy('batch_id')
                            ->with(['getBatchApi' => function ($query) {
                                $query->select('batchs.*');
                            }])->get();
                        // $batch = Batch::where('batchs.cat_id', Auth::user()->category_id)->where('batchs.is_active', 1)->where('batchs.validity_status', 1)
                        //     ->where('batchs.paid_type', 1)
                        //     ->join('transactions', 'transactions.batch_id', '=', 'batchs.id')
                        //     ->where('transactions.student_id', Auth::user()->id)
                        //     ->where('transactions.paid_type', 1)
                        //     ->where('transactions.is_validity', 1)
                        //     ->get();
                        //  dd($batch);
                        break;
                    case 0:
                        $batch = Transaction::where('student_id', Auth::user()->id)->where('paid_type', 0)->where('product_type', 1)->where('is_validity', 1)->orderBy('id', 'DESC')->groupBy('batch_id')
                            ->with(['getBatchApi' => function ($query) {
                                $query->select('batchs.*');
                            }])->get();


                        break;
                    case 2:
                        $batch = Transaction::where('student_id', Auth::user()->id)->where('product_type', 1)->where('is_validity', 1)->orderBy('id', 'DESC')->groupBy('batch_id')
                            ->with(['getBatchApi' => function ($query) {
                                $query->select('batchs.*');
                            }])->get();
                        break;
                }
                if ($batch->count() > 0) {
                    foreach ($batch as $batchs => $bat) {
                        $batchsList[$batchs]['batch_id'] = $bat->getBatchApi->id ?? 0;
                        $batchsList[$batchs]['batch_name'] = $bat->getBatchApi->batch_name ?? '';
                        $batchsList[$batchs]['batch_desc'] = $bat->getBatchApi->batch_desc ?? '';
                        $batchsList[$batchs]['batch_image_url'] = $bat->getBatchApi->batch_picture ?? '';
                        $batchsList[$batchs]['batch_price'] = $bat->getBatchApi->batch_price ?? '';
                        $batchsList[$batchs]['batch_discount_price'] = $bat->getBatchApi->batch_discount_price ?? '';
                        if ($bat->paid_type == 1) {

                            $batchsList[$batchs]['paid_type'] = $bat->paid_type ?? '';
                            $batchsList[$batchs]['paid_type_name'] = 'paid' ?? '';
                            $batchsList[$batchs]['paid_date'] = $bat->paid_date ?? '';
                            $batchsList[$batchs]['expiry_date'] = date('d-M-y', strtotime($bat->expiry_date)) ?? '';
                            if ($bat->subscription_type == 1) {
                                $batchsList[$batchs]['subscription_type_id'] = 1;
                                $batchsList[$batchs]['subscription_type'] = 'monthly';
                            }
                            if ($bat->subscription_type == 2) {
                                $batchsList[$batchs]['subscription_type_id'] = 2;
                                $batchsList[$batchs]['subscription_type'] = 'half_yearly';
                            }
                            if ($bat->subscription_type == 3) {
                                $batchsList[$batchs]['subscription_type_id'] = 3;
                                $batchsList[$batchs]['subscription_type'] = 'yearly';
                            }
                            if ($bat->is_validity == 1) {
                                $batchsList[$batchs]['batch_expiry_status'] = 'active';
                            } else {
                                $batchsList[$batchs]['batch_expiry_status'] = 'inactive';
                            }
                        } else {
                            $batchsList[$batchs]['paid_type'] = $bat->paid_type ?? '';
                            $batchsList[$batchs]['paid_type_name'] = 'free' ?? '';
                            $batchsList[$batchs]['paid_date'] = date('d-m-Y', strtotime($bat->paid_date))  ?? '';
                            $batchsList[$batchs]['expiry_date'] = '';
                            $batchsList[$batchs]['batch_expiry_status'] = '';
                            $batchsList[$batchs]['subscription_type_id'] = '';
                            $batchsList[$batchs]['subscription_type'] = '';
                        }
                    }
                    $success['subscribe_batches'] = $batchsList;
                    $success['cat_name'] = $getcatName->name ?? '';
                    return $this->onSuccess($success, 'Get subscribe batch list Successfully', 200);
                } else {
                    return $this->sendError('batch not found.', ['error' => 'batch not found'], 400);
                }
            } else {
                return $this->sendError('add category in your profile', ['error' => 'add category in your profile'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

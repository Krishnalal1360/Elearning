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
use App\Models\Transaction;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;
use App\Jobs\Transaction as TransactionJob;
use App\Models\Notification;
use App\Models\TestSeries;
use App\Models\Batch;
use Razorpay\Api\Api;
use App\Models\SitePayment;
use App\Models\PaymentMethod;

class TransactionController extends Controller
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
     * TransactionController paymentPaid method.
     *
     */
    public function paymentPaid(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'paid_type' => 'required',
            'paid_amount' => 'required',
            'transaction_id' => 'required',
            'paid_date' => 'required',
            'product_type' => 'required',
            'batch_id' => 'required',
            'test_series_id' => 'required',
            'subscription_type' => 'required',
            'subscription_mode' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine = [];
            $input = $request->all();
            $expDate = 0;
            $subscription_type = $input['subscription_type'];
            $date = 0;
            if ($input['paid_type'] == 1) {
                if($subscription_type !=0){
                    switch ($subscription_type) {
                        case 1:
                            $date = 1;
                            $calculateDte = strtotime("+$date months", strtotime(date('Y-m-d h:i:s')));
                            $expDate = date('Y-m-d', strtotime("-1days", $calculateDte));
                            break;
                        case 2:
                            $date = 6;
                            $calculateDte = strtotime("+$date months", strtotime(date('Y-m-d h:i:s')));
                            $expDate = date('Y-m-d', strtotime("-1days", $calculateDte));
                            break;
                        case 3:
                            $date = 12;
                            $calculateDte = strtotime("+$date months", strtotime(date('Y-m-d h:i:s')));
                            $expDate = date('Y-m-d', strtotime("-1days", $calculateDte));
                            break;
                        default:
                            $expDate = 0;
                            break;
                    }
                }else{
                    $expDate=0; 
                }
            }
            //dd(date('Y-m-d h:i:s'));
            $combine['student_id'] = Auth::user()->id;
            $combine['paid_type'] = $input['paid_type'];
            $combine['paid_amount'] = $input['paid_amount'];
            $combine['transaction_id'] = $input['transaction_id'];
            $combine['paid_date'] =  date('Y-m-d', strtotime(date('Y-m-d h:i:s')));
            $combine['product_type'] = $input['product_type'];
            if (isset($input['batch_id'])) {
                $batch = Batch::where('id',$input['batch_id'])->where('is_active', 1)->where('validity_status', 1)->first();
                $combine['batch_id'] = $input['batch_id'];
                if($batch){
                    $combine['category_id'] = $batch->cat_id;
                }else{
                    $combine['category_id'] = 0;
                } 
                $combine['expiry_date'] = $expDate;
            }
            if (isset($input['test_series_id'])) {
                $testDetails = TestSeries::where('id',$input['test_series_id'])->where('is_active', 1)->where('validity_status', 1)->first();
                $combine['test_series_id'] = $input['test_series_id'];
                if($testDetails){
                    $combine['category_id'] = $testDetails->category_id;
                    $combine['expiry_date'] = $testDetails->validity;
                }else{
                    $combine['category_id'] = 0;
                }  
                
            }         
            
            $combine['subscription_type'] = $input['subscription_type'];
            $combine['subscription_mode'] = $input['subscription_mode'];
            $combine['is_validity'] = 1;
            $create = Transaction::create($combine);
            //dd($create->is_validity);
            $batch = Batch::where('id', $create->batch_id)->where('is_active', 1)->where('validity_status', 1)->first();
            $testDetails = TestSeries::where('id', $create->test_series_id)->where('is_active', 1)->where('validity_status', 1)->first();
            $notification['user_id'] = Auth::user()->id;
            $notification['type'] = 2;
            if ($batch) {
                if (isset($input['batch_id'])) {
                    $notification['product_type_id'] = $create->batch_id;
                    $notification['product_type'] = 1;
                    $notification['message'] = 'You have successfully subscribe ' . $batch->batch_name . ' Today!';
                }
            }
            if ($testDetails) {
                if (isset($input['test_series_id'])) {
                    $notification['product_type_id'] = $create->test_series_id;
                    $notification['product_type'] = 2;
                    $notification['message'] = 'You have successfully subscribe ' . $testDetails->test_series_name . ' Today!';
                }
            }
            $notification['created_at'] = date('Y-m-d H:i:s');
            $notification['updated_at'] = date('Y-m-d H:i:s');
            Notification::create($notification);
            if ($create->paid_type == 1) {
                $job = TransactionJob::dispatch($create->id)
                    ->onQueue('validity_status');
            }
            if ($create) {
                return $this->onSuccess('payment Successfully', 'payment Successfully', 200);
            } else {
                return $this->sendError('payment failed.', ['error' => 'payment failed'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * TransactionController paymentFree method.
     *
     */
    public function paymentFree(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paid_type' => 'required',
            'paid_date' => 'required',
            'product_type' => 'required',
            'batch_id' => 'required',
            'test_series_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine = [];
            $input = $request->all();
            $combine['student_id'] = Auth::user()->id;
            $combine['paid_type'] = $input['paid_type'];
            $combine['transaction_id'] = Str::random(10);
            $combine['paid_date'] =  date('Y-m-d', strtotime(date('Y-m-d h:i:s')));
            $combine['product_type'] = $input['product_type'];
            if (isset($input['batch_id'])) {
                $batch = Batch::where('id',$input['batch_id'])->where('is_active', 1)->where('validity_status', 1)->first();
                $combine['batch_id'] = $input['batch_id'];
                if($batch){
                    $combine['category_id'] = $batch->cat_id;
                }else{
                    $combine['category_id'] = 0;
                } 
            }
            if (isset($input['test_series_id'])) {
                $testDetails = TestSeries::where('id',$input['test_series_id'])->where('is_active', 1)->where('validity_status', 1)->first();
                $combine['test_series_id'] = $input['test_series_id'];
                if($testDetails){
                    $combine['category_id'] = $testDetails->category_id;
                }else{
                    $combine['category_id'] = 0;
                }           
            }
            $combine['is_validity'] = 1;
            $create = Transaction::create($combine);
            if ($create) {
                return $this->onSuccess('free payment Successfully', 'free payment Successfully', 200);
            } else {
                return $this->sendError('free payment failed.', ['error' => 'free payment failed'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    public function orderDetails(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'emi' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {

            $paymentMethod = PaymentMethod::where('name', 'Razor Pay')->where('is_active', 1)->first();

            if ($paymentMethod != '') {

                $paymentKeys = SitePayment::where('pmid', $paymentMethod->id)->where('key', 'public_key_test')->first()->value;

                $paymentSecretKeys = SitePayment::where('pmid', $paymentMethod->id)->where('key', 'secret_key_test')->first()->value;

                $api = new Api($paymentKeys, $paymentSecretKeys);
                if (strpos($request->emi, ".") !== false) {
                    $amount = $request->emi;
                    $amount1 = str_replace(".", "", $amount);
                    if (strpos($amount1, ",") !== false) {
                        $amount1 = str_replace(",", "", $amount1);
                    }
                } else {
                    if (strpos($request->emi, ",") !== false) {
                        $amo = str_replace(",", "", $request->emi);
                    } else {
                        $amo = $request->emi;
                    }
                    $amountintegr = (int)$amo;
                    $amount = $amountintegr * 100;
                    $amount1 = $amountintegr * 100;
                }
                $result = $api->order->create(array('receipt' => 'rcpt_emi_id', 'amount' => (int)$amount1, 'currency' => 'INR'));
                $success = array();
                $amount = $result->amount * 100;

                if ($result) {
                    $status_code = 1;
                    $isValidSession = 1;
                    $success['id'] = $result->id ?? '';
                    $success['entity'] = $result->entity ?? '';
                    $success['amount'] = $amount ?? '';
                    $success['amount_paid'] = $result->amount_paid ?? '';
                    $success['amount_due'] = $result->amount_due ?? '';
                    $success['currency'] = $result->currency ?? '';
                    $success['receipt'] = $result->receipt ?? '';
                    $success['offer_id'] = $result->offer_id ?? '';
                    $success['status'] = $result->status ?? '';
                    $success['attempts'] = $result->attempts ?? '';
                    $success['created_at'] = $result->created_at ?? '';

                    return $this->onSuccess($success, 'get oder details Successfully', 200);
                } else {
                    return $this->sendError('no order data found.', ['error' => 'no order data found'], 400);
                }
            } else {
                return $this->sendError('Payment Method Is Not Active.', ['error' => 'Payment Method Is Not Active'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    public function razorpayKeyValue()
    {
        $status_code = 0;
        $success = [];
        if (Auth::check()) {
            try {
                $razorKey = SitePayment::all();
                $success['key_value'] = $razorKey ?? '';
                return $this->onSuccess($success, 'razorpay key data found', 200);
            } catch (Exception $e) {
                return $this->sendError('razorpay key data not found.', ['error' => 'razorpay key data not found'], 401);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

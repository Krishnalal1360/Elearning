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
use App\Models\Batch;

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
            // 'transaction_id' => 'required',
            'paid_date' => 'required',
            'product_type' => 'required',
            //'batch_id' => 'required',
            // 'test_series_id' => 'required',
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
            $subscription_type = 0;
            $subscription_type = $input['subscription_type'];
            $date = 0;
            if ($input['paid_type'] == 1) {
                switch ($subscription_type) {
                    case 1:
                        $date = 1;
                        $calculateDte = strtotime("+$date months", strtotime($input['paid_date']));
                        $expDate = date('Y-m-d', strtotime("-1days", $calculateDte));
                        break;
                    case 2:
                        $date = 6;
                        $calculateDte = strtotime("+$date months", strtotime($input['paid_date']));
                        $expDate = date('Y-m-d', strtotime("-1days", $calculateDte));
                        break;
                    case 3:
                        $date = 12;
                        $calculateDte = strtotime("+$date months", strtotime($input['paid_date']));
                        $expDate = date('Y-m-d', strtotime("-1days", $calculateDte));
                        break;
                    default:
                        $expDate = 0;
                        break;
                }
            }
            //dd($input['paid_date']);
            $combine['student_id'] = Auth::user()->id;
            $combine['category_id'] = Auth::user()->category_id;
            $combine['paid_type'] = $input['paid_type'];
            $combine['paid_amount'] = $input['paid_amount'];
            if ($input['paid_type'] == 1) {
                $combine['transaction_id'] = $input['transaction_id'];
            }
            $combine['paid_date'] =  date('Y-m-d', strtotime($input['paid_date']));
            $combine['expiry_date'] = $expDate;
            $combine['product_type'] = $input['product_type'];
            if (isset($input['batch_id'])) {
                $combine['batch_id'] = $input['batch_id'];
            }
            if (isset($input['test_series_id'])) {
                $combine['test_series_id'] = $input['test_series_id'];
            }
            //  $combine['test_series_id'] = $input['test_series_id'];
            $combine['is_validity'] = 1;
            $combine['subscription_type'] = $input['subscription_type'];
            $combine['subscription_mode'] = $input['subscription_mode'];
            $create = Transaction::create($combine);
            $batch=Batch::where('id',$create->batch_id)->where('is_active',1)->where('validity_status',1)->first();
            $testDetails = TestSeries::where('id', $create->test_series_id)->where('is_active', 1)->where('validity_status', 1)->first();
            $notification['user_id '] = Auth::user()->id;
            $notification['type'] = 1;
            if (isset($input['batch_id'])) {
                $notification['product_type_id'] = $create->batch_id;
                $notification['product_type'] = 1;
                $notification['message'] = 'You have  successfully subscribe'.''. $batch->batch_name . ' Today!';
            }
            if (isset($input['test_series_id'])) {
                $notification['product_type_id'] = $create->test_series_id;
                $notification['product_type'] = 2;
                $notification['message'] = 'You have  successfully subscribe' . $testDetails->test_series_name . ' Today!';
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
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $combine = [];
            $input = $request->all();
            $combine['student_id'] = Auth::user()->id;
            $combine['category_id'] = Auth::user()->category_id;
            $combine['paid_type'] = $input['paid_type'];
            $combine['transaction_id'] = Str::random(10);
            $combine['paid_date'] =  date('Y-m-d', strtotime($input['paid_date']));
            $combine['product_type'] = $input['product_type'];
            $combine['batch_id'] = $input['batch_id'];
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
}

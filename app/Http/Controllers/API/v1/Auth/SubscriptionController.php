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
use App\Models\SitePaymentType;
use App\Models\BatchPaymentType;
use App\Models\Batch;
use App\Models\Classs;
use App\Models\StudyMetarial;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;

class SubscriptionController extends Controller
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
     * SubscriptionController subcription list method.
     *
     */
    public function list(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'batch_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $data = [];
            $annual = [];
            $batchName = Batch::where('id', $request->batch_id)->where('cat_id', Auth::user()->category_id)->where('is_active', 1)->where('validity_status', 1)->first();
            if ($batchName) {
                $payments = BatchPaymentType::where('batch_id', $request->batch_id)->get();
                if ($payments->count() > 0) {
                    foreach ($payments as $paymentType => $payment) {
                        $classLink = Classs::where('batch_id', $request->batch_id)->where('is_active', 1)->get();
                        $classlnkcount=$classLink->count();
                        $classVideoLink = StudyMetarial::where('batch_id', $request->batch_id)->where('category_id', Auth::user()->category_id)->where('is_active', 1)->count();
                        $paymentTypeName = SitePaymentType::where('id', $payment->site_payment_type_id)->first();
                       
                            $data[$batchName->batch_name][$paymentType]['monthly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['monthly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['monthly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['monthly']['price'] = $payment->monthly;
                            $data[$batchName->batch_name][$paymentType]['monthly']['total_class'] = $classlnkcount;
                      
                            $data[$batchName->batch_name][$paymentType]['monthly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['monthly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['monthly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['monthly']['price'] = $payment->half_yearly;
                            $data[$batchName->batch_name][$paymentType]['monthly']['total_class'] = $classlnkcount;
                        
                            $data[$batchName->batch_name][$paymentType]['monthly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['monthly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['monthly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['monthly']['price'] = $payment->yearly;
                            $data[$batchName->batch_name][$paymentType]['monthly']['total_class'] = $classlnkcount;
                            
                            //half_yearly
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['price'] = $payment->monthly;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['total_class'] = $classlnkcount;
                      
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['price'] = $payment->half_yearly;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['total_class'] = $classlnkcount;
                        
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['price'] = $payment->yearly;
                            $data[$batchName->batch_name][$paymentType]['half_yearly']['total_class'] = $classlnkcount;
                            //yearly
                            $data[$batchName->batch_name][$paymentType]['yearly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['yearly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['yearly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['yearly']['price'] = $payment->monthly;
                            $data[$batchName->batch_name][$paymentType]['yearly']['total_class'] = $classlnkcount;
                      
                            $data[$batchName->batch_name][$paymentType]['yearly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['yearly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['yearly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['yearly']['price'] = $payment->half_yearly;
                            $data[$batchName->batch_name][$paymentType]['yearly']['total_class'] = $classlnkcount;
                        
                            $data[$batchName->batch_name][$paymentType]['yearly']['batch_payment_type_id'] = $payment->id;
                            $data[$batchName->batch_name][$paymentType]['yearly']['site_payment_type_id'] = $payment->site_payment_type_id;
                            $data[$batchName->batch_name][$paymentType]['yearly']['site_payment_type'] = $paymentTypeName->name;
                            $data[$batchName->batch_name][$paymentType]['yearly']['price'] = $payment->yearly;
                            $data[$batchName->batch_name][$paymentType]['yearly']['total_class'] = $classlnkcount;

                        
                    }
                    $success['subcriptions'] = $data ?? '';
                    return $this->onSuccess($success, 'Get subscription list Successfully', 200);
                } else {
                    return $this->sendError('batch payment type not found.', ['error' => 'batch payment type not found'], 400);
                }
            } else {
                return $this->sendError('batch not found.', ['error' => 'batch not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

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
            $halfyarly = [];
            $monthly = [];
            $batchName = Batch::where('id', $request->batch_id)->where('is_active', 1)->where('validity_status', 1)->first();
            if ($batchName) {
                $payments = BatchPaymentType::where('batch_id', $request->batch_id)->get();

                if ($payments->count() > 0) {
                    foreach ($payments as $paymentType => $payment) {
                        $classLink = Classs::where('batch_id', $request->batch_id)->where('is_active', 1)->get();
                        $classlnkcount = $classLink->count();
                        $classVideoLink = StudyMetarial::where('batch_id', $request->batch_id)->where('category_id', Auth::user()->category_id)->where('is_active', 1)->count();
                        $paymentTypeName = SitePaymentType::where('id', $payment->site_payment_type_id)->first();
                        if ($paymentTypeName->slug == 'live') {
                            $batchPaymnt = BatchPaymentType::where('site_payment_type_id', $paymentTypeName->id)->where('batch_id', $request->batch_id)->first();
                            $monthly[$paymentType]['batch_payment_type_id'] = $batchPaymnt->id ?? '';
                            $monthly[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $monthly[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $monthly[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $monthly[$paymentType]['price'] = $batchPaymnt->monthly ?? '';
                            $monthly[$paymentType]['monthly_promotional_text'] = $batchPaymnt->monthly_promotional_text ?? '';
                            $halfyarly[$paymentType]['batch_payment_type_id'] =  $batchPaymnt->id ?? '';
                            $halfyarly[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $halfyarly[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $halfyarly[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $halfyarly[$paymentType]['price'] = $batchPaymnt->half_yearly ?? '';
                            $halfyarly[$paymentType]['half_yearly_promotional_text'] = $batchPaymnt->half_yearly_promotional_text ?? '';
                            $annual[$paymentType]['batch_payment_type_id'] =  $batchPaymnt->id ?? '';
                            $annual[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $annual[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $annual[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $annual[$paymentType]['price'] = $batchPaymnt->yearly ?? '';
                            $annual[$paymentType]['yearly_promotional_text'] = $batchPaymnt->yearly_promotional_text ?? '';
                        }
                        if ($paymentTypeName->slug == 'live_video') {
                            $batchPaymnt = BatchPaymentType::where('site_payment_type_id', $paymentTypeName->id)->where('batch_id', $request->batch_id)->first();
                            $monthly[$paymentType]['batch_payment_type_id'] = $batchPaymnt->id ?? '';
                            $monthly[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $monthly[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $monthly[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $monthly[$paymentType]['price'] = $batchPaymnt->monthly ?? '';
                            $monthly[$paymentType]['monthly_promotional_text'] = $batchPaymnt->monthly_promotional_text ?? '';
                            $halfyarly[$paymentType]['batch_payment_type_id'] =  $batchPaymnt->id ?? '';
                            $halfyarly[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $halfyarly[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $halfyarly[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $halfyarly[$paymentType]['price'] = $batchPaymnt->half_yearly ?? '';
                            $halfyarly[$paymentType]['half_yearly_promotional_text'] = $batchPaymnt->half_yearly_promotional_text ?? '';
                            $annual[$paymentType]['batch_payment_type_id'] =  $batchPaymnt->id ?? '';
                            $annual[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $annual[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $annual[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $annual[$paymentType]['price'] = $batchPaymnt->yearly ?? '';
                            $annual[$paymentType]['yearly_promotional_text'] = $batchPaymnt->yearly_promotional_text ?? '';
                        }
                        if ($paymentTypeName->slug == 'video') {
                            $batchPaymnt = BatchPaymentType::where('site_payment_type_id', $paymentTypeName->id)->where('batch_id', $request->batch_id)->first();
                            $monthly[$paymentType]['batch_payment_type_id'] = $batchPaymnt->id ?? '';
                            $monthly[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $monthly[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $monthly[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $monthly[$paymentType]['price'] = $batchPaymnt->monthly ?? '';
                            $monthly[$paymentType]['monthly_promotional_text'] = $batchPaymnt->monthly_promotional_text ?? '';
                            $halfyarly[$paymentType]['batch_payment_type_id'] =  $batchPaymnt->id ?? '';
                            $halfyarly[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $halfyarly[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $halfyarly[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $halfyarly[$paymentType]['price'] = $batchPaymnt->half_yearly ?? '';
                            $halfyarly[$paymentType]['half_yearly_promotional_text'] = $batchPaymnt->half_yearly_promotional_text ?? '';
                            $annual[$paymentType]['batch_payment_type_id'] =  $batchPaymnt->id ?? '';
                            $annual[$paymentType]['site_payment_type_id'] = $batchPaymnt->site_payment_type_id ?? '';
                            $annual[$paymentType]['site_payment_type'] = $paymentTypeName->name ?? '';
                            $annual[$paymentType]['total_class'] = $classlnkcount ?? 0;
                            $annual[$paymentType]['price'] = $batchPaymnt->yearly ?? '';
                            $annual[$paymentType]['yearly_promotional_text'] = $batchPaymnt->yearly_promotional_text ?? '';
                        }
                    }
                    $success['subcriptions_monthly'] = $monthly ?? '';
                    $success['subcriptions_half_yearly'] = $halfyarly ?? '';
                    $success['subcriptions_annual'] = $annual ?? '';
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

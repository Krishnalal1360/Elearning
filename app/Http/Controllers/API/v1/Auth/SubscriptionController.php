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
    public function list()
    {
        if (Auth::check()) {
            $success = [];
            $monthly=[];
            $halfYearly=[];
            $annual=[];
            $paymentTypes = SitePaymentType::select('id', 'name', 'monthly', 'half_yearly', 'annual')->groupBy('name')->get();
            foreach($paymentTypes as $paymentType => $payment)
            {
                $monthly[$paymentType]['monthly']['id']= $payment->id?? '';
                $monthly[$paymentType]['monthly']['name']= $payment->name?? '';
                $monthly[$paymentType]['monthly']['monthly']= $payment->monthly?? '';
                $halfYearly[$paymentType]['half_yearly']['id']= $payment->id?? '';
                $halfYearly[$paymentType]['half_yearly']['name']= $payment->name?? '';
                $halfYearly[$paymentType]['half_yearly']['half_yearly']= $payment->half_yearly?? '';
                $annual[$paymentType]['annual']['id']= $payment->id?? '';
                $annual[$paymentType]['annual']['name']= $payment->name?? '';
                $annual[$paymentType]['annual']['half_yearly']= $payment->annual?? '';
            }
            $success['subcriptions_monthly'] = $monthly?? '';
            $success['subcriptions_half_yearly'] = $halfYearly?? '';
            $success['subcriptions_annual'] = $annual?? '';

            return $this->onSuccess($success, 'Get subscription list Successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

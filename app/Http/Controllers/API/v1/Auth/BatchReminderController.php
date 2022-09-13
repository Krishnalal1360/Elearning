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
use DateTime;
use DatePeriod;
use DateInterval;

class BatchReminderController extends Controller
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
     * BatchReminderController batch list method.
     *
     */
    public function reminder(Request $request)
    {
        if (Auth::check()) {
            $success = [];
            $reminder=[];
           // Transaction::where('student_id', Auth::user()->id)->where('paid_type', 1)->where('product_type', 1)->whereRaw('? between DATE_SUB( expiry_date , INTERVAL 7 DAY ) and expiry_date', [date('Y-m-d')])->get();
            $paidBatchs = Transaction::where('student_id', Auth::user()->id)->where('paid_type', 1)->where('product_type', 1)->where('is_validity', 1)->get();
            if ($paidBatchs->count()>0) {
                foreach ($paidBatchs as $paidBat => $batch) {
                    $expiryDate = $batch->expiry_date;
                    $currentDate = date('Y-m-d');
                    $expiryNextDate = date('Y-m-d', strtotime($expiryDate . ' 1 day'));
                    $expiryPreviousDay = date('Y-m-d', strtotime($expiryDate . ' -8 day'));
                    if ($currentDate > $expiryPreviousDay && $currentDate < $expiryNextDate) {
                        $to = Carbon::createFromFormat('Y-m-d', $currentDate);
                        $from = Carbon::createFromFormat('Y-m-d', $expiryDate);
                        $diff_in_days = $to->diffInDays($from);
                        if($diff_in_days == 0){
                            $reminder[$paidBat]['expire_status']=false??'';
                            $success['batch_expire'] = $reminder?? '';
                            return $this->onSuccess($success, 'Your Subcription Expire Today', 200);
                        }else{
                            $reminder[$paidBat]['expire_status']=false??'';
                            $success['batch_expire'] = $reminder?? '';
                            return $this->onSuccess($success, 'Your Subcription Will Expire Within ' . $diff_in_days.' Days', 200);
                        }       
                    }else{
                        if($currentDate > $expiryDate){
                            $reminder[$paidBat]['expire_status']=true??'';
                            $success['batch_expire'] = $reminder?? '';
                            return $this->onSuccess($success, 'your subcription expire', 201);
                        }else{
                            $reminder[$paidBat]['expire_status']=true??'';
                            $success['batch_expire'] = $reminder?? '';
                            return $this->onSuccess($success, 'your subcription not expire', 201);
                        }
                       
                    }
                }
            }else{
                return $this->sendError('batch  not found.', ['error' => 'batch  not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

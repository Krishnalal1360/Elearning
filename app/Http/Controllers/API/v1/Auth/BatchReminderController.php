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
        $validator = Validator::make($request->all(), [
            'batch_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
           
            $paidBatch=Transaction::where('student_id',Auth::user()->id)->where('batch_id',$request->batch_id)->whereRaw('? between DATE_SUB( expiry_date , INTERVAL 15 DAY ) and expiry_date', [date('Y-m-d')])->first();
            if($paidBatch){
                $currentTime = Carbon::now();
                $date = $currentTime->format('Y-m-d');
                $startDate = $paidBatch->paid_date;
                $endDate = $paidBatch->expiry_date;
                $diffrence = Carbon::parse($startDate)->diff($endDate)->days;
                $success['date_diff']=$diffrence??'';
                $success['expire_date']=$endDate??'';
                return $this->onSuccess($success, 'batch expire soon', 200);
            }else{
                return $this->sendError('batch not expire', ['error' => 'batch not expire'], 400);
            }
          
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}

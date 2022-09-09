<?php

namespace App\Http\Controllers\Cron;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Image;
use Exception;
use DateTime;
use App\Library\ApiHelpers;
use App\Models\Category;
use App\Models\Batch;
use App\Models\Transaction;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;
use App\Models\SitePaymentType;
use App\Models\Notification;
use App\Models\Student;

class SubscriptionReminderCronController extends Controller
{

    public function subscriptionReminder()
    {
        $paidBatch = Transaction::where('paid_type', 1)->where('is_validity', 1)->get();
        $currentDate = date('Y-m-d');
        foreach ($paidBatch as $paidBat => $batch) {
            $expiryDate = $batch->expiry_date;
            $expiryNextDate = date('Y-m-d', strtotime($expiryDate . ' 1 day'));
            $expiryPreviousDay = date('Y-m-d', strtotime($expiryDate . ' -8 day'));
            $datetime1 = new DateTime($expiryDate);
            $datetime2 = new DateTime($currentDate);
            if ($currentDate > $expiryPreviousDay && $currentDate < $expiryNextDate) {
                $to = Carbon::createFromFormat('Y-m-d', $currentDate);
                $from = Carbon::createFromFormat('Y-m-d', $expiryDate);
                $diff_in_days = $to->diffInDays($from);
                $notification['user_id'] = $batch->student_id;
                $notification['type'] = 3;
                $notification['product_type_id'] = $batch->batch_id;
                $notification['product_type'] =$batch->product_type;
                if($diff_in_days == 0){
                    $msg='your subcription expire today';
                }else{
                    $msg='your subcription expire with in ' . $diff_in_days.' days';
                }
                $notification['message'] = $msg;
                $notification['created_at'] = date('Y-m-d H:i:s');
                $notification['updated_at'] = date('Y-m-d H:i:s');
                Notification::create($notification);
            }
        }
    }
}

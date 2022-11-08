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
use App\Models\StudentDeviceToken;
use Illuminate\Http\Request;

class SubscriptionReminderCronController extends Controller
{
    protected $serverKey;
    public function __construct()
    {
        $this->serverKey = 'AAAAG5ZFZqI:APA91bEe4OEKPmpsCV31v94T8WZBmNPjw1ytpvahQPbwjv6k-Shs_kGPuQoPTCe1cRCDUB-ZE5f6YMr2_3yTjtEd-ODwdrdC97Co9gkccRKGRv-Q5PZOwgfhAvqJ_Tl0_p8xvgvz6BJc';
    }
    public function subscriptionReminder()
    {
        $msg_arr = [];
        $paramArr = [];
        $androidUserArr = [];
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
                if($batch->product_type == 1) {
                    $notification['product_type_id'] = $batch->batch_id;    
                } else {
                    $notification['product_type_id'] = $batch->test_series_id;
                }
                $notification['product_type'] = $batch->product_type;
                if ($diff_in_days == 0) {
                    $msg = 'your subcription expire today';
                } else {
                    $msg = 'your subcription expire with in ' . $diff_in_days . ' days';
                }
                $notification['message'] = $msg;
                $notification['created_at'] = date('Y-m-d H:i:s');
                $notification['updated_at'] = date('Y-m-d H:i:s');

                $noti = Notification::create($notification);
                if ($noti) {
                    $userDeviceToken = StudentDeviceToken::where('student_id', $batch->student_id)->pluck('device_token')->first();
                    $androidUserArr[0]['user_id']        = $batch->student_id;
                    $androidUserArr[0]['device_token']   = $userDeviceToken;
                    //  $androidUserArr[0]['device_token'] = 'dTfs4kQNTXm-HLxqt_gLD3:APA91bHUfzN6zFLqNDuivbHQ84TqEAqJsPmeNqdEOR4xG8jmL9Gvx4dO0uEKBwhERnwW8m8WXq_t1lNYGlcD8cQm6lUp3Ft3xZNKlxZ9IU7XdlY41VqIyivwzaUhPAgnJwXSO1I69iNk';
                    if($batch->product_type == 1) {
                        $msg_arr['title'] = 'Batch Subscription Reminder';
                        $paramArr['product_type_id'] = $batch->batch_id;
                    } else {
                        $msg_arr['title'] = 'Test Series Subscription Reminder';
                        $paramArr['product_type_id'] = $batch->test_series_id;
                    }
                    $msg_arr['body']  = $msg;
                    $paramArr['type'] = 'Renewal Reminder';
                    $push_response  =  $this->getPushNotification($androidUserArr, $msg_arr, $paramArr);
                }
            }
           // dd($push_response);
        }
    }
    public function getPushNotification($deviceTokenArr, $msg_arr, $paramArr)
    {

        if ($deviceTokenArr) {
            foreach ($deviceTokenArr as $key => $deviceToken) {
                 //dd($deviceToken);
                $registrationIds = $deviceToken['device_token'];

                $postdata['title'] =  $msg_arr['title'];
              //  $postdata['notification_detail_content'] =  $msg_arr['body'];
                $postdata['body']  = $msg_arr['body'];
                $postdata['tag']  = $paramArr['type'];
                $postdata['name']  = 'elaerning';
                $postdata['image']  = 'elaerning';
                $fields = array(
                    'to'  => $registrationIds,
                    'notification' => $postdata,
                   // 'data'          => $postdata,
                    'android' => array('priority' => 'high'),

                );

                $headers = array(
                    'Authorization: key=' . $this->serverKey,
                    'Content-Type: application/json'
                );

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                $result = curl_exec($ch);
                return $result;
            }
        }
    }
}

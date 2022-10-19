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

class SubscriptionReminderCronController extends Controller
{
    protected $serverKey;
    public function __construct()
    {
        $this->serverKey = "AAAArunV5Oc:APA91bGDYymjXLoyZGLXQnAZAMV2OxCSCYSSoPQogNYUo-O9g-yslieOqorty1SaKXusiz2znc_MXe2zlIN4ogU89HOJYoPAB-fI5f9Wkr3kEi4L90dOqQ0tuO3blhGkep0KyuULbnE-";
    }

    public function subscriptionReminder()
    {
        $msg_arr = [];
        $paramArr = [];
        $androidUserArr=[];
        $paidBatch = Transaction::where('paid_type', 1)->where('is_validity', 1)->get();
        $currentDate = date('Y-m-d');
        foreach ($paidBatch as $paidBat => $batch) {
            $expiryDate = $batch->expiry_date;
            $expiryNextDate = date('Y-m-d', strtotime($expiryDate . ' 1 day'));
            $expiryPreviousDay = date('Y-m-d', strtotime($expiryDate . ' -8 day'));
            $datetime1 = new DateTime($expiryDate);
            $datetime2 = new DateTime($currentDate);
            // if ($currentDate > $expiryPreviousDay && $currentDate < $expiryNextDate) {
            //     $to = Carbon::createFromFormat('Y-m-d', $currentDate);
            //     $from = Carbon::createFromFormat('Y-m-d', $expiryDate);
            //     $diff_in_days = $to->diffInDays($from);
            //     $notification['user_id'] = $batch->student_id;
            //     $notification['type'] = 3;
            //     $notification['product_type_id'] = $batch->batch_id;
            //     $notification['product_type'] =$batch->product_type;
            //     if($diff_in_days == 0){
            //         $msg='your subcription expire today';
            //     }else{
            //         $msg='your subcription expire with in ' . $diff_in_days.' days';
            //     }
            //     $notification['message'] = $msg;
            //     $notification['created_at'] = date('Y-m-d H:i:s');
            //     $notification['updated_at'] = date('Y-m-d H:i:s');

            //     Notification::create($notification);
            // }

            $userDeviceToken = StudentDeviceToken::where('student_id', $batch->student_id)->pluck('device_type')->first();
            $androidUserArr[0]['user_id']        = $batch->student_id;
            $androidUserArr[0]['device_token']   = $userDeviceToken;
            $msg_arr['title'] = 'admin-send-push-notification';
            $msg_arr['body']  = 'admin-send-push-notification-for-batch-subcription';
            $paramArr['type']    = 'batch';
            $paramArr['batch_id'] = $batch->batch_id;
            $push_response                          =  $this->getPushNotification($androidUserArr, $msg_arr, $paramArr);
            // $userDeviceToken = StudentDeviceToken::where('student_id', 1)->pluck('device_type')->first();
            // // dd($userDeviceToken);
            // $androidUserArr[0]['user_id']        = 1;
            // $androidUserArr[0]['device_token']   = '477b3479-f847-4313-ad21-a72d7622e559';
            // $msg_arr['title'] = 'admin-send-push-notification';
            // $msg_arr['body']  = 'admin-send-push-notification-for-batch-subcription';
            // $paramArr['type']    = 'batch';
            // $paramArr['batch_id'] = 2;
            dd($push_response);
        }
    }
    public function getPushNotification($deviceTokenArr, $msg_arr, $paramArr)
    {

        if ($deviceTokenArr) {
            foreach ($deviceTokenArr as $key => $deviceToken) {
               // dd($deviceToken);
                $registrationIds = $deviceToken['device_token'];

                $postdata['Notification_text'] =  $msg_arr['title'];
                $postdata['notification_detail_content'] =  $msg_arr['body'];
                $postdata['body']  = $msg_arr['body'];
                $postdata['tag']  = $paramArr['type'];
                $postdata['name']  = 'elaerning';
                $postdata['image']  = 'elaerning';
                $fields = array(
                    'to'  => $registrationIds,
                    'data'          => $postdata,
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

<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB, Hash, Mail,URL;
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

class NotificationController extends Controller
{
   
    use ApiHelpers;
    protected $from_mail;
    protected $company_name;
    protected $smsRepository;

    public function __construct()
    {
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
    }
     /**
     * NotificationController list method.
     *
     */
    public function allNofication(Request $request)
    {
        if (Auth::check()) {
            $success = [];
            $new = Notification::select(DB::raw("id, message, created_at"))->where('read_status', 0)->where('user_id', Auth::user()->id)->orderBy('created_at')->get();
            foreach ($new as $key => $value) {
                $new[$key]['created'] = date('Y-m-d H:i:s', strtotime($value->created_at));
            }

            $early = Notification::select(DB::raw("id, message, created_at"))->where('read_status', 1)->orderBy('created_at')->where('user_id', Auth::user()->id)->get();
            foreach ($early as $key => $value) {
                $early[$key]['created'] = date('Y-m-d H:i:s', strtotime($value->created_at));
            }

            $count = Notification::where('read_status', 0)->where('user_id', Auth::user()->id)->count();


            $success['new'] = $new;
            $success['early'] = $early;
            $success['notification_count'] = $count??'';
            
            return $this->onSuccess($success, 'get all notification', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * NotificationController read method.
     *
     */
    public function readNofication(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'notify_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $url='';
            $userArr['read_status'] = 1;
            $userArr['read_time'] = date('Y-m-d H:i:s');
            $userArr['read_on'] = 1;

            $nitifyRead=Notification::where('user_id',Auth::user()->id)->where('id',$request->notify_id)->where('read_status', 0)->update($userArr);
            
                $new = Notification::select(DB::raw("id, message,product_type_id,product_type, created_at"))->where('read_status', 0)->where('user_id',Auth::user()->id)->orderBy('created_at')->get();
                foreach ($new as $key => $value) {
                    $new[$key]['created'] = date('Y-m-d H:i:s', strtotime($value->created_at));
                    if($value->product_type == 1){
                        $url=\URL::to('/').'api/v1/batch/details'.$value->product_type_id;
                        $new[$key]['url']=$url;
                    }
                    if($value->product_type == 2){
                        $url=\URL::to('/').'api/v1/testseries/details/'.$value->product_type_id;
                        $new[$key]['url']=$url;
                    }
                }
    
                $early = Notification::select(DB::raw("id, message,product_type_id,product_type, created_at"))->where('read_status', 1)->where('user_id', Auth::user()->id)->orderBy('created_at')->get();
                foreach ($early as $key => $value) {
                    $early[$key]['created'] = date('Y-m-d H:i:s', strtotime($value->created_at));
                    if($value->product_type == 1){
                        $url=\URL::to('/').'api/v1/batch/details'.$value->product_type_id;
                        $early[$key]['url']=$url;
                    }
                    if($value->product_type == 2){
                        $url=\URL::to('/').'api/v1/testseries/details/'.$value->product_type_id;
                        $early[$key]['url']=$url;
                    }
                }
               
                $success['new'] = $new;
                $success['early'] = $early;       
                return $this->onSuccess($success, 'single notification update with all notification', 200);
            
            
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
      /**
     * NotificationController delete method.
     *
     */
    public function deleteNofication(Request $request)
    {
        if (Auth::check()) {
            $success = [];
            $delete = Notification::where('user_id', Auth::user()->id)->delete();

            $notification = Notification::where('user_id', Auth::user()->id)->get();
                $success['notification'] = $notification;       
                return $this->onSuccess($success, 'notification deleted', 200);
          
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
   
}

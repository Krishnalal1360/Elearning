<?php

namespace App\Http\Controllers\Cron;

use Illuminate\Http\Request;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\Transaction as TransactionModel;
use Carbon\Carbon;
use DB;


/**
 * Class CronController.
 */
class CronController extends Controller
{
    
    
    public function __construct()
    {
        
    }

    public function subscriptionEnd()
    {
        try {
            $transaction = TransactionModel::where('is_validity', 1)->where('transaction_id', 'activate_from_admin')->get();
            if(count($transaction) > 0) {
                foreach($transaction as $val)  {
                    $currentTime = Carbon::now();
                    $date=$currentTime->format('Y-m-d');
                    if($val->is_validity == 1){
                        if($val->expiry_date != 0){
                            if($val->expiry_date < $date){
                                TransactionModel::where('id', $val->id)->update([
                                    'is_validity'=>0
                                ]);
                            }
                        }
                    }
                }
            }
            
        } catch (\Exception $e) {
            \Log::info(json_encode($e->getMessage()));
        }
    }

}

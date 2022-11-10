<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction as TransactionModel;
use Carbon\Carbon;
class Transaction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $transaction = TransactionModel::where('id', $this->data)->first();
            $currentTime = Carbon::now();
            $date=$currentTime->format('Y-m-d');
            if($transaction->is_validity == 1){
                if($transaction->expiry_date != 0){
                    if($transaction->expiry_date < $date){
                        $transaction->update([
                            'is_validity'=>0
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::info(json_encode($e->getMessage()));
        }
    }
}

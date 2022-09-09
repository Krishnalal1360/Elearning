<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Batch;
use DateTime;
use DateTimeZone;

class BatchValidityCheck implements ShouldQueue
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
            $date = new DateTime();
            $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
            $now_date = $date->format('Y-m-d');
            $batch = Batch::where('id', $this->data)->where('is_active', 1)->first();
            if($batch) {
                if($batch->end_date > $now_date) {
                    $batch->validity_status = 0;
                    $batch->save();
                }
            }
        } catch (\Exception $e) {
            \Log::info(json_encode($e->getMessage()));
        }
    }
}

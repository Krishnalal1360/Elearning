<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use App\Jobs\BatchValidityCheck;
use App\Jobs\EmailVerifyRegister;
use App\Jobs\TestSeriesValidityCheck;
use App\Jobs\Transaction;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $this->AppServerJobs($schedule);
        $this->AdminServerJobs($schedule);
        // $schedule->command('inspire')->hourly();
    }

    // AppServerJobs
    private function AppServerJobs(Schedule $schedule)
    {
        try {
            $this->transaction_job($schedule);
            $this->email_verify($schedule);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    private function transaction_job(Schedule $schedule)
    {
        $schedule->job(new Transaction($data=[]), 'validity_status')
            ->dailyAt('23:59')
            ->name('validity_status')
            ->withoutOverlapping();
    }

    private function email_verify(Schedule $schedule)
    {
        $schedule->job(new EmailVerifyRegister($data=[]), 'email_verify')
            ->everySecond()
            ->name('email_verify')
            ->withoutOverlapping();
    }

    // AdminServerJobs
    private function AdminServerJobs(Schedule $schedule)
    {
        try {
            $this->batch_validity_check($schedule);
            $this->test_series_validity_check($schedule);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    private function batch_validity_check(Schedule $schedule)
    {
        $schedule->job(new BatchValidityCheck($data=[]), 'batch_insert')
            ->dailyAt('23:59')
            ->name('batch_insert')
            ->withoutOverlapping();
    }

    private function test_series_validity_check(Schedule $schedule)
    {
        $schedule->job(new TestSeriesValidityCheck($data=[]), 'test_series_insert')
            ->dailyAt('23:59')
            ->name('test_series_insert')
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

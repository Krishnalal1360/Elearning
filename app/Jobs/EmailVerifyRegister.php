<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Student;
use Exception;
use PHPMailer\PHPMailer\PHPMailer;

class EmailVerifyRegister implements ShouldQueue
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
        $from_email = config()->get('mail.mailers.smtp.username');
        $from_email_password = config()->get('mail.mailers.smtp.password');
        $port = config()->get('mail.mailers.smtp.port');
        $host = config()->get('mail.mailers.smtp.host');
        $encryption = config()->get('mail.mailers.smtp.encryption');
        $from_name = config()->get('mail.from.name');
        $student = Student::where('id', $this->data)->first();
        $to_email = $student->email;
        $to_name  = $student->full_name;
        $subject = 'Your Have Successfully Register';
        $from_mail =  config()->get('services.sitesettings.from_mail');;
        $company_name = config()->get('services.sitesettings.company_name');;
        $mail_data = array(
            'studnt_id'        => $student->id,
            'email_verified'   => $student->email_verified,
            'full_name'  => $student->full_name,
            'contactemail' =>  $from_mail,
        );

        $view_name = 'emails.successRegister';
        
        $view = view($view_name, $mail_data);
        $mail = new PHPMailer;

        try {
            $mail->isSMTP();
            $mail->SMTPDebug = 0;
            $mail->CharSet = "utf-8";
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = $encryption;
            $mail->Host = $host;
            $mail->Port = $port;
            $mail->Username = $from_email;
            $mail->Password = $from_email_password;
            $mail->setFrom($from_email, $from_name);
            $mail->Subject = $subject;
            $mail->MsgHTML($view);
            $mail->addAddress($to_email, $to_name);
            $mail->send();
        } catch (\Exception $e) {
            // dd($e);
            \Log::info('jobmailnotsend', json_encode($e->getMessage()));
        }
    }
}

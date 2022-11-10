<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use PHPMailer\PHPMailer\PHPMailer;
use App\Models\Student;

class PageController extends Controller
{    
    /**
     * PageController list method.
     *
     */
    public function privacyIndex()
    {
        return view('front.pages.privacy.index');
    }
    public function TermsIndex()
    {
        return view('front.pages.terms.index');
    }
    public function videoPlayer(Request $req)
    {
        $video = 'M7lc1UVf-VE';
        return view('front.pages.video_player');
    }
    public function emailCheck()
    {
        $from_email = config()->get('mail.mailers.smtp.username');
        $from_email_password = config()->get('mail.mailers.smtp.password');
        $port = config()->get('mail.mailers.smtp.port');
        $host = config()->get('mail.mailers.smtp.host');
        $encryption = config()->get('mail.mailers.smtp.encryption');
        $from_name = config()->get('mail.from.name');
        $student = Student::where('id', 1)->first();
        $to_email = 'arijitdutta1440@gmail.com';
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
            $mail->SMTPDebug = 2;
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
            dd($e);
            // \Log::info(json_encode($e->getMessage()));
        }
        dd('success');
    }
}
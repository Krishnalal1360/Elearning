<?php
namespace App\Repositories;
use GuzzleHttp\Client;
use Exception;
use PHPMailer\PHPMailer\PHPMailer;

class SmsRepository implements SmsRepositoryInterface
{
    protected $apiKey;
    /**
     * set apiKey
     *
     * apiKey
     *
     */
    public function __construct()
    {
        $this->apiKey = '31b8c6c5-35a1-11ec-a13b-0200cd936042';
    }

    public function sendSMS($mobileNo,$message)
    {
        try{
            $client = new Client();
            $res = $client->request('POST', 'http://2factor.in/API/V1/'.$this->apiKey.'/ADDON_SERVICES/SEND/TSMS', [
                'form_params' => [
                    'From' => 'ORACLE',
                    'To' => $mobileNo,
                    'Msg' => $message,
                ]
            ]);
            //if ($res->getStatusCode() == 200) { // 200 OK
                $responseData = $res->getBody()->getContents();
            //}
            return $responseData;
        } catch(\Exception $e) {
            return false;
        }
    }

    public function sendEmail($to_email, $to_name, $subject, $mail_data, $view_name)
    {
        $from_email = config()->get('mail.mailers.smtp.username');
        $from_email_password = config()->get('mail.mailers.smtp.password');
        $port = config()->get('mail.mailers.smtp.port');
        $host = config()->get('mail.mailers.smtp.host');
        $encryption = config()->get('mail.mailers.smtp.encryption');
        $from_name = config()->get('mail.from.name');        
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
        }
        // dd('success');   
    }

    public function sendEmailWithAttachment($to_email, $to_name, $subject, $mail_data, $view_name, $file_path, $file_name)
    {
        $from_email = config()->get('mail.mailers.smtp.username');
        $from_email_password = config()->get('mail.mailers.smtp.password');
        $port = config()->get('mail.mailers.smtp.port');
        $host = config()->get('mail.mailers.smtp.host');
        $encryption = config()->get('mail.mailers.smtp.encryption');
        $from_name = config()->get('mail.from.name');        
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
            $mail->addAttachment($file_path);
            $mail->send();
        } catch (\Exception $e) {
            // dd($e);
        }
        // dd('success');   
    }
}

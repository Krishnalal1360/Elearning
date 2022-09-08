<?php
namespace App\Repositories;

interface SmsRepositoryInterface
{
    /**
     * send sms
     *
     *
     */
    public function sendSMS($mobileNo,$message);


}

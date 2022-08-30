<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StudentVerificationMail extends Mailable
{
    use Queueable, SerializesModels;
    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Student Verification mail';
        return $this->subject($subject)
            ->view('mail.student-verification-mail')
            ->with([
                'name' => $this->data['name'],
                'message' => $this->data['message'],
                'verification_link' => $this->data['verification_link']
            ]);
    }
}

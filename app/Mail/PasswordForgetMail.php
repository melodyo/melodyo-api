<?php

namespace App\Mail;

use App\Models\VerifyMail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PasswordForgetMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    private int $code;
    /**
     * @var VerifyMail
     */
    private VerifyMail $verifyMail;

    /**
     * Create a new message instance.
     *
     * @param VerifyMail $verifyMail
     */
    public function __construct(VerifyMail $verifyMail)
    {
        $this->verifyMail = $verifyMail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Melodyo - Forget Password')
            ->from('verify@melodyo.org')
            ->view('mail.verify', [
                'title' => 'Forget password',
                'code'  => $this->verifyMail->code,
                'email' => $this->verifyMail->email
            ]);
    }
}

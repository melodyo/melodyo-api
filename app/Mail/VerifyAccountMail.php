<?php

namespace App\Mail;

use App\Models\VerifyMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyAccountMail extends Mailable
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
        return $this->subject('Melodyo - Verify Account')
            ->from('verify@melodyo.org')
            ->view('mail.verify', [
                'title' => 'Verify Account',
                'code'  => $this->verifyMail->code,
                'email' => $this->verifyMail->email
            ]);
    }
}

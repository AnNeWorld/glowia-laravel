<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ContactInquiryMail extends Mailable
{
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('New Jewellery Enquiry')
                    ->view('emails.contact');
    }
}
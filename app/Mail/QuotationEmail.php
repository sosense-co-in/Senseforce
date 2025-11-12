<?php

namespace App\Mail;

use PDF;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuotationEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $invoice,$message,$subject;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($invoice,$message,$subject)
    {
        $this->message = $message;
        $this->subject = $subject;
        $this->invoice = $invoice;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // dd($this->message);
        $msg = $this->message;
        return $this->view('emails.quotations')
                    ->subject($this->subject)
                    ->with(['msg'=>$msg])
                    ->attachData($this->invoice,'quotation.pdf',['mime'=> 'application/pdf']);
    }
}

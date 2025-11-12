<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class NewCopfCreated extends Notification
{
    use Queueable;

    public $copf, $label, $message;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($copf, $label, $message)
    {
        $this->copf = $copf;
        $this->label = $label;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */


    public function toDatabase($notifiable)
    {
        // dd($notifiable);
        return [
            'copf_no' => $this->copf->copf_no,
            'created_by'=> Auth::user()->first_name,
            'created_at'=> $this->copf->created_at,
            'message' => $this->message,
            'label' => $this->label,
            'link' => '',
        ];
    }
    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}

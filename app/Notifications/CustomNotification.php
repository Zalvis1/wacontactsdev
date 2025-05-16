<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class CustomNotification extends Notification
{
    protected $short;
    protected $full;

    public function __construct($short, $full)
    {
        $this->short = $short;
        $this->full = $full;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'short' => $this->short,
            'full' => $this->full,
        ];
    }
}

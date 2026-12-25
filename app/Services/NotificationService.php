<?php

namespace App\Services;

use App\Contracts\MessageSender;

class NotificationService
{
    protected $sender;

    public function __construct(MessageSender $sender)
    {
        $this->sender = $sender;
    }

    public function send()
    {
        return $this->sender->send();
    }
}
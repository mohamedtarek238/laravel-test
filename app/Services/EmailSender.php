<?php

namespace App\Services;

use App\Contracts\MessageSender;

class EmailSender implements MessageSender
{
    public function send()
    {
        return "Email Sent Successfully!";
    }
}
<?php

namespace App\Channels\Messages;

use App\Models\User;

class WhatsAppMessage
{
    public $content;

    public function content($content)
    {
        $this->content = $content;

        return $this;
    }
}

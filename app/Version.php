<?php

namespace App;

enum Version: int
{
    case VERSION = 1;

    public function version(): string
    {
        return 'notificationTemplate' . $this->value;
    }
}

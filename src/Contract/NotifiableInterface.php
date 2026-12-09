<?php

declare(strict_types=1);

interface NotifiableInterface
{
    public function getNotificationMessage(): string;
}

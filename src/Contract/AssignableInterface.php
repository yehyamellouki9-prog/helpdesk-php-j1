<?php

declare(strict_types=1);

interface AssignableInterface
{
    public function assignTo(User $user): void;

    public function getAssignee(): ?User;
}

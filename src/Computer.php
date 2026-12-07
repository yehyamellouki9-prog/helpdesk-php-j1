<?php

declare(strict_types=1);

class Computer
{
    private int $id;
    private string $brand;
    private string $model;
    private bool $isWorking;
    private DateTimeImmutable $purchaseDate;

    public function __construct(
        int $id,
        string $brand,
        string $model,
        bool $isWorking,
        DateTimeImmutable $purchaseDate
    ) {
        $this->id = $id;
        $this->brand = $brand;
        $this->model = $model;
        $this->isWorking = $isWorking;
        $this->purchaseDate = $purchaseDate;
    }

    public function getDescription(): string
    {
        return sprintf(
            '#%d %s %s - achete le %s - %s',
            $this->id,
            $this->brand,
            $this->model,
            $this->purchaseDate->format('d/m/Y'),
            $this->isWorking ? 'operationnel' : 'hors service'
        );
    }

    public function isOperational(): bool
    {
        return $this->isWorking;
    }

    public function markAsOutOfService(): void
    {
        $this->isWorking = false;
    }
}

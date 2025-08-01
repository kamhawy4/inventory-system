<?php

namespace App\Services\Interfaces;

interface InventoryItemServiceInterface
{
    public function list(array $filters = []);
    public function store(array $data);
}

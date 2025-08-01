<?php

namespace App\Services\Interfaces;

interface WarehouseServiceInterface
{
    public function list();
    public function get(int $id);
    public function store(array $data);
}

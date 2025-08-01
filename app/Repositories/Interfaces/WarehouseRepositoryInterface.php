<?php

namespace App\Repositories\Interfaces;

interface WarehouseRepositoryInterface
{
    public function getAll();
    public function findById(int $id);
    public function create(array $data);
}

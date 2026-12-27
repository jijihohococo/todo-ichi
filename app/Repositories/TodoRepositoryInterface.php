<?php

namespace App\Repositories;

interface TodoRepositoryInterface
{
    public function all();

    public function create(array $data);

    public function find(int $id);

    public function update(int $id, array $data);

    public function delete(int $id);
}

<?php

namespace App\Services\User;

interface UserServiceInterface
{
    public function getAll($search = null);

    public function findById($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);
}

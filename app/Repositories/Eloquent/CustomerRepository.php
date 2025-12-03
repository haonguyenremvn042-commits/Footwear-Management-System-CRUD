<?php

namespace App\Repositories\Eloquent;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function getAll($perPage = 10)
    {
        return Customer::paginate($perPage);
    }

    public function find($id)
    {
        return Customer::findOrFail($id);
    }

    public function create(array $data)
    {
        return Customer::create($data);
    }

    public function update($id, array $data)
    {
        return Customer::where('customer_id', $id)->update($data);
    }

    public function delete($id)
    {
        return Customer::destroy($id);
    }
}

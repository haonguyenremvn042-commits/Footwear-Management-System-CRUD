<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\SizeRepositoryInterface;
use App\Models\Size;

/**
 * SizeRepository
 * 
 * Repository for managing product size data.
 * Handles retrieval of available sizes.
 */
class SizeRepository implements SizeRepositoryInterface
{
    /**
     * Retrieve all available product sizes.
     *
     * Returns a collection of all sizes in the system.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return Size::all();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Customer Model
 * 
 * Represents a customer entity in the system.
 * Stores customer personal information and contact details.
 */
class Customer extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customers';

    /**
     * The primary key for the table.
     *
     * @var string
     */
    protected $primaryKey = 'customer_id';

    /**
     * Indicates whether the model should maintain created_at and updated_at timestamps.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     * 
     * Allows these fields to be filled using Model::create() or update()
     *
     * @var array
     */
    protected $fillable = [
        'customer_name',
        'email',
        'phone',
        'gender',
        'address',
    ];

    /**
     * Get all orders for the customer.
     *
     * Relationship: A customer can have many orders.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    // public function orders()
    // {
    //     return $this->hasMany(Order::class, 'customer_id', 'customer_id');
    // }
}

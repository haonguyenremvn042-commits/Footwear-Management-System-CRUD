<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    /**
     * The table associated with the model.
     * (Laravel will use this table to interact with the database)
     */
    protected $table = 'customers';

    /**
     * The primary key for the table.
     */
    protected $primaryKey = 'customer_id';

    /**
     * Indicates whether the model should maintain
     * created_at and updated_at timestamps.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     * (Allows these fields to be filled using Model::create() or update())
     */
    protected $fillable = [
        'customer_name',
        'email',
        'phone',
        'gender',
        'address',
    ];

    /**
     * Relationship: A customer can have many orders.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    // public function orders()
    // {
    //     return $this->hasMany(Order::class, 'customer_id', 'customer_id');
    // }
}

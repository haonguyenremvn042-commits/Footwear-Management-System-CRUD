<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Discount extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'discounts';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'discount_id';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * The attributes that are mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'type',
        'value',
        'start_date',
        'end_date',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'value' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the orders that use this discount.
     *
     * @return HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'discount_id', 'discount_id');
    }

    /**
     * Calculate the discount amount based on subtotal.
     *
     * @param float $subtotal
     * @return float
     */
    public function calculateDiscountAmount(float $subtotal): float
    {
        if ($this->type === 'percent') {
            return ($subtotal * $this->value) / 100;
        }

        return $this->value;
    }
}

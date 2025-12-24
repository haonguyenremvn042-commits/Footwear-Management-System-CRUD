<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Size Model
 * 
 * Represents available product sizes (e.g., shoe sizes).
 * Sizes can be associated with multiple products via a many-to-many relationship.
 */
class Size extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sizes';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'size_id';

    /**
     * Indicates if the model should maintain timestamps.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['size_value'];
}

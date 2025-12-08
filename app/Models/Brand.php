<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Brand Model
 * 
 * Represents a brand entity in the system.
 * Manages brand information including name and description.
 */
class Brand extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'brands';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'brand_id';

    /**
     * The attributes that are mass assignable.
     * 
     * Allows these fields to be filled using create() or update() methods.
     *
     * @var array
     */
    protected $fillable = [
        'brand_name',
        'description',
    ];

    /**
     * Indicates if the model should maintain timestamps (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = true;
}

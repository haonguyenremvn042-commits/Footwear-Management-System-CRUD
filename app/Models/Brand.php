<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Brand Model
 * 
 * Represents a brand entity in the system.
 * Manages brand information including name and description.
 */
class Brand extends Model
{
    use HasFactory;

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
        'slug',
        'status',
    ];

    /**
     * Indicates if the model should maintain timestamps (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = true;
}

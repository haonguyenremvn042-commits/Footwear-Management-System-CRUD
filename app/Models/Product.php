<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';

    // Laravel không tự fill timestamps → nhưng CSDL vẫn có cột created_at, updated_at
    public $timestamps = false;

    protected $fillable = [
        'product_name',
        'sku',
        'category_id',
        'brand_id',
        'stock',
        'price',
        'import_price',
        'color',
        'size',
        'image',
        'description'
    ];

    // Convert created_at / updated_at to Carbon
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(ProductCategories::class, 'category_id', 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->product_id,
            'name'         => $this->product_name,
            'sku'          => $this->sku,
            'price'        => $this->price !== null ? (float) $this->price : null,
            'import_price' => $this->import_price !== null ? (float) $this->import_price : null,
            'stock'        => $this->stock,
            'color'        => $this->color,
            'size'         => $this->size,
            'description'  => $this->description,
            'category'     => $this->whenLoaded('category', function () {
                return [
                    'id'   => $this->category->category_id,
                    'name' => $this->category->category_name,
                ];
            }),
            'brand'        => $this->whenLoaded('brand', function () {
                return [
                    'id'   => $this->brand->brand_id,
                    'name' => $this->brand->brand_name,
                ];
            }),
            'sizes'        => $this->whenLoaded('sizes', function () {
                return $this->sizes->map(fn ($size) => [
                    'id'    => $size->size_id,
                    'value' => $size->size_value,
                ]);
            }),
            'main_image'   => $this->whenLoaded('mainImage', function () {
                $path = $this->mainImage?->image_path;

                if (!$path) {
                    return null;
                }

                return [
                    'path' => $path,
                    'url'  => Storage::disk('public')->url($path),
                ];
            }),
            'images'       => ProductImageResource::collection($this->whenLoaded('images')),
            'created_at'   => optional($this->created_at)->toIso8601String(),
            'updated_at'   => optional($this->updated_at)->toIso8601String(),
        ];
    }
}

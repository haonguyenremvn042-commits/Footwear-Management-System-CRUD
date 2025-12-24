<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->image_id,
            'path'    => $this->image_path,
            'url'     => $this->image_path ? Storage::disk('public')->url($this->image_path) : null,
            'is_main' => (bool) $this->is_main,
        ];
    }
}

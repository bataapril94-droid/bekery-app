<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CakeProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->cake_product_id,
            'flavor' => $this->resource->cake_flavor,
            'size' => $this->resource->cake_size,
            'price' => (float) $this->resource->base_price,
            'imageUrl' => $this->resource->imagePath(),
            'description' => $this->resource->description(),
        ];
    }
}

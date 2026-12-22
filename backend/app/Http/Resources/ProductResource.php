<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * Dati pubblici di un prodotto. La quantità esatta in magazzino resta privata.
 *
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'summary' => $this->summary,
            'description' => $this->description,
            'price_cents' => $this->price_cents,
            'currency' => 'EUR',
            'weight_grams' => $this->weight_grams,
            'ingredients' => $this->ingredients,
            'allergens' => $this->allergens,
            'in_stock' => $this->stock > 0,
            'image_url' => $this->image_path ? Storage::disk('public')->url($this->image_path) : null,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}

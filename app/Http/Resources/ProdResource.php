<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function toArray(Request $request): array
    // {
    //     return parent::toArray($request);
    // }


    public function toArray(Request $request): array
    {
    return [
        'id' => $this->id,
        'name' => $this->name,
        'description' => $this->description,
        'price' => $this->price,
        'productionDate' => $this->productionDate,
        // 'type' => $this->type,
        'type' => $this->type === 'u' ? 'Unit' : 'Weight',
        'picture' => $this->picture,
        'category' => $this->category ? $this->category->name : null,
    ];
}

}

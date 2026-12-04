<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class offerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            "id"=>$this->id,
            "title"=>$this->title,
            "description"=>$this->description,
            "price"=>$this->price,
            "old_price"=>$this->old_price,
            "offer_name"=>$this->offer_name,
            "images" => $this->images->map(function ($image) {
                return [
                    "id" => $image->id,
                    "path" => asset('storage/' . $image->path)
                ];
            })
        ];
    }
}

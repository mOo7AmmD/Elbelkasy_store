<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id"=>$this->id,
            "name"=>$this->name,
            "phone"=>$this->phone,
            "city"=>$this->city,
            "area"=>$this->area,
            "street"=>$this->street,
            "building"=>$this->building,
            "floor"=>$this->floor,
            "apartment"=>$this->apartment
        ];
    }
}

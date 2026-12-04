<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class prjectResource extends JsonResource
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
            "title"=>$this->title,
            "project_name"=>$this->project_name,
            'location'=>$this->location,
            'executed_at'=>$this->executed_at,
            'details'=>$this->details,
            'client_name'=>$this->client_name,
            'client_review'=>$this->client_review,
                "images" => $this->images->map(function ($image) {
                return [
                    "id" => $image->id,
                    "path" => asset('storage/' . $image->path)
                ];
            })
        ];
    }
}

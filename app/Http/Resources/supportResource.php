<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class supportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id'=>$this->id,
            'title'=>$this->title,
            'details'=>$this->details,
            "status"=>$this->status,
            'images'=>$this->images->map(function($image){
                return [
                    "id"=>$image->id,
                    "path"=>asset("storage/".$image->path)
                ];
            }),
            "comments"=>$this->comments->map(function($comment){
                return[
                    "id"=>$comment->id,
                    'support_post_id'=>$comment->support_post_id,
                        'user_id'=>$comment->user_id,
                        'body'=>$comment->body,
                        'is_solution'=>$comment->is_solution
                ];
            })
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\offerResource;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    use apiResponse;
   public function index()
    {
        $offer = Offer::with("images")
            ->select(["id","offer_name", "title", "description", "price", "old_price"])
            ->latest()
            ->paginate(3);

        if ($offer->isEmpty()) {
            return $this->apiResponse(
                null,
                "مفيش بيانات ضيف واحده",
                404
            );
        }

        return $this->apiResponse(
            offerResource::collection($offer),
            "تمت العمليه بنجاح",
            200
        );
    }
    public function show(string $offer_name){
        $offer=Offer::where("offer_name",$offer_name)->first();
         if(! $offer){
            return $this->apiResponse(null,"عرض غير موجود بالفعل",404);
        }
        return $this->apiResponse(new offerResource($offer),"تمت العمليه بنجاح" ,200);
    }
}

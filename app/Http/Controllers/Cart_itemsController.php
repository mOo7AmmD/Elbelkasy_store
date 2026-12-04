<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\cartResource;
use App\Models\Cart_items;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class Cart_itemsController extends Controller
{
    use apiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_id=auth('api')->id();
        $cart=Cart_items::where("user_id",$user_id)->get();
        if($cart->isEmpty()){
            return $this->apiResponse(
                null,
                "there is no items in your cart",
                404
            );
        }
        return  response()->json([
            "data"=>cartResource::collection($cart),
            "message"=>"data is here",
            "status"=>200
        ],200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate=Validator::make($request->all(),[
            "product_id"=>"required|exists:products,id",
            "quantity"=>"nullable|integer|min:1 "
        ]);
        if($validate->fails()){
            return $this->apiResponse(
                $validate->errors(),
                "valiatin errors",
                422
            );
        }
        $validated=$validate->validated();
        $user_id=auth('api')->id();

        $quantity=$validated["quantity"] ?? 1 ;
        $item = Cart_items::where('user_id', $user_id)
        ->where('product_id', $validated['product_id'])
        ->first();
        if($item){
            $item->increment('quantity', $quantity);

            return $this->apiResponse(
                null,
                "quantity increment succes",
                200
            );
        }



        $procces= Cart_items::create([
            "product_id"=>$validated['product_id'],
            "user_id"=>$user_id,
            'quantity'=>$quantity
        ]);
        if(!$procces){
            $this->apiResponse(
                null,
                "there is a problem in saveing data try again latter",
                500
            );
        }
        return $this->apiResponse(
            null,
            "data saved succes",
            200
        );

    }

    /**
     * Display the specified resource.
     */
    // public function show(Cart_items $cart_items)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, string $id)
{
    $validate = Validator::make($request->all(), [
        "quantity" => "required|integer|min:1"
    ]);

    if ($validate->fails()) {
        return $this->apiResponse(
            $validate->errors(),
            "validation errors",
            422
        );
    }

    $validated = $validate->validated();

    $user_id = auth('api')->id();

    $product = Cart_items::where("user_id", $user_id)
        ->where("product_id", $id)
        ->first();

    if (!$product) {
        return $this->apiResponse(
            null,
            "item doesn't exist in your cart",
            404
        );
    }

    $quantity = $validated["quantity"];

    $product->update([
        "quantity" => $quantity
    ]);

    return $this->apiResponse(
        null,
        "quantity updated successfully",
        200
    );
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cart=Cart_items::find($id);
        if(!$cart){
            return $this->apiResponse(
                null,
                "item didn't found",
                404
            );
        }
        $procces=$cart->delete();
        return $this->apiResponse(
            null,
            "item removed success",
            200
        );
    }
}

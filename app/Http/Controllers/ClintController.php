<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\categorieResource;
use App\Http\Resources\ProductResource;
use App\Models\Categories;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClintController extends controller
{
    use apiResponse;
    public function get_all_category(){
        $cat=Categories::paginate(5);
        if($cat->isEmpty()){
            return $this->apiResponse(
                null,
                "there is no categorys yet",
                404
            );
        }
        return response()->json([
            "data"=>categorieResource::collection($cat),
            'message'=>"data is here",
            200
        ],200);
    }
//
    public function show_cat_with_products(string $slug)
    {
        $cat=Categories::where("slug",$slug)->with((['products:id,category_id,name,slug,description,price,discount_price,stock,sku,status',
        "products.product_image:id,product_id,name,is_main"
        ]))
        ->first();

        if(!$cat){
          return $this->apiResponse(
                null,
                "category not found",
                404
            );
        }

        return $this->apiResponse(
            // $cat,
            new categorieResource($cat),
            "categorys with products successfully called",
            200
        );
    }

    public function get_all_products(Request $request)
    {
         $products = Product::query()
        ->search($request->input('search'))
        ->inCategory($request->input('category'))
        ->priceBetween($request->input('min_price'), $request->input('max_price'))
        ->sortBy($request->input('sort'))
        ->with(['product_image', 'categorie'])
        ->paginate(15);

            return response()->json([
                "data"=>ProductResource::collection($products),
                "message"=>"products called successfully",
                "status"=>200
            ]);

    }

    public function show_one_product(string $slug)
    {
        $product=Product::where("slug",$slug)->with("product_image")->first();
        if(!$product){
            return $this->apiResponse(
                null,
                "product didn't found",
                404
            );
        }
        return $this->apiResponse(
            new ProductResource($product),
            "product with image called successfully",
            200
        );
    }


}

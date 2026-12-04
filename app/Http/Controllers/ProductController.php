<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    use apiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Cache::remember("products", 600 ,
        function(){
            return Product::with("product_image")->get();
        });

        if($products->isEmpty()){
            return $this->apiResponse(null,"there is no products",404);
        }
        // return response()->json([
        //     "data"=>ProductResource::collection($products),
        //     "message"=>"products is here",
        //     "status"=>200
        // ],200);
        return $this->apiResponse(
            ProductResource::collection($products),
            "products is here",
            200
        );
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $validate = Validator::make($request->all(), [
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|min:2',
        'description' => 'nullable|string|min:5',
        'price' => 'required|numeric|min:0',
        'discount_price' => 'nullable|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'images' => 'required|array',
        'images.*' => 'image|mimes:jpg,jpeg,png|max:4048',
    ]);

    if ($validate->fails()) {
        return $this->apiResponse(
            $validate->errors(),
            'validation error',
            422
        );
    }

    $data = $validate->validated();
    unset($data['images']);

    $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);

    $data['sku'] = 'PROD-' . strtoupper(Str::random(8));
    $product = Product::create($data);

    if($request->hasFile("images")){
        foreach($request->file('images') as $image){
            $hash = md5_file($image->getRealPath());

            $path=$image->store('products','public');
            $product->product_image()->create([
                'name'=>$path,
                'hash'=>$hash
            ]);
        }
    }

    return $this->apiResponse(
        new ProductResource($product),
        'Product created successfully',
        201
    );
}

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        // $product=Product::with("product_image")->find($id);
        $product=Product::where("slug",$slug)->with("product_image")->first();
        if(! $product){
            return $this->apiResponse(
                null,
                "can't find product",
                404
                  );
        }
        return response()->json([
            "data"=>new ProductResource($product),
            "message"=>"product is here",
            200
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, string $slug)
{
    $product = Product::where("slug",$slug)->first();

    if (!$product) {

    return $this->apiResponse(
            null,
            "Can't find product",
            404
        );
    }

    $validate = Validator::make($request->all(), [
        'category_id' => 'nullable|exists:categories,id',
        'name' => 'nullable|string|min:2',
        'description' => 'nullable|string|min:5',
        'price' => 'nullable|numeric|min:0',
        'discount_price' => 'nullable|numeric|min:0',
        'stock' => 'nullable|integer|min:0',
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpg,jpeg,png|max:4048',
    ]);

    if ($validate->fails()) {
        return $this->apiResponse(
            $validate->errors(),
            'Validation error',
            422
        );
    }

    $data = $validate->validated();

     $images = $data['images'] ?? [];

    unset($data['images']);
    $product->update($data);

    foreach ($images as $image) {

    $hash = md5_file($image->getRealPath());

    $exists = $product->product_image()
        ->where('hash', $hash)
        ->exists();

    if ($exists) {
        continue;
    }

    $path = $image->store('products', 'public');

    $product->product_image()->create([
        'name' => $path,
        'hash' => $hash,
    ]);
    }
    Cache::forget("products");
   return $this->apiResponse(
        new ProductResource($product),
        'Product updated successfully',
        201
    );
}

/**
 * Remove the specified resource from storage.
*/
//     public function destroy(string $slug)
// {
//         $product=Product::where("slug",$slug)->first();
//         if(!$product){
//             return $this->apiResponse(
//                 null,
//                 "there is no product to delete",
//                 404
//             );
//         }
//          foreach ($product->product_image as $image) {
//         Storage::disk('public')->delete($image->name);
//     }
//          $product->product_image()->delete();
//         $prcces=$product->delete();
//         return $this->apiResponse(
//             null,
//             "product deleted succes",
//             200
//         );
// }
}

<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProductController extends Controller
{
    use apiResponse;

    private const CACHE_KEY = 'products';

    /**
     * Display a listing of the products (cached for 10 minutes).
     */
    public function index()
    {
        $products = Cache::remember(self::CACHE_KEY, 600, function () {
            return Product::with('product_image')->get();
        });

        return $this->apiResponse(
            ProductResource::collection($products),
            $products->isEmpty() ? 'there are no products' : 'products are here',
            200
        );
    }

    /**
     * Store a newly created product with its images.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $images = $request->file('images', []);
        unset($data['images']);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        $data['sku']  = 'PROD-' . strtoupper(Str::random(8));

        $storedPaths = [];

        try {
            $product = DB::transaction(function () use ($data, $images, &$storedPaths) {
                $product = Product::create($data);

                foreach ($images as $image) {
                    $this->attachImage($product, $image, $storedPaths);
                }

                return $product;
            });
        } catch (Throwable $e) {
            // Remove files that were already stored if the transaction failed.
            Storage::disk('public')->delete($storedPaths);
            throw $e;
        }

        Cache::forget(self::CACHE_KEY);

        return $this->apiResponse(
            new ProductResource($product->load('product_image')),
            'Product created successfully',
            201
        );
    }

    /**
     * Display the specified product by slug.
     */
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->with('product_image')->first();

        if (! $product) {
            return $this->apiResponse(null, "can't find product", 404);
        }

        return $this->apiResponse(new ProductResource($product), 'product is here', 200);
    }

    /**
     * Update the specified product (and add new images if sent).
     */
    public function update(UpdateProductRequest $request, string $slug)
    {
        $product = Product::where("slug", $slug)->first();

        if (! $product) {
            return $this->apiResponse(null, "Can't find product", 404);
        }

        $data = $request->validated();
        $images = $request->file('images', []);
        unset($data['images']);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($product, $data, $images, &$storedPaths) {
                $product->update($data);

                foreach ($images as $image) {
                    $this->attachImage($product, $image, $storedPaths);
                }
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($storedPaths);
            throw $e;
        }

        Cache::forget(self::CACHE_KEY);

        return $this->apiResponse(
            new ProductResource($product->load('product_image')),
            'Product updated successfully',
            200
        );
    }

    /**
     * Store one image and link it to the product.
     * Images that already exist for the product (same hash) are skipped.
     */
    private function attachImage(Product $product, UploadedFile $image, array &$storedPaths): void
    {
        $hash = md5_file($image->getRealPath());

        if ($product->product_image()->where('hash', $hash)->exists()) {
            return;
        }

        $path = $image->store('products', 'public');
        $storedPaths[] = $path;

        $product->product_image()->create([
            'name' => $path,
            'hash' => $hash,
        ]);
    }

    // Products are intentionally never deleted so order history stays intact,
    // so there is no destroy() method and the route is excluded in routes/api.php.
}

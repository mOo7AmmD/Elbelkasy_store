<?php

namespace App\Http\Controllers\Admin;

use App\apiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\offerResource;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class OfferController extends Controller
{
    use apiResponse;

  public function index()
    {
        $offer = Offer::with("images")
            ->select(["id","offer_name", "title", "description", "price", "old_price"])
            ->latest()
            ->get();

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
    public function store(Request $request)
        {
            $validate = Validator::make($request->all(), [
                "title" => "required|string|min:3|max:35|unique:offers,title",
                "description" => "required|string|min:5",
                "offer_name"=>"required|unique:offers,offer_name",
                "price" => "nullable|min:0",
                "old_price" => "nullable|min:0",
                "images" => "nullable|array",
                "images.*" => "image|mimes:jpg,jpeg,png|max:4048"
            ]);

            if ($validate->fails()) {
                return $this->apiResponse(
                    $validate->errors(),
                    "مشكلة مدخلات",
                    422
                );
            }

            $data = $validate->validated();
            unset($data['images']);

            // لتسجيل مسارات الصور التي تم تخزينها

            $paths = [];

            try {

                $offer = DB::transaction(function () use ($data, $request, &$paths) {

                    // إنشاء العرض
                    $offer = Offer::create($data);

                    // حفظ الصور لو موجودة
                    if ($request->hasFile('images')) {

                        foreach ($request->file('images') as $image) {

                            $path = $image->store('offers', 'public');

                            if (!$path) {
                                throw new \Exception("Image upload failed");
                            }

                            $paths[] = $path;

                            $offer->images()->create([
                                'path' => $path
                            ]);
                        }
                    }

                    return $offer;
                });

                return $this->apiResponse(
                    new offerResource($offer->load('images')),
                    "تم انشاء العرض بنجاح",
                    201
                );

            } catch (Throwable $e) {
            Storage::disk('public')->delete($paths);

            return response()->json([
                'error' => get_class($e),
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
            }
        }

    public function update(Request $request, string $offer_name)
        {
            $offer = Offer::where("offer_name",$offer_name)->first();
            // dd($offer);
            if (!$offer) {
                return $this->apiResponse(null, "عرض غير موجود", 404);
            }

            $validate = Validator::make($request->all(), [
                "title" => [
                    "nullable",
                    "string",
                    "min:3",
                    "max:35",
                    Rule::unique('offers', 'title')->ignore($offer->id)
                ],
                "description" => "nullable|string|min:5",
                "price" => "nullable|numeric|min:0",
                "old_price" => "nullable|numeric|min:0",
                "images" => "nullable|array",
                "images.*" => "image|mimes:jpg,jpeg,png|max:4048"
            ]);

            if ($validate->fails()) {
                return $this->apiResponse(
                    $validate->errors(),
                    "مشكله في المدخلات",
                    422
                );
            }

            $data = $validate->validated();
            // فصل الصور عن بيانات العرض
            unset($data['images']);

            $paths = [];

            try {

                DB::transaction(function () use ($offer, $data, $request, &$paths) {

                    // تعديل بيانات العرض المرسلة فقط
                    $offer->update($data);

                    // إضافة الصور الجديدة لو موجودة
                    if ($request->hasFile('images')) {

                        foreach ($request->file('images') as $image) {

                            $path = $image->store('offers', 'public');

                            if (!$path) {
                                throw new \Exception("Image upload failed");
                            }

                            $paths[] = $path;

                            $offer->images()->create([
                                'path' => $path
                            ]);
                        }
                    }
                });
                return $this->apiResponse(
                    new offerResource($offer->load('images')),
                    // null,
                    "Offer updated successfully",
                    200
                );

            } catch (Throwable $e) {

                Storage::disk('public')->delete($paths);

                report($e);

                return $this->apiResponse(
                    null,
                    "تم التحديث بنجاح",
                    500
                );
            }
        }

   public function destroy(string $offer_name)
{
    $offer = Offer::where("offer_name", $offer_name)
        ->with("images")
        ->first();

    if (!$offer) {
        return $this->apiResponse(null, "عرض غير موجود بالفعل", 404);
    }

    $process = DB::transaction(function () use ($offer) {

        // حذف الصور من Storage
        foreach ($offer->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        // حذف سجلات الصور من قاعدة البيانات
        $offer->images()->delete();

        // حذف العرض
        return $offer->delete();
    });

    if (!$process) {
        return $this->apiResponse(null, "حصلت مشكلة حاول مرة أخرى", 500);
    }

    return $this->apiResponse(null, "تم الحذف بنجاح", 200);
}
}

<?php

namespace App\Http\Controllers\Admin;

use App\apiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\supportResource;
use App\Models\SupportPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SupportPostController extends Controller
{
    use apiResponse;
    // private const CACHE_KEY="support";
//    public function index()
//     {
//         $support=Cache::remember(self::CACHE_KEY,600,function(){
//             return SupportPost::with("images")->latest()->get();
//         });
//         if($s upport->isEmpty()){
//             return $this->apiresponse(
//                 null,
//                 "لا يوجد بيانات ",
//                 404
//             );
//         }

//         return $this->apiResponse(
//             supportResource::collection($support),
//             "تم جلب البيانات بنجاح ",
//             200
//              );
//     }

public function update(Request $request, string $id)
{
    $support = SupportPost::with('images')->find($id);

    if (!$support) {
        return $this->apiResponse(
            null,
            "لا يوجد بيانات",
            404
        );
    }

    $validate = Validator::make($request->all(), [
        'title' => "nullable|min:3|max:20|unique:support_posts,title," . $id,
        'details' => "nullable|min:5|unique:support_posts,details," . $id,
        'images' => "nullable|array",
        'images.*' => "mimes:jpg,jpeg,png|max:4084",
        "status"=>"nullable|in:open,solved"
    ]);

    if ($validate->fails()) {
        return $this->apiResponse(
            $validate->errors(),
            "مشاكل مدخلات",
            422
        );
    }

    $data = $validate->validated();

    unset($data['images']);

    // تجهيز التعديلات بدون حفظ
    $support->fill($data);

    // هل حصل أي تعديل؟
    $textChanged = $support->isDirty();
    $imagesChanged = $request->hasFile('images');

    // لو مفيش أي تعديل نرجع مباشرة
    if (!$textChanged && !$imagesChanged) {
        return $this->apiResponse(
            new supportResource($support),
            "لم يتم إجراء أي تعديلات",
            200
        );
    }

    $oldPaths = $support->images->pluck('path')->all();

    $paths = [];

    try {

        DB::transaction(function () use (
            $support,
            $request,
            $textChanged,
            $imagesChanged,
            &$paths
        ) {

            // تحديث البيانات النصية فقط لو حصل تغيير
            if ($textChanged) {
                $support->save();
            }

            // تحديث الصور لو المستخدم رفع صور جديدة
            if ($imagesChanged) {

                foreach ($request->file('images') as $image) {

                    $path = $image->store('Support', 'public');

                    if (!$path) {
                        throw new \Exception("فشل حفظ الصورة");
                    }

                    $paths[] = $path;
                }

                // حذف سجلات الصور القديمة
                $support->images()->delete();

                // إنشاء سجلات الصور الجديدة
                foreach ($paths as $path) {

                    $support->images()->create([
                        'path' => $path
                    ]);

                }
            }

        });

        // حذف الملفات القديمة بعد نجاح Transaction
        if ($imagesChanged && !empty($oldPaths)) {
            Storage::disk('public')->delete($oldPaths);
        }
        Cache::forget("support");
        return $this->apiResponse(
            new supportResource($support->fresh()->load('images')),
            "تم تحديث البيانات بنجاح",
            200
        );

    } catch (\Throwable $e) {

        // تنظيف الصور الجديدة لو حصل خطأ
        if (!empty($paths)) {
            Storage::disk('public')->delete($paths);
        }

        Log::error($e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return $this->apiResponse(
            null,
            "حدث خطأ داخلي في السيرفر",
            500
        );
    }
}


public function destroy(string $id)
{
    $support = SupportPost::with('images')->find($id);

    if (!$support) {
        return $this->apiResponse(
            null,
            "لا توجد بيانات بهذا الرقم",
            404
        );
    }

    $paths = $support->images->pluck('path')->all();

    try {

        DB::transaction(function () use ($support) {

            // حذف سجلات الصور من قاعدة البيانات
            $support->images()->delete();

            // حذف البوست
            $support->delete();

        });

        // حذف ملفات الصور من Storage بعد نجاح Transaction
        if (!empty($paths)) {
            Storage::disk('public')->delete($paths);
        }
        Cache::forget("support");
        return $this->apiResponse(
            null,
            "تم حذف البيانات بنجاح",
            200
        );

    } catch (\Throwable $e) {

        Log::error($e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return $this->apiResponse(
            null,
            "حدث خطأ داخلي أثناء الحذف",
            500
        );
    }
}

}

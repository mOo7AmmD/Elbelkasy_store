<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\categorieResource;
use App\Http\Resources\ProductResource;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class CategoriesController extends Controller
{
    use apiResponse;
    private const CACHE_KEY="categori";
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=Cache::remember(self::CACHE_KEY,600,function(){
            return Categories::all();
        });
        if($data->isEmpty()){
            return $this->apiResponse(
                null,
                "لايوجد بيانات حاول تضيف الاول",
                404
            );
        }
        return $this->apiResponse(
            categorieResource::collection($data),
            "تمت العمليه بنجاح",
            200
        );
    }


    public function store(Request $request)
{
    $validate = Validator::make($request->all(), [
        "name" => "required|min:3|max:50|unique:categories,name",
        "description" => "nullable|min:5|max:250",
        "image" => "nullable|image|mimes:jpg,jpeg,png|max:4048",
    ]);

    if ($validate->fails()) {
        return $this->apiResponse(
            $validate->errors(),
            "خطا مدخلات",
            422
        );
    }

    $data = $validate->validated();

    $data["slug"] = Str::slug($data['name'] . "-" . Str::random(5));

    $imagePath = null;

    try {

        $cat = DB::transaction(function () use ($request, $data, &$imagePath) {

            if ($request->hasFile('image')) {

                $imagePath = $request->file('image')->store('categories', 'public');

                if (!$imagePath) {
                    throw new \Exception("خطئ في رفع الصوره حاول مره اخري");
                }

                $data['image'] = $imagePath;
            }

            $cat = Categories::create($data);

            return $cat;
        });

        return response()->json([
            "data" => new categorieResource($cat),
            "message" => "تمت العمليه بنجاح",
            "status" => 201
        ], 201);

    } catch (\Throwable $e) {

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return response()->json([
            "error" => get_class($e),
            "message" => $e->getMessage(),
            "line" => $e->getLine(),
        ], 500);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $data=Categories::where('slug',$slug)->first();
            // $data=Categories::find($id);
        if (! $data) {
            return $this->apiResponse(
            null,
            'Failed to get category',
            500
            );
            }
            return response()->json([
                'data'=>new categorieResource($data),
               "message"=> "data is here",
               "status"=> 200
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        $data=Categories::where("slug",$slug)->first();
        // $data=Categories::find($id);

        if (! $data) {
            return $this->apiResponse(
            null,
            'category not found',
            500

            );
        }
           $validate=Validator::make($request->all(),[
            "name"=>["required","min:3","max:50",Rule::unique('categories',"name")->ignore($data->id)],
            "description"=>"nullable|min:5|max:250",
            "image"=>"nullable",
        ]);
        if($validate->fails()){
            return $this->apiResponse($validate->errors(),"validation errors",422);
        }
        $here=$validate->validated();
        $procces=$data->update($here);
        if($procces){
            return response()->json([
                "data"=>new categorieResource($data),
                "message"=>"data updated succes",
               "status"=> 200
            ],200);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $data=Categories::where("slug",$slug)->first();
        // $data=Categories::find($id);
        if (! $data) {
            return $this->apiResponse(
            null,
            'حصلت مشكل حاول مره اخري',
            500

            );
            }
           $path= $data['image'];
           Storage::disk("public")->delete($path);
            $process=$data->delete();

        return $this->apiResponse(
           null,
                'تم الحذف بنجاح',
            200
        );
    }

}

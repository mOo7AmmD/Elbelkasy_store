<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\supportResource;
use App\Models\SupportPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SupportPostController extends Controller
{
    use apiResponse;
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $support=Cache::remember("support",600,function(){
            return SupportPost::with("images")->with("comments")->latest()->get();
        });
        if($support->isEmpty()){
            return $this->apiresponse(
                null,
                "لا يوجد بيانات ",
                404
            );
        }

        return $this->apiResponse(
            supportResource::collection($support),
            "تم جلب البيانات بنجاح ",
            200
             );
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validate=Validator::make($request->all(),[
            'title'=>"required|min:3|max:20|unique:support_posts,title,",
            'details'=>"required|min:5|unique:support_posts,details,",
           "images"=>"nullable|array",
            "images.*"=>"mimes:jpg,jpeg,png|max:4084",
            

        ]);
        if($validate->fails()){
            return $this->apiResponse($validate->errors(),"مشاكل في ادخال البيانات",422);
        }
        $data=$validate->validated();

        // $user=auth()->guard("api")->user()->id;
        unset($data['images']);
        $paths=[];
        try {
            $Support=DB::transaction(function ()use( $request,$data,&$paths) {
                // $Support=SupportPost::create($data);
                $Support = SupportPost::create([
                    'user_id' => auth()->guard('api')->id(),
                    'title' => $data["title"],
                    'details' => $data["details"],
                    ]);
                if($request->hasFile("images")){
                    foreach ($request->file("images") as $image) {
                         $path=$image->store("Support","public");
                    }
                    if(!$path){
                        throw new \Exception("image uploade faild");
                    }
                    $paths[]=$path;

                    $Support->images()->create([
                        "path"=>$path
                    ]);

                }
                return  $Support;
            });
            Cache::forget("support");
            return $this->apiResponse(

                new supportResource($Support->load("images")),
                "تمت العمليه بنجاح",
                201
            );
         } catch (\Throwable $e) {
            Storage::disk("public")->delete($paths);
                        return response()->json([
                'error' => get_class($e),
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $support=SupportPost::where("id",$id)->first();
        if(!$support){
            return $this->apiResponse(null,"لا توجد بيانات ",404);
        }
        return $this->apiResponse(new supportResource($support),"تمت العمليه بنجاح",200);

    }


}

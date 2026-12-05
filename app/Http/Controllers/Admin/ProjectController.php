<?php

namespace App\Http\Controllers\Admin;

use App\apiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\prjectResource;
use App\Models\Project;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    use apiResponse;
    private const CACHE_KEY="project";
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $project=Cache::remember(self::CACHE_KEY ,600, function () {
            return Project::with("images:id,imageable_type,imageable_id,path")->select([
            "id",
        'title',
        'project_name',
        'location',
        'executed_at',
        'details',
        'client_name',
        'client_review'])
        ->get();
        });
        if($project->isEmpty()){
            return $this->apiResponse(null,"مفيش بيانات ",404);
        }
        return $this->apiResponse($project,"البيانات معاك يا معلم",200);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate=Validator::make($request->all(),[
            "title"=>"required|unique:projects,title|min:3",
            "project_name"=>"required|unique:projects,project_name|min:3",
            'location'=>"required|min:3",
            'executed_at'=>"required|min:3",
            'details'=>"required|min:3",
            'client_name'=>"nullable|min:3",
            'client_review'=>"nullable|min:3",
            "images"=>"nullable|array",
            "images.*"=>"mimes:jpg,jpeg,png|max:4084"
        ]);
        if($validate->fails()){
            return $this->apiResponse($validate->errors(),"مشاكل ادخال",422);
        }
        $data=$validate->validated();
        unset($data['images']);
        $paths=[];
        try {
            $project=DB::transaction(function ()use($request,$data,&$paths) {
                $project=Project::create($data);
                if($request->hasFile("images")){
                    foreach ($request->file("images") as $image) {
                         $path=$image->store("projects","public");
                    }
                    if(!$path){
                        throw new \Exception("image uploade faild");
                    }
                    $paths[]=$path;

                    $project->images()->create([
                        "path"=>$path
                    ]);

                }
                return $project;
            });
            return $this->apiResponse(

                new prjectResource($project->load("images")),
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
    public function show(string $project_name)
    {
        $project=Project::where("project_name",$project_name)->with("images")->first();
        if(!$project){
            return $this->apiResponse(null,"لا توجد بيانات ",404);
        }
        return $this->apiResponse(new prjectResource($project),"تمت العمليه بنجاح ",200);
    }




public function update(Request $request, string $project_name)
{
    $project = Project::where("project_name", $project_name)
        ->with("images")
        ->first();

    if (!$project) {
        return $this->apiResponse(
            null,
            "لا يوجد بيانات في قاعدة البيانات",
            404
         );
       }

    $validate = Validator::make($request->all(), [
        "title" => [
            "nullable",
            "min:3",
            Rule::unique("projects", "title")->ignore($project->id)
        ],
        "location" => "nullable|min:3",
        "executed_at" => "nullable|digits:4",
        "details" => "nullable|min:3",
        "client_name" => "nullable|min:3",
        "client_review" => "nullable|min:3",
        "images" => "nullable|array",
        "images.*" => "image|mimes:jpg,jpeg,png|max:4084"
    ]);

    if ($validate->fails()) {
        return $this->apiResponse(
            $validate->errors(),
            "مشاكل في إدخال البيانات",
            422
        );
    }

    $data = $validate->validated();

    unset($data['images']);

    $paths = [];
    $oldPaths = $project->images->pluck('path')->all();

    try {

        DB::transaction(function () use (
            $request,
            $data,
            &$paths,
            $project,
            $oldPaths
        ) {

            // تحديث بيانات المشروع
            $project->update($data);

            // لو المستخدم أرسل صور جديدة
            if ($request->hasFile("images")) {

                // حذف سجلات الصور القديمة من قاعدة البيانات
                $project->images()->delete();

                // رفع الصور الجديدة
                foreach ($request->file("images") as $image) {

                    $path = $image->store("projects", "public");

                    if (!$path) {
                        throw new \Exception("مشكلة في حفظ الصورة");
                    }

                    $paths[] = $path;

                    // حفظ مسار الصورة في قاعدة البيانات
                    $project->images()->create([
                        "path" => $path
                    ]);
                }
            }

        });

        // حذف الصور القديمة بعد نجاح الـ Transaction
        if ($request->hasFile("images") && !empty($oldPaths)) {
            Storage::disk("public")->delete($oldPaths);
        }

        return $this->apiResponse(
            new prjectResource($project->load("images")),
            "تمت العملية بنجاح",
            200
        );

    } catch (\Throwable $e) {

        // حذف الصور الجديدة لو حصل خطأ
        if (!empty($paths)) {
            Storage::disk("public")->delete($paths);
        }

        return response()->json([
            'error' => get_class($e),
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
        ], 500);
    }
}


    /**
     * Remove the specified resource from storage.
     */

public function destroy(string $project_name)
{
    $project = Project::where("project_name", $project_name)
        ->with("images")
        ->first();

    if (!$project) {
        return $this->apiResponse(null, "لا يوجد بيانات", 404);
    }

    // استخراج مسارات الصور القديمة
    $oldPaths = $project->images->pluck('path')->all();

    try {

        DB::transaction(function () use ($project) {

            // حذف سجلات الصور المرتبطة بالمشروع
            $project->images()->delete();

            // حذف المشروع
            $project->delete();

        });

        // حذف ملفات الصور من Storage بعد نجاح Transaction
        if (!empty($oldPaths)) {
            Storage::disk("public")->delete($oldPaths);
        }

        return $this->apiResponse(
            null,
            "تم حذف المشروع بنجاح",
            200
        );

    } catch (\Throwable $e) {

        return response()->json([
            'error' => get_class($e),
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
        ], 500);
    }
}

}

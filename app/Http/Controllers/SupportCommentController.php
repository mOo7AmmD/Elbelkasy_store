<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\supportResource;
use App\Models\SupportComments;
use App\Models\SupportPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class SupportCommentController extends Controller
{
    use apiResponse;
    
    public function store(Request $request){

    }
    public function update(Request $request,string $id){
        $post=SupportPost::where("id",$id)->with("comments")->first();
        if(!$post){
            return $this->apiResponse(null,"بيانات غير موجوده ",404);
        }
        $validate=Validator::make($request->all(),[
            "body"=>"required|min:3|unique:support_comments,body"
        ]);
        if($validate->fails()){
            return $this->apiResponse($validate->errors(),"مشاكل مدخلات",422);
        }
        $validated=$validate->validated();
        $post->comments()->create([
            'support_post_id'=>$id,
            'user_id'=>auth("api")->id()?:"gest",
            'body'=>$validated['body'],
        ]);
        Cache::forget("support");
        if(!$post){
            return $this->apiResponse(null,"حدثت مشكله حاول مره اخري ",500);
        }
        return $this->apiResponse(new supportResource($post->load("comments")),"تمت العمليه بنجاح",201);

    }
    public function show(string $id){
        $comment=SupportComments::select("id",'support_post_id','body')->where("id",$id)->first();
        if(!$comment){
             return $this->apiResponse(null,"لايوجد بيانات",404);
        }
        if($comment->user_id !=auth('api')->id()){
            return $this->apiResponse(null,"لا يمكنك تعديل الكومنت",500);
        }
         return $this->apiResponse($comment,"تم استدعاؤ البيانات بنجاح",200);
        }
    public function edit(Request $request,string $id){
        $comment=SupportComments::select("id",'support_post_id','body')->where("id",$id)->first();
        if(!$comment){
            return $this->apiResponse(null,"لايوجد بيانات",404);
        }

            $validate=Validator::make($request->all(),[
            "body"=>"nullable|min:3|unique:support_comments,body,".$id
        ]);
        if($validate->fails()){
            return $this->apiResponse($validate->errors(),"مشاكل مدخلات",422);
        }
        $data=$validate->validated();
        $comment->fill($data);
        $textChange=$comment->isDirty();
        if(!$textChange){
            return $this->apiResponse(
                $comment,
                "لا يوجد اي تغييرات"
                ,200
            );

        }
        $prosecc=$comment->update($data);
        if(!$prosecc){
            return $this->apiResponse(null,"حدثت مشكله حاول مره اخري",500);
        }
        return $this->apiResponse($comment,"تم التحديث بنجاح",201);
    }
 }

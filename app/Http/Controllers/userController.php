<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;


class userController extends Controller
{
    use apiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user=User::all();
        if($user->isEmpty()){

            return $this->apiResponse($user,'there is no data',204);
            }
               return  UserResource::collection($user)->additional([
                    'message'=>"data is here by additional",
                    "status"=>200
               ]);
            // return response()->json([
            //     "data"=>UserResource::Collection($user),
            //     "message"=>"data is here by json",
            //     "status"=>200
            // ]);
    }



    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $validat= Validator::make($request->all(),[
    //         "name"=>"required|string|between:3,50",
    //         "email"=>"required|email|unique:users,email|between:12,150",
    //         "password"=>"required|between:6,50",
    //         'phone'=>"nullable|string|digits:11|unique:users,phone"
    //     ]);
    //     if($validat->fails()){
    //         return $this->apiResponse($validat->errors(),"validation error",422);
    //     }


    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return $this->apiResponse(
                null,
                'User not found',
                404
            );
        }
        return response()->json([
            'data'=>new UserResource($user),
            "message"=>'data is here ',
            'status'=>200,
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $user = User::find($id);

        if (!$user) {
            return $this->apiResponse(
                null,
                'User not found',
                404
            );
        }

        $validate=validator::make($request->all(),[
            "name"=>"nullable|string|min:3|max:20",
            "email"=>"nullable|min:12|max:150|unique:users,email,".$id,
            'phone' => 'nullable|string|digits:11|unique:users,phone,'.$id,
            'role'=>"nullable|in:user,admin"
        ]);


        if ($validate->fails()) {
        return $this->apiResponse($validate->errors(),'Validation error',422);
        }
        $user=User::findOrFail($id);
        $query=$user->update($validate->validated());
        if ($request->has('role')) {
            $user->role = $request->role;
            $user->save();
        }
        if($query){
            return $this->apiResponse(null,'data saved success',200);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    $user = User::find($id);

    if (!$user) {
        return $this->apiResponse(
            null,
            'User not found',
            404
        );
    }

    $process = $user->delete();

    if ($process) {
        return $this->apiResponse(
            null,
            'User deleted successfully',
            200
        );
    }

    return $this->apiResponse(
        null,
        'Failed to delete user',
        500
    );
}
}

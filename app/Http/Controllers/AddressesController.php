<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use App\Models\Addresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddressesController extends Controller
{
    use apiResponse;

    private function FindUserAddress(string $id){

       return $query=Address::where("user_id",auth('api')->id())
        ->where("id",$id)
        ->first();
    }
    public function index()
    {
        $user_id=auth('api')->id();
        $query=Address::where("user_id",$user_id)->get();
        if($query->isEmpty()){
            return $this->apiResponse(
                null,
                "there is no address in saved make one first",
                422
            );
        }
        return response()->json([
            "data"=>AddressResource::collection($query),
            "message"=>"address is herer",
            "ststus"=>200
        ],200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate=Validator::make($request->all(),[
            "name"=>"nullable|string|min:3|max:20",
            "phone"=>"required|string|digits:11",
            "city"=>"required|string",
            "area"=>"required|string",
            "street"=>"required|string",
            "building"=>"required|string",
            "floor"=>"nullable|string",
            "apartment"=>"nullable|string"
        ]);


        if($validate->fails()){
            return $this->apiResponse(
                $validate->errors(),
                "validation errors",
                422
            );
        }
            $validated=$validate->validated();
            $UserName=$validated['name']?? auth('api')->user()->name;
            $validated["name"]=$UserName;
             $validated["user_id"]=auth("api")->id();
             $query=Address::where("user_id",$validated["user_id"])
             ->where("city",$validated["city"])
             ->where("area",$validated["area"])
             ->first();
             if($query){
                return $this->apiResponse(
                    null,
                    "the address is saved alredy",
                    200
                );
             }
            $procces = Address::create($validated);
            if(! $procces){
                return $this->apiResponse(
                    null,
                    "data didn't saved successfully try again latter",
                    500
                );
                }
                return $this->apiResponse(
                    new AddressResource($procces),
                    "data saved successfully",
                    200
                );
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $Address=$this->FindUserAddress($id);
        if(! $Address){
            return $this->apiResponse(
                null,
                "address is no longer in db",
                404
            );
        }
        return $this->apiResponse(
            new AddressResource($Address),
            "address is here",
            200
        );
    }


    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, string $id)
{
    $validate = Validator::make($request->all(), [
        "name" => "nullable|string|min:3|max:20",
        "phone" => "nullable|string|digits:11",
        "city" => "nullable|string",
        "area" => "nullable|string",
        "street" => "nullable|string",
        "building" => "nullable|string",
        "floor" => "nullable|string",
        "apartment" => "nullable|string"
    ]);

    if ($validate->fails()) {
        return $this->apiResponse(
            $validate->errors(),
            "validation errors",
            422
        );
    }

    $validated = $validate->validated();

    if (empty($validated)) {
        return $this->apiResponse(
            null,
            "you must send at least one field to update",
            422
        );
    }

    $user_id = auth('api')->id();

    $address = Address::where('user_id', $user_id)
        ->where('id', $id)
        ->first();

    if (!$address) {
        return $this->apiResponse(
            null,
            "there is no address in DB",
            404
        );
    }

    $address->update($validated);

    return $this->apiResponse(
        new AddressResource($address),
        "address updated successfully",
        200
    );
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $address= $this->FindUserAddress($id);

        if(! $address){
            return $this->apiResponse(
                null,
            "there is no Address here",
            404
            );
            }
            $procces=$address->delete();
            return $this->apiResponse(
                null,
            "address removed successfully",
            200

            );
    }
}

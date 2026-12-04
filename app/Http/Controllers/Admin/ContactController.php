<?php

namespace App\Http\Controllers\Admin;

use App\apiResponse;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller

{
    use apiResponse ;
    public function index(){

    }
    public function show(string $id){
        $user_id=auth("api")->id();
        if(!$user_id){
            return $this->apiResponse(null,"الزائر لا تحفظ له رسائل",404);
        }
        // $contact=Contact::where("id",$id)->where()
    }
    public function destroy(string $id){

    }

}

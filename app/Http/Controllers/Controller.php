<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

abstract class Controller
{
    public function validateRequest(Request $request, $validator){
        $validation = Validator::make($request->all(), $validator->rules());
        if($validation->fails()){
            return $validation->errors();
        }else{
            return true;
        }
    }
}

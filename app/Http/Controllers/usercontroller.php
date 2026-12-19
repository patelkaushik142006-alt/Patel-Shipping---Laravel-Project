<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class usercontroller extends Controller
{
    public function print(){
        return view("user");
    }
     public function show(Request $res){
        //  dd($res->email);
    User::create([
    'name'=>"kaushik",
    'email'=>$res->email,
    'password'=>$res->password
    
]);
    return redirect()->route("dashboard");
}
}
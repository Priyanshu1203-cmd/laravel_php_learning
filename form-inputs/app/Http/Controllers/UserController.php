<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller

{
    function addUser(Request $request){
        $request->validate([
            'username'=> 'required | min:3 | max:3',
            'email'=> 'required | email',
            'city'=> 'required | max:10 | uppercase',
            'skill'=> 'required'   
        ],[
            'username.required'=>'username can not be empty',
            'username.min'=>'username min characters should be 3', 
            'username.max'=>'username max character limit is 15',
            'email.email'=>'this is not valid',
            'city.uppercase'=>"city should be in uppercase only"
        ]
        
        );
    return $request;
    }
    //
}

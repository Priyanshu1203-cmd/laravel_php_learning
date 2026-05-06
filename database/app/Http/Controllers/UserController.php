<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    function queries(){
        // $result = DB::table('users')->get();
        // $result = DB::table('users')->where('phone','1234')->get();
        // $result = DB::table('users')->first();
        // $result = [$result];

        //Data insert function
        // $result = DB::table('users')->insert([
        //     'name'=>'insert1',
        //     'email'=> 'insert1@test.com',
        //     'phone' => '1122'
        // ]);

        // if ($result){
        //     return "Data Inserted";
        // }else{
        //     return "data not inserted";
        // }


        //Data update function
        // $result = DB::table('users')->where('name','insert1')->update(['phone'=>'1234']);

        
        // if ($result){
        //     return "Data Inserted";
        // }else{
        //     return "data not inserted";
        // }


        //Data delete function
        $result = DB::table('users')->where('name','B')->delete();

        
        if ($result){
            return "Data deleted";
        }else{
            return "data not deleted";
        }

        
        return view('users',['users'=>$result]);


        }
}

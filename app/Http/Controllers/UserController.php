<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use LDAP\Result;

class UserController extends Controller
{
    public function addUser(Request $request){
        return $request;
    }

    public function apiTest(){ 
        $response = Http::get('https://dummy-json.mock.beeceptor.com/posts'); 
        $response = $response->body();
        return view('test.api-test', ['data'=>json_decode($response)]); }
    
    public function queries(){
        $result = DB::table('students')->get(); //to gett all data from table
        // $result = DB::table('students')->where('name','ali')->get(); // to fetch name
        // $result = DB::table('students')->where('name','ali')->get(); 
        // $result = DB::table('students')->insert([             //insert data
        //     'name'=>'Dummy',
        //     'roll_number' => 987654,
        //     'reg_number' => '94584003',
        //     'phone' => '84594589',
        //     'marks' => 999,
        // ]);



        // $result = DB::table('students')->where('name','ali')
        // ->update([
        //     'roll_number' => 112233
        // ]);
        // if($result){
        //     return "Data Updated";
        // }else{
        //     return "Data not Updated";
        // }




        //  $result = DB::table('students')->where('name','ali')
        // ->delete();
        // if($result){
        //     return "Data Deleted";
        // }else{
        //     return "Data not Deleted";
        // }


        return view('students.index',['students'=>$result]);
    }
}

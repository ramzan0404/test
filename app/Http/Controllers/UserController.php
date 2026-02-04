<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    public function addUser(Request $request){
        return $request;
    }

    public function apiTest(){ 
        $response = Http::get('https://dummy-json.mock.beeceptor.com/posts'); 
        $response = $response->body();
        return view('test.api-test', ['data'=>json_decode($response)]); }
}

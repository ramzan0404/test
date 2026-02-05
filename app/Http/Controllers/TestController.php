<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class TestController extends Controller
{
    public function modelQuery(){
        $response = Student::all();   //get() and  all() are same
        // $response = Student::get();
        // $response = Student::where('marks', 999)->get();                //return marks recods
        // $response = Student::find(1);
        // $response = [$response];      //for single data need to in array
        return view('students.index',['students'=>$response]);         
    }
}

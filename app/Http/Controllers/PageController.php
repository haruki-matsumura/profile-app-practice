<?php


namespace App\Http\Controllers;

class PageController extends Controller
{
    public function profile()
    {
        $name = '田中太郎';
        $age  ='25';
        $hobbies=['プログラミング','読書','旅行'];
        return view('profile',compact('name','age','hobbies'));
    }
    
}

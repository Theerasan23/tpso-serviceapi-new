<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // echo "Hello World!";
        return view('welcome_message');
    }

    public function test()
    {
        echo "Hello World!";
        // return view('welcome_message');
    }
}

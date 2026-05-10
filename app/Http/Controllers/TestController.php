<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\User;

class TestController extends Controller
{
    public function index()
    {
        $user = user::all();
        return view('test', compact('user'));
    }

   

}
    
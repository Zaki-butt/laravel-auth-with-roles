<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function index(){
        return view('user.index');
    }

    public function myTasks()
    {
        $tasks = Auth::user()->tasks; // Assuming you have a tasks relationship
        return view('user.tasks', compact('tasks'));
    }
}

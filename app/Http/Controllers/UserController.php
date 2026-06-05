<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        return view('user');
    }

    public function show($username, $email){
        return "The username is: {$username} and email is: {$email}";
    }

    public function showById($id){
        return "The suer with ID " . $id;
    }
}




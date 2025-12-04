<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DAdminController extends Controller
{
    public function index(){
        $data = [
            'title'     =>  'Dashboard Admin',
        ];
        return view('admin.dashboard',$data);
    }
}

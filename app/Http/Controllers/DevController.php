<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DevController extends Controller
{
    //
    public function cart()
    {
        $contentMain = null;

        return view("dev.cart",compact('contentMain'));
    }
}

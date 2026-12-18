<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shobhit;
use App\Models\ShobhitCategory;
class ShobhitController extends Controller
{

    public function index($slug)
    {
        $contentMain = ShobhitCategory::where('slug',$slug)->first();
        if(!$contentMain){
            return redirect()->route('shobhit-online');
        }
        $shobhitCategory = ShobhitCategory::all();
        $shobhits = Shobhit::where('category', $contentMain->id)->orderBy('created_at','desc')->get();
        return view('shobhit.index',compact('shobhits','contentMain','shobhitCategory'));
    }

    public function view($slug)
    {
        $shobhitCategory = ShobhitCategory::all();
        $contentMain = Shobhit::where('slug',$slug)->first();
        if(!$contentMain){
            return redirect()->route('shobhit-online');
        }
        return view('shobhit.view',compact('contentMain','shobhitCategory'));
    }
}

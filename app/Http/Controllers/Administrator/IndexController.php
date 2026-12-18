<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class IndexController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        $orders = Order::all();
        $pending = Order::where('status','pending')->count();
        $success = Order::where('status','success')->whereNotNull('payment_id')->count();
        $erpStatusFailed = Order::where('erp_status','0')->where('status','success')->count();
        $totalAmount = Order::where('status', 'success')->sum('amount');
        $admissions = Order::where('status','success')->whereNotNull('student_code')->whereNotNull('payment_id')->where('erp_status','1')->count();
        return view('administrator.dashboard',compact('orders','pending','totalAmount','success','admissions','erpStatusFailed'));
    }

    
}

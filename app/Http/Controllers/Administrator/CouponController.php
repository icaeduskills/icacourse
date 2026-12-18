<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index()
    {

        try {
            $coupons = Coupon::all();
            return view('administrator.coupons.index', compact('coupons'));

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            return view('administrator.coupons.add');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }

    }

    public function show($uuid)
    {
        try {
            $coupon = Coupon::where('uuid', $uuid)->first();
            return view('administrator.coupons.show', compact('coupon'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'code' => 'required',
                'discount' => 'required',
                'discount_type' => 'required',
                'message' => 'required',
                'number_of_use' => 'required',
                'expire_date' => 'required',
                'status' => 'required',
            ]);

            if (!Coupon::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record!');
            }
            return redirect()->back()->with('message', 'Record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'code' => 'required',
                'discount' => 'required',
                'discount_type' => 'required',
                'message' => 'required',
                'number_of_use' => 'required',
                'expire_date' => 'required',
                'status' => 'required',
                'uuid' => 'required|exists:coupons,uuid',
            ]);

            $coupon = Coupon::where('uuid', $data['uuid'])->first();
            if (!$coupon->update($data)) {
                return redirect()->back()->with('error', 'Failed to update coupon!');
            }

            return redirect()->back()->with('message', 'Coupon updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:coupons,uuid',
        ]);
        $coupon = Coupon::where('uuid', $request->uuid)->first();
        if (!$coupon->delete()) {
            return redirect()->back()->with('error', 'Failed to delete record!');
        }
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function trash()
    {
        try {
            $coupons = Coupon::onlyTrashed()->get();
            return view('administrator.coupons.trash', compact('coupons'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:coupons,uuid',
        ]);
        $coupon = Coupon::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($coupon) {
            $coupon->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $coupons = Coupon::onlyTrashed()->get();
            foreach ($coupons as $coupon) {
                $coupon->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

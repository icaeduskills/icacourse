<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\VarthanaLoanApplicationForm;

class CartController extends Controller
{
    public $_statusOK = 200;
    public $_statusErr = 500;
    private $counter = 1;

    public function addToCart(Request $request)
    {
        try {
            $data = $request->all();
            $carts = ($request->cookie('cartItems')) ? json_decode($request->cookie('cartItems'), true) : [];
            $fee = explode(",", $data['course_fee_id']);
            $carts[$data['course_id']] = [
                'fee_id' => $fee[0],
                'selling_price' => $fee[1],
                'total_installment' => getFeeById($fee[0])->NoOfInstall
            ];
            $carts = json_encode($carts);
            return response($carts)->cookie('cartItems', $carts, 600000);
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function addAddonToCart(Request $request)
    {
        try {
            $data = $request->all();
            $carts = ($request->cookie('cartItems')) ? json_decode($request->cookie('cartItems'), true) : [];
            foreach ($data['addon_courses'] as $course_id => $course_fee_id) {
                $fee = explode(",", $course_fee_id);
                $carts[$course_id] = [
                    'parent_course_id' => $data['course_id'],
                    'fee_id' => $fee[0],
                    'selling_price' => $fee[1],
                    'total_installment' => getFeeById($fee[0])->NoOfInstall
                ];
            }
            if (!array_key_exists($data['course_id'], $carts)) {
                $fee = explode(",", $data['course_fee_id']);
                $carts[$data['course_id']] = [
                    'fee_id' => $fee[0],
                    'selling_price' => $fee[1],
                    'total_installment' => getFeeById($fee[0])->NoOfInstall
                ];
            }
            $carts = json_encode($carts);
            return redirect()->route('page-view', 'cart')->withCookie(cookie('cartItems', $carts, 600000));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function carts(Request $request)
    {
        $carts = json_decode($request->cookie('cartItems'), true);
    }

    public function removeFromCart(Request $request)
    {
        try {
            $data = $request->all();
            $carts = ($request->cookie('cartItems')) ? json_decode($request->cookie('cartItems'), true) : [];
            foreach ($carts as $course_id => $course_data) {
                if (array_key_exists('parent_course_id', $course_data) && $course_data['parent_course_id'] == $data['course_id']) {
                    unset($carts[$course_id]['parent_course_id']);
                    $carts[$course_id]['selling_price'] = getFeeById($course_data['fee_id'])->Down_Payment;
                }
            }
            unset($carts[$data['course_id']]);
            $carts = json_encode($carts);
            return response(true)->cookie('cartItems', $carts, 600000);
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function checkLoanEligibility($course_id)
    {
        $contentMain = (object) [
            'enable_otp' => get_theme_setting('enable_otp')
        ];
        $course_id = base64_decode($course_id);
        return view("cart.check-loan-eligibility", compact('course_id', 'contentMain'));
    }

    public function buyNow(Request $request)
    {
        try {
            $data = $request->all();
            $fee = explode(",", $data['course_fee_id']);
            $carts = [];
            $carts[$data['course_id']] = [
                'fee_id' => $fee[0],
                'selling_price' => $fee[1],
                'total_installment' => getFeeById($fee[0])->NoOfInstall
            ];
            $carts = json_encode($carts);
            return redirect()->route('checkout')->withCookie(cookie('cartItems', $carts, 600000));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }


    public function submitLoanEligibilityForm(Request $request)
    {
        try {
            $data = $request->all();
            VarthanaLoanApplicationForm::create($data);
            return redirect()->back()->with('message', 'Loan Application Form Submitted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function rename($filename)
    {
        if (!file_exists(public_path('upload/' . date("Y-m-d")) . '/' . $filename)) {
            return $filename;
        } else {
            if ($this->counter > 1) {
                $filenameArr = explode("-", $filename);
                $filenameArr['0'] = $this->counter;
                $filename = implode("-", $filenameArr);
            } else {
                $filename = $this->counter . '-' . $filename;
            }
            $this->counter++;
            return $this->rename($filename);
        }
    }
}

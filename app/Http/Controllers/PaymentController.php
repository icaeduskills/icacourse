<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Mail\Invoice;
use Illuminate\Support\Facades\Mail;
use App\Trait\admissionProcess;
use App\Trait\PaymentStatusUpdate;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Student;
use App\Models\Webinar;

class PaymentController extends Controller
{
    use admissionProcess, PaymentStatusUpdate;

    public function success(Request $request)
    {
        try {
            $postContent = $request->all();
            $contentMain = (object) [
                'enable_otp' => get_theme_setting('enable_otp')
            ];

            $orderData = [];
            switch (get_theme_setting('payment_gateway_option')) {
                case 'phonepe':                    
                    $orderData = $this->responseFromPhonepe($postContent);
                    break;
                default:
                    $orderData = $this->responseFromCcavenue($postContent);
                    break;
            }
            if (strtolower($orderData['status']) != "success") {
                return Http::post(route('payment-failed'), $postContent);
            }

            $order = Order::where('order_id', $orderData['order_id'])->first();
            $order->update($orderData);
            $erp = $this->erpPushProcess($orderData['order_id']);
            if (!$erp) {
                return Http::post(route('payment-failed'), ['status' => 'failure']);
            }

            if ($order->coupon != null) {
                $this->updateCouponUse($order->coupon);
            }

            $this->invoice($orderData['order_id']);
            return redirect()->route('page-view', 'payment-success');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }

    }

    public function failed(Request $request)
    {
        try {
            $postContent = $request->all();
            $contentMain = (object) [
                'enable_otp' => get_theme_setting('enable_otp')
            ];

            if (isset($postContent["encResp"]) && $postContent["encResp"] != '') {
                $workingKey = '69E5D32F26D61263CCC4B0CC40C5689C';		//Working Key should be provided here.
                $rcvdString = decryption($postContent["encResp"], $workingKey);		//Crypto Decryption used as per the specified working key.
                $order_status = "";
                $decryptValues = explode('&', $rcvdString);
                $dataSize = sizeof($decryptValues);
                $responseData = array();
                for ($i = 0; $i < $dataSize; $i++) {
                    $payment = explode('=', $decryptValues[$i]);
                    $responseData[$payment[0]] = $payment[1];
                    if ($i == 3)
                        $order_status = $payment[1];
                }
                //Update Gateway Response
                $order = Order::where('order_id', $responseData['order_id'])->first();
                $orderData = [
                    'status' => strtolower($responseData['order_status']),
                    'gateway_response' => json_encode($responseData)
                ];
                $order->update($orderData);

            }


            return view('payment.failed', compact('contentMain'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function invoice($order_id)
    {
        $order = Order::where('order_id', $order_id)->first();
        $orderItem = OrderItem::where('order_id', $order->id)->get();
        $student = Student::find($order->profile_id);
        $items = [];
        $totalCourseFee = 0;
        foreach ($orderItem as $key => $item) {
            $items[$key]['name'] = getCourseById($item->course_id)->name;
            $items[$key]['amount'] = $item->amount;
            $totalCourseFee += getFeeById($item->fee_id)->Down_Payment;
        }
        $invoiceData = [
            'payment_id' => $order->payment_id,
            'student_code' => $order->student_code,
            'date' => date('d M,Y', strtotime($order->created_at)),
            'first_name' => $student->first_name,
            'last_name' => $student->last_name,
            'mobile' => $student->mobile,
            'address' => $student->address,
            'state' => $student->state,
            'city' => $student->city,
            'pincode' => $student->pincode,
            'order_items' => $items,
            'amount' => $order->amount,
            'totalCourseFee' => $totalCourseFee,
            'discount' => $order->discount,
        ];
        $mail = Mail::to($student->email, $student->first_name . ' ' . $student->last_name)->send(new Invoice($invoiceData));
    }

    public function webinarSuccess(Request $request)
    {
        try {
            $postContent = $request->all();
            $contentMain = (object) [
                'enable_otp' => get_theme_setting('enable_otp')
            ];

            $workingKey = get_theme_setting('ccavenue_working_key');		//Working Key should be provided here.
            $rcvdString = decryption($postContent["encResp"], $workingKey);		//Crypto Decryption used as per the specified working key.
            $order_status = "";
            $decryptValues = explode('&', $rcvdString);
            $dataSize = sizeof($decryptValues);
            $responseData = array();
            for ($i = 0; $i < $dataSize; $i++) {
                $payment = explode('=', $decryptValues[$i]);
                $responseData[$payment[0]] = $payment[1];
                if ($i == 3)
                    $order_status = $payment[1];
            }

            $order = Webinar::where('order_id', $responseData['order_id'])->first();
            $orderData = [
                'payment_id' => $responseData['tracking_id'],
                'payment_mode' => $responseData['payment_mode'],
                'status' => strtolower($responseData['order_status']),
                'gateway_response' => json_encode($responseData)
            ];
            $order->update($orderData);
            if ($responseData['order_status'] != "Success") {
                return Http::post(route('payment-failed'), ['status' => 'failure']);
            }
            return redirect()->route('page-view', 'webinar-payment-success');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }

    }

    public function webinarFailed(Request $request)
    {
        try {
            $postContent = $request->all();
            $contentMain = (object) [
                'enable_otp' => get_theme_setting('enable_otp')
            ];

            if (isset($postContent["encResp"]) && $postContent["encResp"] != '') {
                $workingKey = get_theme_setting('ccavenue_working_key');		//Working Key should be provided here.
                $rcvdString = decryption($postContent["encResp"], $workingKey);		//Crypto Decryption used as per the specified working key.
                $order_status = "";
                $decryptValues = explode('&', $rcvdString);
                $dataSize = sizeof($decryptValues);
                $responseData = array();
                for ($i = 0; $i < $dataSize; $i++) {
                    $payment = explode('=', $decryptValues[$i]);
                    $responseData[$payment[0]] = $payment[1];
                    if ($i == 3)
                        $order_status = $payment[1];
                }

                $order = Order::where('order_id', $responseData['order_id'])->first();
                $orderData = [
                    'status' => strtolower($responseData['order_status']),
                    'gateway_response' => json_encode($responseData)
                ];
                $order->update($orderData);
            }
            return view('payment.failed', compact('contentMain'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }
}

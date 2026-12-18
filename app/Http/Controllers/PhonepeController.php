<?php

namespace App\Http\Controllers;

use App\Services\PhonePeService;
use App\Models\Order;
use App\Models\Webinar;
use App\Models\Student;
use App\Models\OrderItem;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhonePe\payments\v2\models\request\builders\StandardCheckoutPayRequestBuilder;
use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\Env;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cookie;

class PhonepeController extends Controller
{
    public function pay(Request $request)
    {

        $clientId = get_theme_setting('phonepe_client_id'); // Replace with your Client ID
        $clientVersion = '1';           // Replace with your Client Version
        $clientSecret = get_theme_setting('phonepe_client_secret'); // Replace with your Client Secret
        $env = Env::PRODUCTION;  // Use Env::PRODUCTION for live environment

        $client = StandardCheckoutClient::getInstance(
            $clientId,
            $clientVersion,
            $clientSecret,
            $env
        );

        $merchantOrderId = "order_" . random_strings(14);
        $amount = 100; // Amount in paisa (e.g., 1000 = ₹10.00)
        $redirectUrl = route('phonepe.callback', ['merchantOrderId' => $merchantOrderId]); 
        $message = "Your order details";

        $payRequest = StandardCheckoutPayRequestBuilder::builder()
            ->merchantOrderId($merchantOrderId)
            ->amount($amount)
            ->redirectUrl($redirectUrl)
            ->message($message)  //Optional Message
            ->udf1('udf1')
            ->udf2('udf2')
            ->udf3('udf3')
            ->udf4('udf4')
            ->udf5('udf5')
            ->build();
        try {
            $payResponse = $client->pay($payRequest);

            // Handle the response
            if ($payResponse->getState() === "PENDING") {
                // Redirect the user to the PhonePe payment page
                return redirect()->to($payResponse->getRedirectUrl());
            } else {
                // Handle the error (e.g., display an error message)
                echo "Payment initiation failed: " . $payResponse->getState();
            }
        } catch (\PhonePe\common\exceptions\PhonePeException $e) {
            // Handle exceptions (e.g., log the error)
            echo "Error initiating payment: " . $e->getMessage();
        }
    }

    public function return(Request $request, PhonePeService $phonePe)
    {
        $merchantOrderId = $request->input('merchantOrderId') ?? $request->input('orderId') ?? $request->input('transactionId');

        if (!$merchantOrderId) {
            return redirect()->route('payment-failed');
        }

        $status = $phonePe->checkStatus($merchantOrderId);
        $state = strtoupper($status['state'] ?? 'FAILED');

        if ($state === 'COMPLETED' || $state === 'SUCCESS') {
            // Check for standard Order
            $order = Order::where('order_id', $merchantOrderId)->first();
            if ($order) {
                $orderData = [
                    'payment_id' => $status['payment_id'] ?? $merchantOrderId,
                    'payment_mode' => $status['payment_mode'] ?? 'PhonePe',
                    'status' => 'success',
                    'gateway_response' => json_encode($status)
                ];
                $order->update($orderData);

                try {
                    $paymentController = new PaymentController();
                    $paymentController->erpPushProcess($merchantOrderId);

                    if (!empty($order->coupon)) {
                        $paymentController->updateCouponUse($order->coupon);
                    }

                    $paymentController->invoice($merchantOrderId);
                } catch (\Throwable $e) {
                    Log::error("PhonePe Return Post-Processing Error: " . $e->getMessage());
                }

                return redirect()->route('page-view', 'payment-success');
            }

            // Check for Webinar
            $webinar = Webinar::where('order_id', $merchantOrderId)->first();
            if ($webinar) {
                $webinarData = [
                    'payment_id' => $status['payment_id'] ?? $merchantOrderId,
                    'payment_mode' => $status['payment_mode'] ?? 'PhonePe',
                    'status' => 'success',
                    'gateway_response' => json_encode($status)
                ];
                $webinar->update($webinarData);
                return redirect()->route('page-view', 'webinar-payment-success');
            }
        }

        // Handle Failed Order
        $order = Order::where('order_id', $merchantOrderId)->first();
        if ($order) {
            $order->update([
                'status' => 'failed',
                'gateway_response' => json_encode($status)
            ]);
        }

        $webinar = Webinar::where('order_id', $merchantOrderId)->first();
        if ($webinar) {
            $webinar->update([
                'status' => 'failed',
                'gateway_response' => json_encode($status)
            ]);
        }

        $contentMain = (object) [
            'enable_otp' => get_theme_setting('enable_otp')
        ];

        return view('payment.failed', compact('contentMain'));
    }

    public function callback(Request $request, PhonePeService $phonePe)
    {
        try {
            $data = $request->all();
            $merchantOrderId = $request->input('merchantOrderId') ?? $request->input('orderId'); 
            if ($merchantOrderId) {
                $statusCheckResponse = $phonePe->checkStatus($merchantOrderId);
                $state = strtoupper($statusCheckResponse['state'] ?? '');
                if($state === 'COMPLETED' || $state === 'SUCCESS') {
                    $order = Order::where('order_id', $merchantOrderId)->first();
                    if($order && $order->status !== 'success') {
                        $updatedData = [
                            'payment_id' => $statusCheckResponse['payment_id'],
                            'payment_mode' => $statusCheckResponse['payment_mode'] ?? 'PhonePe',
                            'status' => 'success',
                            'gateway_response' => json_encode($statusCheckResponse)
                        ];
                        if(!$order->update($updatedData)){
                            return redirect()->route('page-view', 'payment-failed');
                        }
                    }
                }
            }
            exit;
            return redirect()->route('page-view', 'payment-success');
        } catch (\Throwable $e) {
            return response()->json([
                'status' => $e->getMessage()
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function phonepeCoursePurchese(Request $request, PhonePeService $phonePe)
    {
        try {
           $postData = $request->all();
            $request->validate(
                [
                    'first_name' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z\s]+$/'],
                    'last_name' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z\s]+$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'date_of_birth' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . Carbon::now()->subYears(15)->format('Y-m-d')],
                    'state' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'city' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'address' => ['required', 'max:255', 'regex:/^[A-Za-z0-9,\-\/\.\s]+$/'],
                    'pincode' => ['required', 'max:6', 'regex:/^[1-9][0-9]{5}$/']
                ],
                [
                    'first_name' => 'Enter your first name properly',
                    'last_name' => 'Enter your last name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid Email.',
                    'date_of_birth' => 'Your minimum age should be 15 year',
                    'state' => 'Select valid State.',
                    'city' => 'Select valid City.',
                    'address' => 'Enter valid current Address.',
                    'pincode' => 'Enter valid area pincode.',
                ]
            );
            $additionalData = [
                'guardian_name' => 'Parent',
                'language' => 'Hindi-English',
                'qualification' => 10
            ];
            $studentData = array_merge($additionalData, $postData);
            $student = Student::where('mobile', $postData['mobile'])->first();
            if (!$student) {
                $student = Student::create($studentData);
            }
            $student->update($studentData);
            Cookie::queue('student', json_encode($student), 6000000000);
            $amount = 0;
            foreach (json_decode($postData["course_id"]) as $key => $course_id) {
                $course = getCourseById($course_id);
                $fee = getOneTimePayFee($course->erp_course_id);
                $amount += $fee->Down_Payment;
            }

            $order_id = "order_" . random_strings(14);
            $orderData = [
                "order_id" => $order_id,
                "profile_id" => $student->id,
                "coupon" => "AIWEBINAER",
                "amount" => $postData['amount'],
                "discount" => $postData['discount'],
                "source" => "SEO",
            ];
            $order = Order::create($orderData);
            if (!$order) {
                return redirect()->back()->with('message', 'Failed to create order! Please try again');
            }
            $orderItem = [];
            foreach (json_decode($postData["course_id"]) as $key => $course_id) {
                $course = getCourseById($course_id);
                $fee = getOneTimePayFee($course->erp_course_id);
                $orderItem[] = [
                    'order_id' => $order->id,
                    'course_id' => $course_id,
                    'fee_id' => $fee->FeeID,
                    'amount' => $fee->Down_Payment - $postData['discount'],
                    'discount' => $postData['discount'],
                ];
            }


            foreach ($orderItem as $key => $item) {
                $orderItem = OrderItem::create($item);
                if (!$item) {
                    return redirect()->back()->with('message', 'Failed to purchase course! Please try again');
                }
            }
            $url = $phonePe->createPayment($order);
            return view('payment.phonepe_checkout', ['redirectUrl' => $url, 'orderId' => $order_id]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, 200);
        }
    }

    public function status($order_id, PhonePeService $phonePe) {
        try {
            $response = $phonePe->checkStatus($order_id);
            return response()->json($response);
        } catch (\Throwable $th) {
            return response()->json($th);
        }
    }
}
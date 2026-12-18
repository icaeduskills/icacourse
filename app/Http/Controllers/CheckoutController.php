<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Trait\afterLeadSubmit;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\App;
use App\Models\Lead;
use App\Models\Student;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use App\Services\PhonePeService;

class CheckoutController extends Controller
{
    use afterLeadSubmit;
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function studentValidate()
    {
        try {
            $contentMain = (object) [
                'enable_otp' => get_theme_setting('enable_otp')
            ];


            return view('checkout.validate', compact('contentMain'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function validateLead(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate(
                [
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                ],
                [
                    'mobile' => 'Enter your valid mobile number.',
                ]
            );
            $student = Student::where('mobile', $data['mobile'])->first();

            if ($student) {
                Cookie::queue('student', json_encode($student), 6000000000);
                return redirect()->route('checkout-to-payment');
            }

            $student = [
                'mobile' => $data['mobile'],
            ];

            Cookie::queue('student', json_encode($student), 6000000000);
            return redirect()->route('checkout');
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function show()
    {
        try {
            $contentMain = (object) [
                'enable_otp' => get_theme_setting('enable_otp')
            ];
            $studentData = json_decode(Cookie::get('student'), true);
            if (!Cookie::has('student')) {
                return redirect()->route('validate');
            }
            if (isset($studentData['mobile'])) {
                $student = Student::where('mobile', $studentData['mobile'])->first();
                if ($student) {
                    return redirect()->route('checkout-to-payment');
                }
            }

            return view('checkout.show', compact('contentMain'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function paymentStep()
    {
        try {
            $contentMain = (object) [
                'enable_otp' => get_theme_setting('enable_otp')
            ];
            $studentData = json_decode(Cookie::get('student'), true);
            return view('checkout.payment', compact('contentMain'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function leadCaptureFromCheckout(Request $request)
    {
        try {

            $postData = $request->all();
            $nameArray = explode(" ", $postData["full_name"]);
            $postData["first_name"] = current(explode(" ", $postData["full_name"]));
            unset($nameArray["0"]);
            $postData["last_name"] = implode(" ", $nameArray);
            $lead = Lead::create($postData);

            $updateData['otp_status'] = "1";
            $ee = $this->b2cLeadCaptureLeadToExtraage($lead);
            $updateData['crm_status'] = ($ee['result'] == "Success") ? '1' : '0';
            $updateData['crm_response'] = $ee;

            //$cogno = $this->cognoai_api_calling($lead);
            $updateData['whatsapp_status'] = "0";//($cogno['status'] == "200")?'1':'0';

            $thankYou = $this->thankyouNotication($lead);
            $updateData['message_status'] = ($thankYou['statusCode'] == "200") ? '1' : '0';

            $brevo = $this->sendEmailBrochureByBrevo($lead);
            $updateData['mail_status'] = (isset($brevo['messageId'])) ? '1' : '0';
            $lead->update($updateData);

            $studentData = [
                'first_name' => $lead->first_name,
                'last_name' => $lead->last_name,
                'mobile' => $lead->mobile,
                'email' => $lead->email,
                'state' => $lead->state,
                'city' => $lead->city,
                'pincode' => $lead->pincode,
            ];
            $student = Student::where('mobile', $lead->mobile)->first();
            if (!$student) {
                $student = Student::create($studentData);
            }
            $student->update($studentData);
            Cookie::queue('student', json_encode($student), 6000000000);
            return redirect()->route('checkout-to-payment');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function proceedToCheckout(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+(?:\s[A-Za-z]+){1,3}$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'state' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'city' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'address' => ['required', 'max:255', 'regex:/^[A-Za-z0-9,\-\/\.\s]+$/'],
                    'pincode' => ['required', 'max:6', 'regex:/^[1-9][0-9]{5}$/'],
                    'guardian_name' => ['required', 'regex:/^[A-Za-z]+(?:\s[A-Za-z]+){1,3}$/'],
                    'date_of_birth' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . Carbon::now()->subYears(12)->format('Y-m-d')],
                    'gender' => ['required', 'string'],
                    'qualification' => ['required', 'integer'],
                    'amount' => ['required'],
                    'language' => ['required', 'regex:/^[A-Za-z]+(?:-[A-Za-z]+)*$/'],
                ],
                [
                    'full_name' => 'Enter your name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid email address',
                    'guardian_name' => 'Enter your Gurdian name properly',
                    'date_of_birth' => 'Your age must be above 12 Years',
                    'pincode' => 'Enter your valid area pincode',
                ]
            );

            $cartItems = json_decode(Cookie::get('cartItems'), true);
            $studentData = json_decode(Cookie::get('student'), true);
            $student = Student::where('mobile', $studentData['mobile'])->first();

            $nameArray = explode(" ", $data["full_name"]);
            $data["first_name"] = current(explode(" ", $data["full_name"]));
            unset($nameArray["0"]);
            $data["last_name"] = implode(" ", $nameArray);
            if ($student) {
                $student->update($data);
                Cookie::queue('student', json_encode($student), 6000000000);
            }
            Cookie::queue('student', json_encode($student), 6000000000);
            $order_id = "order_" . random_strings(14);
            $orderData = [
                "order_id" => $order_id,
                "profile_id" => $student->id,
                "coupon" => $data['coupon_code'],
                "amount" => (int) round(base64_decode($data['amount'])),
                "discount" => $data['discount'],
                'coupon_discount' => $data['coupon_discount'],
                "source" => $data['utm_source'],
            ];
            $order = Order::create($orderData);
            if (!$order) {
                return redirect()->back()->with('message', 'Failed to create order! Please try again');
            }

            // Extra discount distribution logic
            $base_value = 0;
            if (isset($data['coupon_discount']) && $data['coupon_discount'] != '') {
                $base_value = intdiv($data['coupon_discount'], count($cartItems));
                $remainder = $data['coupon_discount'] % count($cartItems);
            }

            $orderItem = [];
            foreach ($cartItems as $key => $value) {
                //$course = getCourseById($key);
                $fee = getFeeById($value['fee_id']);
                $discount = $fee->Down_Payment - $value['selling_price'];
                $net_selling_price = ($data['coupon_discount']) ? $value['selling_price'] - $base_value : $value['selling_price'];
                $orderItem[] = [
                    'order_id' => $order->id,
                    'course_id' => $key,
                    'fee_id' => $value['fee_id'],
                    'amount' => $net_selling_price,
                    'discount' => $discount,
                    'coupon_discount' => $base_value,
                ];
            }

            // Extra discount remainder adjustment
            if (isset($data['coupon_discount']) && $data['coupon_discount'] != '') {
                $orderItem[count($cartItems) - 1]['coupon_discount'] += $remainder;
                $orderItem[count($cartItems) - 1]['amount'] -= $remainder;
            }

            foreach ($orderItem as $key => $item) {
                $orderItem = OrderItem::create($item);
                if (!$item) {
                    return redirect()->back()->with('message', 'Failed to purchase course! Please try again');
                }
            }

           
            switch (get_theme_setting('payment_gateway_option')) {
                case 'phonepe':
                    $phonePe = new PhonePeService();
                    $url = $phonePe->createPayment($order);
                    return view('payment.phonepe_checkout', ['redirectUrl' => $url, 'orderId' => $order->order_id]);
                    break;
                default:
                     $this->payByCCAvenue($order,$student);
                    break;
            }
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, 200);
        }
    }

    public function payByPhonepe($order_id)
    {
        
    }

    public function payByCCAvenue($order,$student)
    {
          $ccAvenueBillingData = [
            'merchant_id' => get_theme_setting('ccavenue_merchant_id'),
            'order_id' => $order->order_id,
            'language' => "EN",
            'amount' => $order->amount,
            'currency' => "INR",
            'redirect_url' => route('payment-success'),
            'cancel_url' => route('payment-failed'),
            'billing_name' => $student->first_name . ' ' . $student->last_name,
            'billing_address' => $student->address,
            'billing_state' => getStateById($student->state)->name,
            'billing_city' => getCityById($student->city)->name,
            'billing_zip' => $student->pincode,
            'billing_country' => "India",
            'billing_tel' => $student->mobile,
            'billing_email' => $student->email,
        ];
        $merchant_data = '';
        $working_key = get_theme_setting('ccavenue_working_key');
        $access_code = get_theme_setting('ccavenue_access_code');
        foreach ($ccAvenueBillingData as $key => $value) {
            $merchant_data .= $key . '=' . urlencode($value) . '&';
        }
        $encrypted_data = encryption($merchant_data, $working_key);
        ?>
        <form method="post" name="redirect" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction">
            <input type="hidden" name="encRequest" value="<?php echo $encrypted_data ?>">
            <input type="hidden" name="access_code" value="<?php echo $access_code ?>">
        </form>
        <script language='javascript'>document.redirect.submit();</script>
        <?php
    }

    public function mail()
    {
        $data = [];
        $course = [];
        $order = Order::where('order_id', 'order_S6F218XUMV7PIK')->first();
        $orderItems = OrderItem::where('order_id', $order->id)->get();
        $course_fee = 0;
        foreach ($orderItems as $key => $item) {
            $amount = getFeeById($item->fee_id)->Down_Payment;
            $course_fee += $amount;
            $course[$key] = [
                'course' => getCourseById($item->course_id)->name,
                'amount' => number_format($amount)
            ];
        }

        $student = Student::find($order->profile_id);

        $data = [
            'student_code' => $order->student_code,
            'payment_id' => $order->payment_id,
            'date' => date('d/m/Y', strtotime($order->created_at)),
            'address' => $student->address,
            'state_name' => getStateById($student->state)->name,
            'city' => getCityById($student->city)->name,
            'pincode' => $student->pincode,
            'mobile' => $student->mobile,
            'email' => $student->email,
            'course' => $course,
            'course_fee' => number_format($course_fee),
            'total' => number_format($order->amount),
            'discount' => number_format($order->discount),
        ];
        return view('emails.invoice', compact('data'));
    }

    public function directCoursePurchese(Request $request)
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

            $ccAvenueBillingData = [
                'merchant_id' => "415669",
                'order_id' => $order_id,
                'language' => "EN",
                'amount' => $order->amount,
                'currency' => "INR",
                'redirect_url' => route('payment-success'),
                'cancel_url' => route('payment-failed'),
                'billing_name' => $student->first_name . ' ' . $student->last_name,
                'billing_address' => $student->address,
                'billing_state' => getStateById($student->state)->name,
                'billing_city' => getCityById($student->city)->name,
                'billing_zip' => $student->pincode,
                'billing_country' => "India",
                'billing_tel' => $student->mobile,
                'billing_email' => $student->email,
            ];

            $merchant_data = '';
            $working_key = '69E5D32F26D61263CCC4B0CC40C5689C'; //Shared by CCAVENUES
            $access_code = 'AVCT76JC54CI17TCIC'; //Shared by CCAVENUES
            foreach ($ccAvenueBillingData as $key => $value) {
                $merchant_data .= $key . '=' . urlencode($value) . '&';
            }
            $encrypted_data = encryption($merchant_data, $working_key); // Method for encrypting the data.
            ?>
            <form method="post" name="redirect"
                action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction">
                <?php
                echo "<input type=hidden name=encRequest value=$encrypted_data>";
                echo "<input type=hidden name=access_code value=$access_code>";
                ?>
            </form>
            <script language='javascript'>document.redirect.submit();</script>
            <?php

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, 200);
        }

    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Trait\afterLeadSubmit;
use App\Models\Contact;
use App\Models\Institute;
use App\Models\City;
use App\Mail\Invoice;
use Illuminate\Support\Facades\Mail;
use App\Models\Lead;
use App\Models\Coupon;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Webinar;

class IndexController extends Controller
{
    use afterLeadSubmit;
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function __construct()
    {
        //$this->middleware('auth');
    }

    public function index(Request $request)
    {
        try {
            $request->session()->get("userData");
            $contentMain = (object) ['enable_otp' => 1];
            return view("index", compact("contentMain"));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function submitMobileOtp(Request $request)
    {
        try {
            $data = $request->all();
            $otpvalue = rand(1111, 9999);
            $lastdigit = substr($data['mobile'], -4);

            $curl = curl_init();

            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=true&from=ICAEDU&to=" . $_POST["mobile"] . "&text=" . $otpvalue . "+is+your+One+Time+Password+%28OTP%29+for+course+enquiry+at+ICA+Edu+Skills+Pvt+Ltd.+for+the+mobile+number+xxxxxx" . $lastdigit . ".+Thank+you+for+your+inquiry.%0D%0A&dltContentId=1207173138503092263&dltPrincipalEntityId=1201159245568554682";

            $response = curl_function($url);

            $data = array(
                "lastdigit" => $lastdigit,
                "otp_value" => $otpvalue,
            );

            if ($response) {
                $data['status'] = "success";
            } else {
                $data['status'] = "failed";
            }

            return response()->json($data, $this->_statusOK);

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    function insertLeadRecord(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'state' => ['regex:/^[A-Za-z\s]+$/'],
                ],
                [
                    'full_name' => 'Enter your full name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid Email.',
                    'state' => 'Select valid state.',
                ]
            );

            $nameArray = explode(" ", $postData["full_name"]);
            $postData["first_name"] = current(explode(" ", $postData["full_name"]));
            unset($nameArray["0"]);
            $postData["last_name"] = implode(" ", $nameArray);
            $postData["agnyx_status"] = "0";
            $lead = Lead::create($postData);
            return response()->json($lead, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function captureLead(Request $request)
    {
        try {

            $postData = $request->all();
            if ($postData['lead_id']) {
                $lead = Lead::find($postData['lead_id']);
            }
            $updateData['otp_status'] = "1";
            $ee = $this->b2cLeadCaptureLeadToExtraage($lead);
            $updateData['crm_status'] = ($ee['result'] == "Success") ? '1' : '0';
            $updateData['crm_response'] = $ee;

            $agnyx = $this->b2cLeadCaptureLeadToAgnyx($lead);
            
            $updateData['agnyx_status'] = ($agnyx['code'] == 200)?"1":"0";
            $updateData['agnyx_response'] = $agnyx;

            //$cogno = $this->cognoai_api_calling($lead);
            $updateData['whatsapp_status'] = "0"; //($cogno['status'] == "200")?'1':'0';

            $thankYou = $this->thankyouNotication($lead);
            $updateData['message_status'] = ($thankYou['statusCode'] == "200") ? '1' : '0';

            $brevo = $this->sendEmailBrochureByBrevo($lead);
            $updateData['mail_status'] = (isset($brevo['messageId'])) ? '1' : '0';
            $lead->update($updateData);

            $student = Student::where('mobile', $lead->mobile)->first();
            if (!$student) {
                $student = [
                    'first_name' => $lead->first_name,
                    'last_name' => $lead->last_name,
                    'mobile' => $lead->mobile,
                    'email' => $lead->email,
                    'pincode' => $lead->pincode,
                ];
                Student::create($student);
            }

            Cookie::queue('student', json_encode($student), 6000000000);
            return redirect()->route('page-view', 'courses');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function saveContact(Request $request)
    {
        try {
            $postData = $request->all();
            $validatedData = $request->validate([
                "contact_first_name" => "required",
                "contact_last_name" => "required",
                "contact_email" => "required",
                "contact_subject" => "required",
                "contact_message" => "required",
            ]);

            Contact::create($postData);

            return redirect()->back()->with('message', 'Request has been submitted successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }

    }

    public function applyCouponCode(Request $request)
    {
        try {
            $data = $request->all();
            $totalAmount = totalCartAmount();
            $coupon = Coupon::where('code', $data['coupon_code'])->first();
            $couponResponse = [];
            if (!$coupon) {
                $couponResponse = [
                    'message' => "Coupon is invalid",
                    'status' => 0,
                ];
                return response()->json($couponResponse, "200");
            }

            $cartItems = json_decode(Cookie::get('cartItems'), true);
            if (!array_key_exists($coupon->course_id, $cartItems)) {
                $couponResponse = [
                    'message' => "Coupon is not valid for this course",
                    'status' => 0,
                ];
                return response()->json($couponResponse, "200");
            }

            if (strtotime(date("Y-m-d")) > strtotime($coupon->expire_date)) {
                $couponResponse = [
                    'message' => "Coupon is Expired",
                    'status' => 0,
                ];
                return response()->json($couponResponse, "200");
            }

            if ($coupon->number_of_use <= 0) {
                $couponResponse = [
                    'message' => "Coupon use limit exceed",
                    'status' => 0,
                ];
                return response()->json($couponResponse, "200");
            }

            $couponResponse = [
                'message' => "Coupon Applied",
                'offer_message' => $coupon->message,
                'status' => 1,
            ];

            if ($coupon->discount_type == "0") {
                $amount = $totalAmount - $coupon->discount;
                $couponResponse['display_discount'] = "₹" . number_format($coupon->discount) . "/-";
                $couponResponse['discount'] = $coupon->discount;
            } else {
                $amount = $totalAmount;
                $value = ($coupon->discount / 100) * $amount; // Calculate 20% of $total
                $amount = $amount - $value;
                $couponResponse['display_discount'] = "₹" . number_format($value) . "/- (" . $coupon->discount . "%)";
                $couponResponse['discount'] = round($value);
            }

            $couponResponse['amount'] = base64_encode($amount);
            $couponResponse['display_amount'] = "₹" . number_format($amount) . "/-";
            return response()->json($couponResponse, "200");

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function getCitiesByStateId(Request $request)
    {
        try {
            $data = $request->all();
            $cities = DB::table('cities')->where('state_id', $data['state'])->orderBy('name', 'asc')->get();
            return response()->json($cities, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function captureWebinar(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+(?:\s[A-Za-z]+){1,3}$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'state' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'city' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'address' => ['required', 'max:255', 'regex:/^[A-Za-z0-9,\-\s]+$/'],
                    'pincode' => ['required', 'max:6', 'regex:/^[1-9][0-9]{5}$/']
                ],
                [
                    'full_name' => 'Enter your full name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid Email.',
                    'state' => 'Select valid State.',
                    'city' => 'Select valid City.',
                    'address' => 'Enter valid current Address.',
                    'pincode' => 'Enter valid area pincode.',
                ]
            );

            $order_id = "order_" . random_strings(14);
            $data = [
                'full_name' => $postData['full_name'],
                'mobile_number' => $postData['mobile'],
                'email_address' => $postData['email'],
                'state_id' => $postData['state'],
                'city' => $postData['city'],
                'pincode' => $postData['pincode'],
                'utm_campaign' => $postData['utm_campaign'],
                'utm_source' => $postData['utm_source'],
                'lead_type' => $postData['lead_type'],
                'utm_device' => $postData['utm_device'],
                'utm_adgroup' => $postData['utm_adgroup'],
                'utm_content' => $postData['utm_content'],
                'utm_adset' => $postData['utm_adset'],
                'source_url' => $postData['source_url'],
                'amount' => (int) base64_decode("MTE3"),
                'order_id' => $order_id,
            ];


            $ragistration = Webinar::create($data);

            $ccAvenueBillingData = [
                'merchant_id' => get_theme_setting('ccavenue_merchant_id'),
                'order_id' => $ragistration->order_id,
                'language' => "EN",
                'amount' => $ragistration->amount,
                'currency' => "INR",
                'redirect_url' => route('weninar-payment-success'),
                'cancel_url' => route('weninar-payment-failed'),
                'billing_name' => $ragistration->full_name,
                'billing_address' => $postData['address'],
                'billing_state' => getStateById($ragistration->state_id)->name,
                'billing_city' => getCityById($ragistration->city)->name,
                'billing_zip' => $ragistration->pincode,
                'billing_country' => "India",
                'billing_tel' => $ragistration->mobile_number,
                'billing_email' => $ragistration->email_address,
            ];
            $merchant_data = '';
            $working_key = get_theme_setting('ccavenue_working_key'); //Shared by CCAVENUES
            $access_code = get_theme_setting('ccavenue_access_code'); //Shared by CCAVENUES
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
            return response()->json($e->getMessage(), $this->_statusOK);
        }
    }

    public function captureFreeWebinar(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+(?:\s[A-Za-z]+){1,3}$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'pincode' => ['required', 'max:6', 'regex:/^[1-9][0-9]{5}$/']
                ],
                [
                    'full_name' => 'Enter your full name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid Email.',
                    'pincode' => 'Enter valid area pincode.',
                ]
            );

            $data = [
                'full_name' => $postData['full_name'],
                'mobile_number' => $postData['mobile'],
                'email_address' => $postData['email'],
                'pincode' => $postData['pincode'],
                'utm_campaign' => $postData['utm_campaign'],
                'utm_source' => $postData['utm_source'],
                'lead_type' => $postData['lead_type'],
                'utm_device' => $postData['utm_device'],
                'utm_adgroup' => $postData['utm_adgroup'],
                'utm_content' => $postData['utm_content'],
                'utm_adset' => $postData['utm_adset'],
                'source_url' => $postData['source_url'],
                'amount' => "0",
            ];
            $ragistration = Webinar::create($data);
            return redirect()->back()->with('message', 'Seat Booked Successfully! <br>We will share the joining link with you soon via email and WhatsApp.');

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }


    public function testEmail()
    {
        try {
            $data = [
                "name" => "Akash Dutta",
                "email" => "akashdutta.icagroup@gmail.com",
                "brochure_path" => "",
            ];
            $mail = Mail::send('emails.test', $data, function ($m) use ($data) {
                $m->from('online@icacourse.in', 'ICA Edu Skils');
                $m->to($data['email'], $data['name'])->subject('Request Submitted Index!');
            });
            dd($mail);
            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
            var_dump($e);
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Mail\Invoice;
use App\Mail\LoanApplication;
use Illuminate\Support\Facades\Mail;
use App\Trait\admissionProcess;
use Carbon\Carbon;
use App\Models\BbaLoanApplication;
use App\Models\Student;
use App\Models\Order;
use App\Models\OrderItem;

class LoanController extends Controller
{
    use admissionProcess;
    public function eligibility()
    {
        return view('loan.eligibility');
    }

    public function submitEligibility(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'date_of_birth' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . Carbon::now()->subYears(15)->format('Y-m-d')],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'adhar_number' => ['required', 'regex:/^[2-9]{1}[0-9]{3}-[0-9]{4}-[0-9]{4}$/'],
                    'pan_number' => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
                    'address' => ['required'],
                    'guardian_name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                    'guardian_mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'guardian_adhar_number' => ['required', 'regex:/^[2-9]{1}[0-9]{3}-[0-9]{4}-[0-9]{4}$/'],
                    'guardian_pan_number' => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
                    //'bank_passbook' => ['required', 'file', 'mimes:pdf', 'max:2048'],
                    'loan_scheme' => ['required'],
                    'amount' => ['required']
                ],
                [
                    'full_name' => 'Enter your full name properly',
                    'email' => 'Enter valid Email.',
                    'mobile' => 'Enter valid adhar linked mobile number.',
                    'date_of_birth' => 'You age minumum 15 years required.',
                    'adhar_number' => 'Enter valid adhar number.',
                    'pan_number' => 'Enter valid PAN number.',
                ]
            );

            $data['first_name'] = current(explode(" ", $data['full_name']));
            $data['last_name'] = last(explode(" ", $data['full_name']));

            $student = Student::where('mobile', $data['mobile'])->first();
            if (!$student) {
                $student = Student::create($data);
                if (!$student) {
                    return redirect()->back()->withErrors(['error' => 'Failed to submit loan application record']);
                }
            }
            $data['profile_id'] = $student->id;
            $loanApplication = BbaLoanApplication::create($data);
            if (!$loanApplication) {
                return redirect()->back()->withErrors(['error' => 'Failed to submit loan application record']);
            }

            $order_id = "order_" . random_strings(14);
            $orderData = [
                "order_id" => $order_id,
                "profile_id" => $student->id,
                "coupon" => null,
                "amount" => (int) round(base64_decode($data['amount'])),
                "discount" => null,
                'coupon_discount' => null,
                "source" => $data['utm_source'],
            ];

            $order = Order::create($orderData);
            if (!$order) {
                return redirect()->back()->with('message', 'Failed to create order! Please try again');
            }
            $orderItem = [
                'order_id' => $order->id,
                'course_id' => $data['course_id'],
                'fee_id' => $data['fee_id'],
                'amount' => (int) round(base64_decode($data['amount'])),
                'discount' => 0,
                'coupon_discount' => 0,
            ];
            $orderItem = OrderItem::create($orderItem);
            $ccAvenueBillingData = [
                'merchant_id' => get_theme_setting('ccavenue_merchant_id'),
                'order_id' => $order_id,
                'language' => "EN",
                'amount' => base64_decode($data['amount']),
                'currency' => "INR",
                'redirect_url' => route('loan-payment-success'),
                'cancel_url' => route('loan-payment-failed'),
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
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function success(Request $request)
    {
        try {
            $postContent = $request->all();
            $workingKey = get_theme_setting('ccavenue_working_key');
            $rcvdString = decryption($postContent["encResp"], $workingKey);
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
            if (strtolower($responseData['order_status']) != "success") {
                return Http::post(route('loan-payment-failed'), $postContent);
            }

            $order = Order::where('order_id', $responseData['order_id'])->first();
            $orderData = [
                'payment_id' => $responseData['tracking_id'],
                'payment_mode' => $responseData['payment_mode'],
                'status' => strtolower($responseData['order_status']),
                'gateway_response' => json_encode($responseData)
            ];
            $order->update($orderData);
            $erp = $this->erpPushProcess($responseData['order_id']);

            if (!$erp) {
                return Http::post(route('loan-payment-failed'), $postContent);
            }
            $this->invoice($responseData['order_id']);
            $this->LoanApplicationMail($responseData['order_id']);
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
                $workingKey = '69E5D32F26D61263CCC4B0CC40C5689C';
                $rcvdString = decryption($postContent["encResp"], $workingKey);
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
                    'payment_mode' => $responseData['payment_mode'],
                    'gateway_response' => json_encode($responseData)
                ];
                $order->update($orderData);
            }
            return view('loan.failed', compact('contentMain'));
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

    public function LoanApplicationMail($order_id)
    {
        $order = Order::where('order_id', $order_id)->first();
        $orderItem = OrderItem::where('order_id', $order->id)->get();
        $student = Student::find($order->profile_id);
        $loanApplication = BbaLoanApplication::where('profile_id', $student->id)->first();
        $applicationData = [
            'student_code' => $order->student_code,
            'money_receipt' => $order->money_receipt,
            'full_name' => $loanApplication->full_name,
            'email' => $loanApplication->email,
            'mobile' => $loanApplication->mobile,
            'date_of_birth' => $loanApplication->date_of_birth,
            'adhar_number' => $loanApplication->adhar_number,
            'pan_number' => $loanApplication->pan_number,
            'address' => $loanApplication->address,
            'state' => getStateById($student->state)->name,
            'city' => getCityById($student->city)->name,
            'amount' => $order->amount,
            'order_id' => $order->order_id,
            'payment_id' => $order->payment_id,
            'bank_passbook' => $order->bank_passbook,
            'guardian_name' => $loanApplication->guardian_name,
            'guardian_mobile' => $loanApplication->guardian_mobile,
            'guardian_adhar_number' => $loanApplication->guardian_adhar_number,
            'guardian_pan_number' => $loanApplication->guardian_pan_number,
        ];
        $mail = Mail::to($loanApplication->email, $loanApplication->full_name)->send(new LoanApplication($applicationData));
        if ($mail) {
            return true;
        }
    }
}

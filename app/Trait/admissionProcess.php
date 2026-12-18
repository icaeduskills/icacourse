<?php

namespace App\Trait;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Student;
use App\Models\Coupon;

trait admissionProcess
{
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function erpPushProcessOnX999($order_id)
    {
        try {
            $order = Order::where('order_id', $order_id)->first();
            if (!$order) {
                return false;
            }

            if ($order->status != "success") {
                return false;
            }

            $orderItems = OrderItem::where('order_id', $order->id)->get();
            $student = Student::find($order->profile_id);
            $courseModule = [];
            foreach ($orderItems as $key => $item) {
                $course = getCourseById($item->course_id);
                $fee = getFeeById($item->fee_id);
                $next_installment = ($fee->Install_Payable == "Y") ? date('d/m/Y', strtotime('+1 month')) : '';
                $courseModule[$key] = (object) array(
                    "CourseId" => $course->erp_course_id,
                    "FeeID" => $item->fee_id,
                    "SoldAt" => $item->amount, // $fee->Course_Fees - ($item->discount + $item->coupon_discount),
                    "DwnPmt" => $item->amount,
                    "Rec_Amt" => $item->amount,
                    "InstStartMonth" => $next_installment,
                    "NoOfInstallment" => $fee->NoOfInstall,
                    "InstAmt" => $fee->InstallAmount,
                    "batchId" => "0",
                    "DisAdm" => ($item->discount + $item->coupon_discount),
                    "CouponCode" => $order->coupon
                );
            }
            $methodlist = ['UPI_QR' => "U", "UPI" => "U", "NET_BANKING"=>"O", "Unified Payments" => "U", "Net Banking" => "O", "Credit Card" => "M", "EMI" => "M", "Debit Card" => "P"];
            $admissionArray = (object) array(
                "authtoken" => "TEST001",
                "source" => "ICAJOBGUARANTEE",
                "Student_fname" => $student->first_name,
                "Student_lname" => $student->last_name,
                "Dob" => date("d/m/Y", strtotime($student->date_of_birth)),
                "Qualification" => $student->qualification,
                "Address1" => $student->address,
                "Address2" => "",
                "City" => $student->city,
                "State" => $student->state,
                "Pin" => $student->pincode,
                "Mobile" => $student->mobile,
                "Email" => $student->email,
                "Student_gender" => $student->gender,
                "WebSource" => $order->source,
                "CenterCode" => "K006",
                "EnquiryId" => null,
                "PaymentMode" => ($methodlist[$order->payment_mode]) ? $methodlist[$order->payment_mode] : "P",
                "ChqDrfNo" => $order->payment_id,
                "listCourse" => $courseModule,
                "contactCentre" => null
            );
            $data = json_encode($admissionArray);
            $url = "https://new.icaerp.com/api/online/saveEnquiryAdmission";
            $admission = curl_post_function($url, $data);
            if (isset($admission['ResponseCode']['0']) && $admission['ResponseCode']['0'] != "SUCCESS" || $admission['StudentCode'] == "") {
                return false;
            }
            $data = [
                'student_code' => $admission['StudentCode'],
                'money_receipt' => implode(", ", $admission['MoneyReceipt']),
                'erp_status' => "1",
                'erp_response' => $admission
            ];
            $order->update($data);
            return $admission;
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function erpPushProcess($order_id)
    {
        try {
            // Token
            $token_url = "https://new.icaerp.com/api/online/GetSecureAdmissionToken";
            $header = [
                "X-Api-Key: ABCD-XYZ-123-QRST",
                "X-Api-Secret: 9F3A-7B2C-8D4E-6A1B"
            ];
            $tokenResp = curl_post_function($token_url, null, $header);
            $token = $tokenResp['token'];

            $order = Order::where('order_id', $order_id)->first();
            if (!$order) {
                return false;
            }

            if ($order->status != "success") {
                return false;
            }
            $orderItems = OrderItem::where('order_id', $order->id)->get();
            $student = Student::find($order->profile_id);
            $courseModule = [];
            foreach ($orderItems as $key => $item) {
                $course = getCourseById($item->course_id);
                $fee = getFeeById($item->fee_id);
                $next_installment = ($fee->Install_Payable == "Y") ? date('d/m/Y', strtotime('+1 month')) : '';
                $courseModule[$key] = (object) array(
                    "CourseId" => $course->erp_course_id,
                    "FeeID" => $item->fee_id,
                    "SoldAt" => $item->amount, // $fee->Course_Fees - ($item->discount + $item->coupon_discount),
                    "DwnPmt" => $item->amount,
                    "Rec_Amt" => $item->amount,
                    "InstStartMonth" => $next_installment,
                    "NoOfInstallment" => $fee->NoOfInstall,
                    "InstAmt" => $fee->InstallAmount,
                    "batchId" => "0",
                    "DisAdm" => ($item->discount + $item->coupon_discount),
                    "CouponCode" => $order->coupon
                );
            }
            $methodlist = ['UPI_QR' => "U", "UPI_INTENT" => "U", "Unified Payments" => "U", "Net Banking" => "O",'NET_BANKING'=>"O", "Credit Card" => "M", "EMI" => "M", "Debit Card" => "P", "CARD" => "P"];
            $admissionArray = (object) array(
                "authtoken" => "TEST001",
                "source" => "ICAJOBGUARANTEE",
                "Student_fname" => $student->first_name,
                "Student_lname" => $student->last_name,
                "Dob" => date("d/m/Y", strtotime($student->date_of_birth)),
                "Qualification" => $student->qualification,
                "Address1" => $student->address,
                "Address2" => "",
                "City" => $student->city,
                "State" => $student->state,
                "Pin" => $student->pincode,
                "Mobile" => $student->mobile,
                "Email" => $student->email,
                "Student_gender" => $student->gender,
                "WebSource" => $order->source,
                "CenterCode" => "RT01",
                "EnquiryId" => null,
                "PaymentMode" => ($methodlist[$order->payment_mode]) ? $methodlist[$order->payment_mode] : "P",
                "ChqDrfNo" => $order->payment_id,
                "listCourse" => $courseModule,
                "contactCentre" => null
            );
            $url = "https://new.icaerp.com/api/online/saveEnquiryAdmissionSecure";
            $header = [
                "Authorization: Bearer $token",
                "Content-Type: application/json"
            ];

            $admission = curl_post_function($url, $admissionArray, $header);
            if (isset($admission['ResponseCode']['0']) && $admission['ResponseCode']['0'] != "SUCCESS" || $admission['StudentCode'] == "") {
                return false;
            }
            $data = [
                'student_code' => $admission['StudentCode'],
                'money_receipt' => implode(", ", $admission['MoneyReceipt']),
                'erp_status' => "1",
                'erp_response' => $admission
            ];
            $order->update($data);
            return $admission;
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function updateCouponUse($coupon)
    {
        $coupon = Coupon::where('code', $coupon)->first();
    }
}
<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\admissionProcess;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Student;
use Illuminate\Support\Facades\Mail;
use App\Mail\Invoice;


class AdmissionController extends Controller
{
    use admissionProcess;
    public function pushToERP(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'order_id' => 'required',
            ]);
            $erp = $this->erpPushProcess($data['order_id']);
            if (!$erp) {
                return redirect()->back()->withErrors('Failed to push on ERP');
            }

            return redirect()->back()->with('message', 'ERP pushed successfully!');

        } catch (\Illuminate\Database\QueryException $e) {

        }

    }

    public function sendInvoice(Request $request)
    {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'student_code' => 'required',
            ]);
            $order = Order::where('student_code', $data['student_code'])->first();
            if (!$order) {
                return redirect()->back()->withErrors('Order not found!');
            }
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
            return redirect()->back()->with('message', 'Invoice sent successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }

    }
}

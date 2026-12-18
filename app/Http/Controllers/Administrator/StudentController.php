<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentMeta;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        try {
            $students = Student::all();
            return view('administrator.students.index', compact('students'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function students()
    {
        try {
            $students = Student::all();
            return view('administrator.students.index', compact('students'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function add()
    {
        return view('administrator.students.add');
    }

    public function studentByCategory($role)
    {
        try {
            $students = Student::role($role)->get();
            return view('administrator.students.index', compact('students'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function view($uuid)
    {
        try {
            $value = Student::where('uuid', $uuid)->first();
            return view('administrator.students.view', compact('value'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function show($uuid)
    {
        try {
            $value = Student::where('uuid', $uuid)->first();

            $orders = Order::where('profile_id', $value->id)->get();
            return view('administrator.students.show', compact('value', 'orders'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }


    public function update(Request $request)
    {
        try {
            $data = $request->all();

            $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required',
                'mobile' => 'required',
                'uuid' => 'required|exists:students,uuid',
            ]);

            $student = Student::where('uuid', $data['uuid'])->first();
            if (!$student->update($data)) {
                return back()->with('error', 'Failed to update record');
            }
            return back()->with('message', 'record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function approve($id, $is_approve)
    {
        $student = Student::findOrFail($id);
        $student->is_approved = $is_approve;
        $student->save();
        return redirect()->back()->with('success', 'Student approved successfully.');
    }

    public function delete($id)
    {
        try {

            DB::transaction(function () use ($id) {
                OrderItem::whereIn('order_id', Order::where('profile_id', $id)->where('status', 'pending')->pluck('id'))->delete();
                Order::where('profile_id', $id)->delete();
            });
            $student = Student::findOrFail($id);
            $student->delete();
            return redirect()->back()->with('message', 'Student deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }
}
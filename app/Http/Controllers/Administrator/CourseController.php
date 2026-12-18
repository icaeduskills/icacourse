<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseType;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    //
    public function index()
    {
        try {
            $allcourses = Course::all();
            return view('administrator.courses.index', compact('allcourses'));

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function show($uuid)
    {
        try {
            $categories = CourseType::all();
            $course = Course::where('uuid', $uuid)->first();
            $course->subjects = json_decode($course->subjects);
            $course->faqs = json_decode($course->faqs);
            return view('administrator.courses.show', compact('course', 'categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'uuid' => 'required|exists:courses,uuid',
            ]);
            $data['subjects'] = isset($data['subjects']) ? json_encode($data['subjects']) : null;
            $course = Course::where('uuid', $data['uuid'])->first();
            if (!$course->update($data)) {
                return redirect()->back()->with('message', 'Failed to update record!');
            }

            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function syncCourseFees(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'uuid' => 'required|exists:courses,uuid',
            ]);
            $course = Course::where('uuid', $data['uuid'])->first();
            if (!$course) {
                return redirect()->back()->with('error', 'Course not found!');
            }
            $fee = DB::table('fees')->where('CourseId', $course->erp_course_id);
            if ($fee->count() > 0) {
                $fee->delete();
            }
            $status = [];
            $params = [
                'authtoken' => 'TEST001',
                'source' => 'ICAJOBGUARANTEE',
                'CentreCode' => 'RT01',
                'CourseId' => $course->erp_course_id
            ];
            $fees = curl_post_function('https://new.icaerp.com/api/online/Getfeecoursecenterwise', $params);
            foreach ($fees as $key => $value) {
                $value['CourseId'] = $course->erp_course_id;
                if (!DB::table('fees')->insert($value)) {
                    return redirect()->back()->withErrors(['error' => 'Failed to insert fees-' . $value['FeeID']]);
                }
            }
            return redirect()->back()->with('message', 'Course fees synced successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $trashedCourses = Course::onlyTrashed()->get();
            return view('administrator.courses.trash', compact('trashedCourses'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:courses,uuid',
        ]);
        $course = Course::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($course) {
            $course->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedCourses = Course::onlyTrashed()->get();
            foreach ($trashedCourses as $course) {
                $course->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}

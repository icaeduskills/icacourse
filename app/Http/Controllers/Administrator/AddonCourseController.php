<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\AddonCourse;
class AddonCourseController extends Controller
{
    
    public function save(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'addon_course' => 'required|string|max:255',
            'offer_price' => 'required|numeric',
            'selling_price' => 'required|numeric',
        ]);

        AddonCourse::create($request->all());

        return redirect()->back()->with('message', 'Addon Course added successfully!');
    }

    public function delete($id)
    {
        $addon = AddonCourse::findOrFail($id);
        
        $course_id = $addon->course_id;
        $addon->delete();

        return redirect()->back()->with('message', 'Addon Course deleted successfully.');
    }
}

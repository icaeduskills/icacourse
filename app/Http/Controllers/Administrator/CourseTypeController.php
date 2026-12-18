<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseType;

class CourseTypeController extends Controller
{
    public function index()
    {
        try {

            $courseType = CourseType::all();
            $listCourseType = CourseType::all();
            return view('administrator.coursetype.index', compact('courseType', 'listCourseType'));

        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }

    public function show($uuid)
    {
        try {
            $courseType = CourseType::where('uuid', $uuid)->first();
            $listCourseType = CourseType::all();

            return view('administrator.coursetype.show', compact('courseType', 'listCourseType'));
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
            ]);
            if (!CourseType::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record!');
            }
            return redirect()->back()->with('message', 'Record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
                'uuid' => 'required|exists:course_types,uuid',
            ]);
            $courseType = CourseType::where('uuid', $data['uuid'])->first();
            if (!$courseType->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }


    public function delete(request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'uuid' => 'required|exists:course_types,uuid',
            ]);
            $courseType = CourseType::where('uuid', $data['uuid'])->first();
            if (!$courseType->delete()) {
                return redirect()->back()->with('error', 'Failed to delete record!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $trashedCourseTypes = CourseType::onlyTrashed()->get();
            return view('administrator.coursetype.trash', compact('trashedCourseTypes'));
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:course_types,uuid',
        ]);
        $courseType = CourseType::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($courseType) {
            $courseType->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedCourseTypes = CourseType::onlyTrashed()->get();
            foreach ($trashedCourseTypes as $courseType) {
                $courseType->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}

<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShobhitCategory;

class ShobhitCategoryController extends Controller
{
    //
    public function index()
    {
        try {

            $shobhitCategory = ShobhitCategory::all();
            $listShobhitCategory = ShobhitCategory::all();
            return view('administrator.shobhit-category.index', compact('shobhitCategory', 'listShobhitCategory'));

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($uuid)
    {
        try {
            $shobhitCategory = ShobhitCategory::where('uuid', $uuid)->first();
            $listShobhitCategory = ShobhitCategory::all();
            return view('administrator.shobhit-category.show', compact('shobhitCategory', 'listShobhitCategory'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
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
            if (!ShobhitCategory::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record!');
            }
            return redirect()->back()->with('message', 'Page created successfully!');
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
                'status' => 'required',
                'uuid' => 'required|exists:shobhit_categories,uuid',
            ]);
            $shobhitCategory = ShobhitCategory::where('uuid', $data['uuid'])->first();
            if (!$shobhitCategory->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:shobhit_categories,uuid',
            ]);
            $shobhitCategory = ShobhitCategory::where('uuid', $request->uuid)->first();
            if (!$shobhitCategory->delete()) {
                return redirect()->back()->with('error', 'Failed to delete record!');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $shobhitCategory = ShobhitCategory::onlyTrashed()->get();
            return view('administrator.shobhit-category.trash', compact('shobhitCategory'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:shobhit_categories,uuid',
        ]);
        $shobhitCategory = ShobhitCategory::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$shobhitCategory->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedShobhitCategory = ShobhitCategory::onlyTrashed()->get();
            foreach ($trashedShobhitCategory as $shobhitCategory) {
                $shobhitCategory->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}

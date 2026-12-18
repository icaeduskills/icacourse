<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shobhit;
use App\Models\ShobhitCategory;

class ShobhitController extends Controller
{
    public function index()
    {

        try {
            $shobhits = Shobhit::all();
            return view('administrator.shobhits.index', compact('shobhits'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function add()
    {
        try {
            $categories = ShobhitCategory::all();
            return view('administrator.shobhits.add', compact('categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

    }
    public function show($uuid)
    {
        try {
            $shobhit = Shobhit::where('uuid', $uuid)->first();
            $categories = ShobhitCategory::all();
            return view('administrator.shobhits.show', compact('shobhit', 'categories'));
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
            ]);
            //    $data['category'] = json_encode($data['category']);
            if (!Shobhit::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record!');
            }
            return redirect()->back()->with('message', 'Record created successfully!');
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
                'uuid' => 'required|exists:shobhits,uuid',
            ]);
            $shobhit = Shobhit::where('uuid', $data['uuid'])->first();
            if (!$shobhit->update($data)) {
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
                'uuid' => 'required|exists:shobhits,uuid',
            ]);
            $shobhit = Shobhit::where('uuid', $request->uuid)->first();
            if (!$shobhit->delete()) {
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
            $shobhits = Shobhit::onlyTrashed()->get();
            return view('administrator.shobhits.trash', compact('shobhits'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:shobhits,uuid',
            ]);
            $shobhit = Shobhit::where('uuid', $request->uuid)->first();
            if (!$shobhit->restore()) {
                return redirect()->back()->with('error', 'Failed to restore record!');
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restoreAll()
    {
        try {
            $shobhits = Shobhit::onlyTrashed()->get();
            foreach ($shobhits as $shobhit) {
                $shobhit->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

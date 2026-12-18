<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;
use App\Models\FaqCategory;

class TagController extends Controller
{
    //
    public function index()
    {
        try {

            $tags = Tag::all();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.tags.index', compact('tags', 'faqs'));

        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }

    public function show($uuid)
    {
        try {
            $tag = Tag::where('uuid', $uuid)->first();
            $tags = Tag::all();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.tags.show', compact('tag', 'tags', 'faqs'));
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
            if (!Tag::create($data)) {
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
                'status' => 'required',
                'uuid' => 'required|exists:tags,uuid',
            ]);
            $tag = Tag::where('uuid', $request->input('uuid'))->first();

            if (!$tag->update($data)) {
                return redirect()->back()->with('message', 'Page updated successfully!');
            }
            return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:tags,uuid',
        ]);
        $tag = Tag::where('uuid', $request->input('uuid'))->first();
        if (!$tag->delete()) {
            return redirect()->back()->with('error', 'Failed to delete record');
        }
        return redirect()->back()->with('message', 'Tag updated successfully!');
    }
    public function trash()
    {
        try {
            $tags = Tag::onlyTrashed()->get();
            return view('administrator.tags.trash', compact('tags'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:tags,uuid',
        ]);
        $tags = Tag::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($tags) {
            $tags->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $tags = Tag::onlyTrashed()->get();
            foreach ($tags as $tag) {
                $tag->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

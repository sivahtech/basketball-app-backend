<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Policy;

class PageController extends Controller
{
    public function savePage(Request $request)
    {
        $content = $request->page_content;

        Policy::updateOrCreate([
            'type' => $request->type
        ],
        [
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('all.pages')->with('success', 'Successfully create page');
    }

    public function updatePage(Request $request)
    {
        Policy::updateOrCreate([
            'id' => $request->id
        ],
        [
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type
        ]);

        return redirect()->route('all.pages')->with('success', 'Successfully updated page');
    }

    public function updatePageView($id)
    {
        $page= Policy::where('id', $id)->first();
        
        return view('admin.all-pages.edit', compact('page'));
    }

    public function PageView($id)
    {
        $page= Policy::where('id', $id)->first();
        
        return view('admin.all-pages.view', compact('page'));
    }

    public function deletePage($id)
    {
        $page= Policy::findOrFail($id);

        $page->delete();
        
        return redirect()->route('all.pages')->with('success', 'Successfully deleted page');
    }

}
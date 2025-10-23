<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Policy;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.index');
    }

    public function allpages()
    {
        $Policy= Policy::get();
        
        return view('admin.all-pages.index', compact('Policy'));
    }

    public function addPage()
    {
        return view('admin.all-pages.create');
    }
}

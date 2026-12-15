<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SopSection;

class SopLibraryController extends Controller
{
    public function index()
    {
        $sections = SopSection::with('documents')->whereHas('documents')->orderBy('sort_order')->get();

        return view('admin.resource-library.index', compact('sections'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;  
use App\Models\Section;  
use App\Models\College;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::all();
        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        return view('sections.create');
    }

    public function store(Request $request)
    {
        Section::create($request->all());
        return redirect()->route('sections.index');
    }

    public function edit(Section $section)
    {
        return view('sections.edit', compact('section'));
    }

    public function update(Request $request, Section $section)
    {
        $section->update($request->all());
        return redirect()->route('sections.index');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index');
    }
}


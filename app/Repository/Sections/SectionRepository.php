<?php

namespace App\Repository\Sections;

use App\interfaces\Sections\SectionRepositoryinteface;
use App\Models\Doctor;
use App\Models\Section;

class  SectionRepository implements SectionRepositoryinteface{

    public function index()
    {
      $sections = Section::all();
      return view('Dashboard.Sections.index',compact('sections'));
    }

    public function store($request)
    {
        Section::create([
            'name' => $request->name,
        ]);

        session()->flash('add');
        return redirect()->route('section.index');
    }

    public function update($request)
    {
        $section=Section::findOrFail($request->id);
        $section->update([
            'name' => $request->name,
        ]);

        session()->flash('edit');
        return redirect()->route('section.index');
    }

    public function destroy($request)
    {
        $section=Section::findOrFail($request->id);
        $section->delete();
        session()->flash('delete');
        return redirect()->route('section.index');
    }


    public function show($id)
    {
        $doctors=Doctor::where('section_id',$id)->get();
        $section = Section::where('id',$id)->first();
        return view('dashboard.Sections.show_doctors',compact('doctors','section'));
    }
}

<?php

namespace App\Repository\Services;

use App\interfaces\Services\SingleServiceRepositoryinteface;
use App\Models\Doctor;
use App\Models\Section;
use App\Models\Service;

class  SingleServiceRepository implements SingleServiceRepositoryinteface{

    public function index()
    {
        $services = Service::all();
        return view('dashboard.Services.SingleServices.index',compact('services'));
    }

    public function store($request)
    {
            try {
                $SingleService = new Service();
                $SingleService->price = $request->price;
                $SingleService->description = $request->description;
                $SingleService->status = 1;
                $SingleService->save();

                // store trans
                $SingleService->name = $request->name;
                $SingleService->save();

                session()->flash('add');
                return redirect()->route('service.index');

            }
            catch (\Exception $e) {
                return redirect()->back()->withErrors(['error' => $e->getMessage()]);
            }

    }

    public function update($request)
    {
        try {
            $SingleService = Service::findOrFail($request->id);
            $SingleService->price = $request->price;
            $SingleService->description = $request->description;
            $SingleService->status = 1;
            $SingleService->update();

            // store trans
            $SingleService->name = $request->name;
            $SingleService->update();

            session()->flash('edit');
            return redirect()->route('service.index');

        }
        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }


    public function show($id)
    {
        $doctors=Doctor::where('section_id',$id)->get();
        $section = Section::where('id',$id)->first();
        return view('dashboard.Sections.show_doctors',compact('doctors','section'));
    }


    public function destroy($request)
    {
        Service::destroy($request->id);
        session()->flash('delete');
        return redirect()->route('service.index');
    }

}

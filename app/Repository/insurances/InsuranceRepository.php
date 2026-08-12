<?php

namespace App\Repository\insurances;
use App\Models\insurances;
use App\interfaces\insurances\InsuranceRepositoryinterface;

class  InsuranceRepository implements InsuranceRepositoryinterface{

    public function index()
    {
        $insurances=insurances::all();
        return view('dashboard.insurances.index')->with('insurances',$insurances);
    }

    public function create()
    {
        return view('dashboard.insurances.add');
    }

    public function store($request)
    {
        try {
            $insurances = new insurances();
            $insurances->insurance_code = $request->insurance_code;
            $insurances->discount_percentage = $request->discount_percentage;
            $insurances->Company_rate = $request->Company_rate;
            $insurances->status = 1;
            $insurances->save();

            // insert trans
            $insurances->name = $request->name;
            $insurances->notes = $request->notes;
            $insurances->save();
            session()->flash('add');
            return redirect()->route('insurance.index');
        }
        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }


    }

    public function edit($request)
    {
        $insurances=insurances::findorfail($request->id);
        return view('dashboard.insurances.edit')->with('insurances',$insurances);


    }

    public function update($request)
    {
        if (!$request->has('status'))
            $request->request->add(['status' => 0]);
        else
            $request->request->add(['status' => 1]);

        $insurances = insurances::findOrFail($request->id);

        $insurances->update($request->all());

        // insert trans
        $insurances->name = $request->name;
        $insurances->notes = $request->notes;
        $insurances->save();

        session()->flash('edit');
        return redirect()->route('insurance.index');
    }

    public function destroy($request)
    {
        insurances::destroy($request->id);
        session()->flash('delete');
        return redirect()->route('insurance.index');
    }

}

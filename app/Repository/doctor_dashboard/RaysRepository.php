<?php

namespace App\Repository\doctor_dashboard;
use App\Interfaces\doctor_dashboard\RaysRepositoryInterface;
use App\Models\Ray;

class RaysRepository implements RaysRepositoryInterface
{

public function store($request)
{
    $ray=new Ray();
    $ray->description=$request->description;
    $ray->invoice_id=$request->invoice_id;
    $ray->patient_id=$request->patient_id;
    $ray->doctor_id=$request->doctor_id;
    $ray->save();

    session()->flash('add');
    return redirect()->back();
}

public function update($request,$id)
{
    $ray= Ray::findOrFail($id);
    $ray->description=$request->description;
    $ray->save();

    session()->flash('edit');
    return redirect()->back();
}

public function destroy($id)
{
    $ray = Ray::findOrFail($id);
    $ray->delete();
    session()->flash('delete');
    return redirect()->back();
}




}

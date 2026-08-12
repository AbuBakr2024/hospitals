<?php

namespace App\Repository\Doctors;

use App\interfaces\Doctors\DoctorsRepositoryinteface;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class  DoctorsRepository implements DoctorsRepositoryinteface{

    use UploadTrait;

    public function index()
    {
      $doctors = Doctor::with('doctorappointments')->get();
      return view('Dashboard.Doctors.index',compact('doctors'));
    }

    public function create()
    {
        $appointments = Appointment::all();
        $sections = Section::all();
        return view('Dashboard.Doctors.add',compact('sections','appointments'));
    }

    public function store($request)
    {
        //use beginTransaction becouse you will insert in two tables if exit error in any table told you error and not save any thing .

        DB::beginTransaction();

        try {

            $doctors = new Doctor();
            $Appointments = new Appointment();
            $doctors->email = $request->email;
            $doctors->password = Hash::make($request->password);
            $doctors->section_id = $request->section_id;
            $doctors->number_of_statements = $request->number_of_statements;
            $doctors->phone = $request->phone;
            $doctors->status = 1;
            $doctors->save();
            // store trans
            $doctors->name = $request->name;
            $doctors->save();
            // array in form may be many appointments
             // update pivot tABLE
            $doctors->doctorappointments()->attach($request->appointments);



            //Upload img
            $this->verifyAndStoreImage($request,'photo','doctors','upload_image',$doctors->id,'App\Models\Doctor');

            DB::commit();
            session()->flash('add');
            return redirect()->route('doctor.index');

        }
        catch (\Exception $e) {
            // if exit error delete data that you insert
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }


    }

    public function update($request)
    {
        DB::beginTransaction();

        try {

            $doctor = Doctor::findorfail($request->id);

            $doctor->email = $request->email;
            $doctor->section_id = $request->section_id;
            $doctor->number_of_statements = $request->number_of_statements;
            $doctor->phone = $request->phone;
            $doctor->save();
            // store trans
            $doctor->name = $request->name;
            $doctor->save();

            // update pivot tABLE

            $doctor->doctorappointments()->sync($request->appointments);

            // update photo
            if ($request->has('photo')){
                // Delete old photo
                if ($doctor->image){
                    $old_img = $doctor->image->filename;
                    $this->Delete_attachment('upload_image','doctors/'.$old_img,$request->id);
                }
                //Upload img
                $this->verifyAndStoreImage($request,'photo','doctors','upload_image',$request->id,'App\Models\Doctor');
            }

            DB::commit();
            session()->flash('edit');
            return redirect()->back();

        }
        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {


         if($request->filename){

           $this->Delete_attachment('upload_image','doctors/'.$request->filename,$request->id,$request->filename);
         }
            Doctor::destroy($request->id);
            session()->flash('delete');
            return redirect()->route('doctor.index');

    }

public function edit($id){

    $sections = Section::all();
    $appointments = Appointment::all();
    $doctor = Doctor::findorfail($id);
    return view('Dashboard.Doctors.edit',compact('sections','appointments','doctor'));
}

public function update_password($request){
   try{
    $doctor = Doctor::findorfail($request->id);
    $doctor->update([
        'password'=> Hash::make($request->password)
    ]);

    session()->flash('edit');
    return redirect()->back();
     }
     catch (\Exception $e) {
        DB::rollback();
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }

}

public function update_status($request){
        try{
         $doctor = Doctor::findorfail($request->id);

         if($request->status == 1){

            $doctor->update([
                'status'=>$request->status
            ]);
         }elseif($request->status == 0){
            $doctor->update([
                'status'=>$request->status
            ]);
         }

        //  $doctor->update([
        //     'status'=>$request->status
        // ]);
         session()->flash('edit');
         return redirect()->back();
          }
          catch (\Exception $e) {
             DB::rollback();
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
         }

}


}


<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\interfaces\Doctors\DoctorsRepositoryinteface;
use Illuminate\Http\Request;

class DoctorsController extends Controller
{

    private $Doctors;

public function __construct(DoctorsRepositoryinteface $Doctors)
{

    $this->Doctors=$Doctors;
}


    public function index()
    {
        return $this->Doctors->index();

    }


    public function create()
    {
        return $this->Doctors->create();
    }
    public function store(Request $request)
    {
        return $this->Doctors->store($request);
    }


    public function show()
    {
        //
    }


    public function edit($id)
    {
        return $this->Doctors->edit($id);
    }


    public function update(Request $request)
    {
        return $this->Doctors->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->Doctors->destroy($request);
    }

    public function update_password(Request $request)
    {
        $this->validate($request, [
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required|min:6'
        ]);

        return $this->Doctors->update_password($request);
    }

    public function update_status(Request $request)
    {

        return $this->Doctors->update_status($request);
    }
}

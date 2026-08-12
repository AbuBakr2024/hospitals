<?php

namespace App\Http\Controllers\Dashboard_Doctor;

use App\Http\Controllers\Controller;
use App\Interfaces\doctor_dashboard\RaysRepositoryInterface;
use Illuminate\Http\Request;

class RayController extends Controller
{
    private $ray ;

    public function __construct(RaysRepositoryInterface $ray)
    {
      $this->ray=$ray;
    }


    public function index()
    {

    }


    public function create()
    {

    }


    public function store(Request $request)
    {
        return $this->ray->store($request);
    }


    public function show(string $id)
    {

    }


    public function edit(string $id)
    {

    }


    public function update(Request $request,$id)
    {
       return $this->ray->update($request ,$id);

    }


    public function destroy($id)
    {
        return $this->ray->destroy($id);

    }
}

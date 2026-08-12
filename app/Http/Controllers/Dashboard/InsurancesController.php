<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\interfaces\insurances\InsuranceRepositoryinterface;
use App\Models\Insurances;
use Illuminate\Http\Request;

class InsurancesController extends Controller
{

private $insurance;

public function __construct(InsuranceRepositoryinterface $insurance)
{
   $this->insurance=$insurance;
}

    public function index()
    {
    return $this->insurance->index();
    }

    public function create()
    {
        return $this->insurance->create();

    }

    public function store(Request $request)
    {
        return $this->insurance->store($request);

    }

    public function show()
    {

    }

    public function edit(Request $request)
    {
        return $this->insurance->edit($request);

    }

    public function update(Request $request)
    {
        return $this->insurance->update($request);

    }

    public function destroy(Request $request)
    {
        return $this->insurance->destroy($request);

    }
}

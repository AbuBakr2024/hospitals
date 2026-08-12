<?php

namespace App\interfaces\Ambulances;
interface AmbulanceRepositoryInterface
{

public function index();

public function create();

public function store($request);

public function update($request);

public function destroy($request);

public function edit($id);

}

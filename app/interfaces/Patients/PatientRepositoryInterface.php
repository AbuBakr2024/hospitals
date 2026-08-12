<?php

namespace App\interfaces\Patients;
interface PatientRepositoryInterface
{

public function index();

public function create();

public function store($request);

public function update($request);

public function destroy($request);

public function edit($id);

public function show($id);


}

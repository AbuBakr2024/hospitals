<?php

namespace App\interfaces\Doctors;
interface DoctorsRepositoryinteface
{

public function index();

public function create();

public function store($request);

public function update($request);

public function destroy($request);

public function edit($id);

public function update_password($request);

public function update_status($request);


}

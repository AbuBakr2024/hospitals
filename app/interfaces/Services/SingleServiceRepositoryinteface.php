<?php

namespace App\interfaces\Services;
interface SingleServiceRepositoryinteface
{

public function index();

public function store($request);

public function update($request);

public function destroy($request);

public function show($id);


}

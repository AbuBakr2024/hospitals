<?php

namespace App\interfaces\Finance;
interface ReceiptRepositoryinterface
{

public function index();

public function create();

public function store($request);

public function edit($request);

public function show($id);

public function update($request);

public function destroy($request);

}

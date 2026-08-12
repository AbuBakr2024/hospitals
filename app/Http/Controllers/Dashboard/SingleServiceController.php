<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\interfaces\Services\SingleServiceRepositoryinteface;
use Illuminate\Http\Request;

class SingleServiceController extends Controller
{

    private $singleService;

    public function __construct(SingleServiceRepositoryinteface $singleService)
    {
      $this->singleService=$singleService;
    }

    public function index()
    {
        return $this->singleService->index();
    }

    public function store(Request $request)
    {
        return $this->singleService->store($request);

    }

    public function update(Request $request)
    {
        return $this->singleService->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->singleService->destroy($request);
    }
}

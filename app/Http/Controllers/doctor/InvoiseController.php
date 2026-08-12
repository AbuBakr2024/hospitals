<?php

namespace App\Http\Controllers\doctor;

use App\Http\Controllers\Controller;
use App\interfaces\doctor_dashboard\InvoicesRepositoryinteface;
use Illuminate\Http\Request;

class InvoiseController extends Controller
{
    private $invoices;


    public function __construct(InvoicesRepositoryinteface $invoices)
    {
    $this->invoices=$invoices;
    }



    public function index()
    {
      return $this->invoices->index();
    }

    public function reviewInvoices()
    {
        return $this->invoices->reviewInvoices();
    }

    public function completedInvoices()
    {
        return $this->invoices->completedInvoices();
    }

    public function showLaboratorie($id)
    {
        return $this->invoices->showLaboratorie($id);
    }
    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        //
    }
    public function show($id)
    {
        return $this->invoices->show($id);
    }
    public function edit(string $id)
    {

    }
    public function update(Request $request, string $id)
    {
        //
    }
    public function destroy(string $id)
    {
        //
    }
}
